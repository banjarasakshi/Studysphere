<?php
require __DIR__ . "/connect.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM Courses WHERE CourseID = ?");
$stmt->execute([$id]);

$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found.");
}

$title = $course["Title"];
$description = $course["Description"];
$duration = $course["DurationWeeks"];
$image = $course["Image"];
$category = $course["CategoryID"];
$level = $course["LevelID"];

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $duration = trim($_POST["duration"]);
    $image = trim($_POST["image"]);
    $category = trim($_POST["category"]);
    $level = trim($_POST["level"]);

    if (empty($title)) {
        $errors[] = "Title is required.";
    }

    if (empty($description)) {
        $errors[] = "Description is required.";
    }

    if (!filter_var($duration, FILTER_VALIDATE_INT)) {
        $errors[] = "Duration must be a whole number.";
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            UPDATE Courses
            SET
                Title=?,
                Description=?,
                DurationWeeks=?,
                Image=?,
                CategoryID=?,
                LevelID=?
            WHERE CourseID=?
        ");

        $stmt->execute([
            $title,
            $description,
            $duration,
            $image,
            $category,
            $level,
            $id
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Course</h2>

<?php if (!empty($errors)): ?>
<ul>
<?php foreach($errors as $error): ?>
<li><?= htmlspecialchars($error) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post">

<p>
<label>Title</label><br>
<input type="text" name="title"
value="<?= htmlspecialchars($title) ?>">
</p>

<p>
<label>Description</label><br>
<textarea name="description"><?= htmlspecialchars($description) ?></textarea>
</p>

<p>
<label>Duration (Weeks)</label><br>
<input type="number" name="duration"
value="<?= htmlspecialchars($duration) ?>">
</p>

<p>
<label>Image</label><br>

<input
type="file"
name="file"
accept="image/jpeg,image/png,image/webp">

<br><br>
</p>

<p>
<label>Category ID</label><br>
<input type="number" name="category"
value="<?= htmlspecialchars($category) ?>">
</p>

<p>
<label>Level ID</label><br>
<input type="number" name="level"
value="<?= htmlspecialchars($level) ?>">
</p>

<button type="submit">Save Changes</button>

</form>

</body>
</html>