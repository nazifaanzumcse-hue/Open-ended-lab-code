<?php
require_once "config.php";
requireLogin();

$pageTitle = "Add Equipment";
$errors = [];

$categories = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["equipment_name"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $condition = trim($_POST["condition"] ?? "");
    $availability = $_POST["availability"] ?? "Available";
    $image_name = "";

    if ($name === "") {
        $errors[] = "Equipment name is required.";
    }

    if ($category_id <= 0) {
        $errors[] = "Please select a category.";
    }

    if ($description === "") {
        $errors[] = "Description is required.";
    }

    if ($condition === "") {
        $errors[] = "Condition is required.";
    }

    if (!in_array($availability, ["Available", "Borrowed"], true)) {
        $errors[] = "Invalid availability status.";
    }

    /* Image upload */
    if (!empty($_FILES["image"]["name"])) {

        $allowed = ["jpg", "jpeg", "png", "webp"];
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $errors[] = "Only JPG, JPEG, PNG and WEBP images are allowed.";
        } elseif ($_FILES["image"]["size"] > 3 * 1024 * 1024) {
            $errors[] = "Image size must be 3 MB or less.";
        } elseif ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "There was a problem uploading the image.";
        } else {

            /*
             * Create the uploads folder if it does not already exist.
             */
            $uploadDir = __DIR__ . "/uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $image_name = uniqid("equipment_", true) . "." . $ext;

            if (!move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                $uploadDir . $image_name
            )) {
                $errors[] = "The image could not be saved.";
                $image_name = "";
            }
        }
    }

    /* Save equipment information */
    if (!$errors) {

        $stmt = $conn->prepare(
            "INSERT INTO equipment
            (owner_id, category_id, equipment_name, description, `condition`, image, availability)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "iisssss",
            $_SESSION["user_id"],
            $category_id,
            $name,
            $description,
            $condition,
            $image_name,
            $availability
        );

        if ($stmt->execute()) {

            flash("success", "Equipment was added successfully.");

            header("Location: my_equipment.php");
            exit;

        } else {

            $errors[] = "Equipment could not be added.";
        }
    }
}

require "header.php";
?>

<div class="form-card">

    <h1>Add Equipment</h1>

    <p>List an item that you are willing to share.</p>

    <?php if ($errors): ?>

        <div class="alert error">

            <?php foreach ($errors as $x): ?>

                <p><?= e($x) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" novalidate>

        <div class="form-group">

            <label for="equipment_name">Equipment Name</label>

            <input
                type="text"
                id="equipment_name"
                name="equipment_name"
                required
            >

        </div>

        <div class="form-group">

            <label for="category_id">Category</label>

            <select
                id="category_id"
                name="category_id"
                required
            >

                <option value="">Select category</option>

                <?php while ($c = $categories->fetch_assoc()): ?>

                    <option value="<?= $c["category_id"] ?>">
                        <?= e($c["category_name"]) ?>
                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
                rows="5"
                required
            ></textarea>

        </div>

        <div class="form-group">

            <label for="condition">Condition</label>

            <select
                id="condition"
                name="condition"
                required
            >

                <option value="">Select condition</option>
                <option>Excellent</option>
                <option>Good</option>
                <option>Fair</option>

            </select>

        </div>

        <div class="form-group">

            <label for="image">Equipment Image</label>

            <input
                type="file"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small>Optional. Maximum 3 MB.</small>

        </div>

        <div class="form-group">

            <label for="availability">Availability</label>

            <select
                id="availability"
                name="availability"
            >

                <option>Available</option>
                <option>Borrowed</option>

            </select>

        </div>

        <button class="btn" type="submit">
            Add Equipment
        </button>

    </form>

</div>

<?php require "footer.php"; ?>