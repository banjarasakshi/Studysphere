<?php
require __DIR__ . "/connect.php";

$errors = [];

$title = "";
$description = "";
$duration = "";
$image = "";
$category = "";
$level = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $duration = trim($_POST["duration"]);
    $image = trim($_POST["image"]);
    $category = trim($_POST["category"]);
    $level = trim($_POST["level"]);

    if ($title == "") {
        $errors[] = "Title is required.";
    }

    if ($description == "") {
        $errors[] = "Description is required.";
    }

    if (!filter_var($duration, FILTER_VALIDATE_INT)) {
        $errors[] = "Duration must be a whole number.";
    }

    $maxSize = 2 * 1024 * 1024;

$allowed = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

$imageFile = null;

$file = $_FILES["file"] ?? null;

if ($file && $file["error"] != UPLOAD_ERR_NO_FILE) {

    if ($file["error"] != UPLOAD_ERR_OK) {

        $errors[] = "Upload failed.";

    }

    elseif ($file["size"] > $maxSize) {

        $errors[] = "Maximum size is 2 MB.";

    }

    else{

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->file($file["tmp_name"]);

        if(!isset($allowed[$mime])){

            $errors[] = "Only JPG, PNG and WEBP allowed.";

        }

    }

}
if(empty($errors) && !empty($mime)){

    $imageFile = uniqid() . "." . $allowed[$mime];

    move_uploaded_file(
        $file["tmp_name"],
        __DIR__ . "/uploads/" . $imageFile
    );

}

    if (!$errors) {

        $stmt = $pdo->prepare("
            INSERT INTO Courses
            (Title, Description, DurationWeeks, Image, CategoryID, LevelID)
            VALUES
            (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
$title,
$description,
$duration,
$imageFile,
$category,
$level
]);



        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Add New Course</h2>

<?php if($errors): ?>

<ul>

<?php foreach($errors as $error): ?>

<li><?= htmlspecialchars($error) ?></li>

<?php endforeach; ?>

</ul>

<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<label>Title</label><br>
<input type="text" name="title" value="<?= htmlspecialchars($title) ?>"><br><br>

<label>Description</label><br>
<textarea name="description"><?= htmlspecialchars($description) ?></textarea><br><br>

<label>Duration (Weeks)</label><br>
<input type="number" name="duration" value="<?= htmlspecialchars($duration) ?>"><br><br>

<label>Image</label><br>

<input
type="file"
name="file"
accept="image/jpeg,image/png,image/webp">

<br><br>

<label>Category ID</label><br>
<input type="number" name="category" value="<?= htmlspecialchars($category) ?>"><br><br>

<label>Level ID</label><br>
<input type="number" name="level" value="<?= htmlspecialchars($level) ?>"><br><br>

<button type="submit">Add Course</button>

</form>

</body>
</html>