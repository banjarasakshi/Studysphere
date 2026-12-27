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

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $stmt = $pdo->prepare("DELETE FROM Courses WHERE CourseID = ?");
        $stmt->execute([$id]);

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {

        $error = "Unable to delete this course.";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Course</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Delete Course</h2>

<?php if($error): ?>

<p><?= htmlspecialchars($error) ?></p>

<?php endif; ?>

<p>
Are you sure you want to delete

<strong><?= htmlspecialchars($course["Title"]); ?></strong>?

</p>

<form method="post">

<button type="submit">
Yes, Delete
</button>

<a href="index.php">
Cancel
</a>

</form>

</body>
</html>