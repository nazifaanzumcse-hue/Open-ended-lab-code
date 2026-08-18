<?php

require_once "config.php";
requireLogin();

$id = (int)($_GET["id"] ?? 0);
$action = $_GET["action"] ?? "";

$stmt = $conn->prepare("
    SELECT
        b.borrowing_id,
        b.status,
        b.borrower_id,
        b.equipment_id,
        e.owner_id,
        e.availability,
        e.equipment_name
    FROM borrowings b
    JOIN equipment e
        ON b.equipment_id = e.equipment_id
    WHERE b.borrowing_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$r = $stmt->get_result()->fetch_assoc();

if (!$r) {

    flash("error", "Borrowing request not found.");
    header("Location: requests.php");
    exit;
}

$uid       = (int)$_SESSION["user_id"];
$owner     = (int)$r["owner_id"];
$borrower  = (int)$r["borrower_id"];
$equipment = (int)$r["equipment_id"];


/*
|--------------------------------------------------------------------------
| APPROVE REQUEST
|--------------------------------------------------------------------------
|
| Pending
|   ↓
| Approved
|   ↓
| Equipment becomes Borrowed
|
*/

if (
    $action === "approve" &&
    $uid === $owner &&
    $r["status"] === "Pending"
) {

    $conn->begin_transaction();

    try {

        /*
         * Check that the equipment is STILL available.
         */
        $stmt = $conn->prepare("
            SELECT availability
            FROM equipment
            WHERE equipment_id = ?
            FOR UPDATE
        ");

        $stmt->bind_param("i", $equipment);
        $stmt->execute();

        $equipmentData = $stmt->get_result()->fetch_assoc();

        if (
            !$equipmentData ||
            $equipmentData["availability"] !== "Available"
        ) {

            throw new Exception(
                "This equipment is no longer available."
            );
        }

        /*
         * Approve this borrowing request.
         */
        $stmt = $conn->prepare("
            UPDATE borrowings
            SET status = 'Approved'
            WHERE borrowing_id = ?
            AND status = 'Pending'
        ");

        $stmt->bind_param("i", $id);

        if (!$stmt->execute() || $stmt->affected_rows !== 1) {

            throw new Exception(
                "The borrowing request could not be approved."
            );
        }

        /*
         * IMPORTANT:
         * Change equipment from Available → Borrowed
         */
        $stmt = $conn->prepare("
            UPDATE equipment
            SET availability = 'Borrowed'
            WHERE equipment_id = ?
        ");

        $stmt->bind_param("i", $equipment);

        if (!$stmt->execute() || $stmt->affected_rows !== 1) {

            throw new Exception(
                "Equipment availability could not be updated."
            );
        }

        /*
         * Reject any other pending requests
         * for the same equipment.
         */
        $stmt = $conn->prepare("
            UPDATE borrowings
            SET status = 'Rejected'
            WHERE equipment_id = ?
            AND borrowing_id != ?
            AND status = 'Pending'
        ");

        $stmt->bind_param("ii", $equipment, $id);
        $stmt->execute();

        $conn->commit();

        flash(
            "success",
            "Borrowing request approved. Equipment is now marked as Borrowed."
        );

    } catch (Throwable $e) {

        $conn->rollback();

        flash(
            "error",
            $e->getMessage()
        );
    }


/*
|--------------------------------------------------------------------------
| REJECT REQUEST
|--------------------------------------------------------------------------
*/

} elseif (
    $action === "reject" &&
    $uid === $owner &&
    $r["status"] === "Pending"
) {

    $stmt = $conn->prepare("
        UPDATE borrowings
        SET status = 'Rejected'
        WHERE borrowing_id = ?
        AND status = 'Pending'
    ");

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        flash(
            "success",
            "Borrowing request rejected."
        );

    } else {

        flash(
            "error",
            "The request could not be rejected."
        );
    }


/*
|--------------------------------------------------------------------------
| MARK AS BORROWED
|--------------------------------------------------------------------------
|
| This action is optional because approval already changes
| equipment availability to Borrowed.
|
*/

} elseif (
    $action === "borrow" &&
    $uid === $borrower &&
    $r["status"] === "Approved"
) {

    $conn->begin_transaction();

    try {

        $stmt = $conn->prepare("
            UPDATE borrowings
            SET status = 'Borrowed'
            WHERE borrowing_id = ?
            AND status = 'Approved'
        ");

        $stmt->bind_param("i", $id);

        if (!$stmt->execute() || $stmt->affected_rows !== 1) {

            throw new Exception(
                "The borrowing status could not be updated."
            );
        }

        /*
         * Make absolutely sure equipment is Borrowed.
         */
        $stmt = $conn->prepare("
            UPDATE equipment
            SET availability = 'Borrowed'
            WHERE equipment_id = ?
        ");

        $stmt->bind_param("i", $equipment);
        $stmt->execute();

        $conn->commit();

        flash(
            "success",
            "Equipment is now marked as Borrowed."
        );

    } catch (Throwable $e) {

        $conn->rollback();

        flash(
            "error",
            "The equipment could not be marked as borrowed."
        );
    }


/*
|--------------------------------------------------------------------------
| RETURN EQUIPMENT
|--------------------------------------------------------------------------
|
| Borrowed
|    ↓
| Returned
|
| Equipment:
| Borrowed → Available
|
*/

} elseif (
    $action === "return" &&
    $uid === $borrower &&
    $r["status"] === "Borrowed"
) {

    $conn->begin_transaction();

    try {

        /*
         * Update borrowing record.
         */
        $stmt = $conn->prepare("
            UPDATE borrowings
            SET
                status = 'Returned',
                actual_return_date = CURDATE()
            WHERE borrowing_id = ?
            AND status = 'Borrowed'
        ");

        $stmt->bind_param("i", $id);

        if (!$stmt->execute() || $stmt->affected_rows !== 1) {

            throw new Exception(
                "The return could not be recorded."
            );
        }

        /*
         * IMPORTANT:
         * Change equipment from Borrowed → Available
         */
        $stmt = $conn->prepare("
            UPDATE equipment
            SET availability = 'Available'
            WHERE equipment_id = ?
        ");

        $stmt->bind_param("i", $equipment);

        if (!$stmt->execute() || $stmt->affected_rows !== 1) {

            throw new Exception(
                "Equipment availability could not be updated."
            );
        }

        $conn->commit();

        flash(
            "success",
            "Equipment has been returned and is now Available."
        );

    } catch (Throwable $e) {

        $conn->rollback();

        flash(
            "error",
            "The return could not be recorded."
        );
    }


/*
|--------------------------------------------------------------------------
| INVALID / UNAUTHORIZED ACTION
|--------------------------------------------------------------------------
*/

} else {

    flash(
        "error",
        "You are not authorized to perform that action."
    );
}

header("Location: requests.php");
exit;

?>