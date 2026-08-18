<?php
require_once "config.php";
requireLogin();

$id = (int)($_GET["id"] ?? $_POST["equipment_id"] ?? 0);

/* Get equipment information */
$stmt = $conn->prepare("
    SELECT equipment_id, owner_id, equipment_name, availability
    FROM equipment
    WHERE equipment_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    die("Equipment not found.");
}

$currentUser = (int)$_SESSION["user_id"];

/* User cannot borrow their own equipment */
if ((int)$item["owner_id"] === $currentUser) {
    flash("error", "You cannot request your own equipment.");
    header("Location: equipment_view.php?id=" . $id);
    exit;
}

/* Only Available equipment can be requested */
if ($item["availability"] !== "Available") {
    flash("error", "This equipment is currently borrowed and unavailable.");
    header("Location: equipment_view.php?id=" . $id);
    exit;
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $return = $_POST["expected_return_date"] ?? "";
    $message = trim($_POST["message"] ?? "");

    /* Validate return date */
    if ($return === "") {
        $errors[] = "Please select an expected return date.";
    } elseif ($return < date("Y-m-d")) {
        $errors[] = "Return date cannot be in the past.";
    }

    /*
     * Check whether this user already has an active borrowing
     * request for this equipment.
     */
    $stmt = $conn->prepare("
        SELECT borrowing_id
        FROM borrowings
        WHERE equipment_id = ?
        AND borrower_id = ?
        AND status IN ('Pending', 'Approved', 'Borrowed')
    ");

    $stmt->bind_param("ii", $id, $currentUser);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
        $errors[] = "You already have an active request for this equipment.";
    }

    /*
     * Check again whether the equipment is still available.
     * This prevents submitting a request if another transaction
     * has already changed its status.
     */
    $stmt = $conn->prepare("
        SELECT availability
        FROM equipment
        WHERE equipment_id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $latest = $stmt->get_result()->fetch_assoc();

    if (!$latest || $latest["availability"] !== "Available") {
        $errors[] = "This equipment is no longer available.";
    }

    /* Insert borrowing request */
    if (!$errors) {

        $stmt = $conn->prepare("
            INSERT INTO borrowings
            (
                equipment_id,
                borrower_id,
                request_date,
                expected_return_date,
                message,
                status
            )
            VALUES
            (?, ?, CURDATE(), ?, ?, 'Pending')
        ");

        $stmt->bind_param(
            "iiss",
            $id,
            $currentUser,
            $return,
            $message
        );

        if ($stmt->execute()) {

            flash(
                "success",
                "Your borrowing request has been submitted successfully."
            );

            header("Location: requests.php");
            exit;

        } else {

            $errors[] = "The borrowing request could not be submitted.";
        }
    }
}

$pageTitle = "Borrow Request";
require "header.php";
?>

<div class="form-card">

    <h1>Borrow <?= e($item["equipment_name"]) ?></h1>

    <p>
        Submit a request to borrow this equipment.
    </p>

    <?php if ($errors): ?>

        <div class="alert error">

            <?php foreach ($errors as $x): ?>

                <p><?= e($x) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <form method="post" novalidate>

        <input
            type="hidden"
            name="equipment_id"
            value="<?= $id ?>"
        >

        <div class="form-group">

            <label for="expected_return_date">
                Expected Return Date
            </label>

            <input
                type="date"
                id="expected_return_date"
                name="expected_return_date"
                min="<?= date("Y-m-d") ?>"
                required
            >

        </div>

        <div class="form-group">

            <label for="message">
                Message
            </label>

            <textarea
                id="message"
                name="message"
                rows="5"
                placeholder="Optional message to the equipment owner"
            ></textarea>

        </div>

        <button
            class="btn"
            type="submit"
        >
            Submit Borrowing Request
        </button>

    </form>

</div>

<?php require "footer.php"; ?>