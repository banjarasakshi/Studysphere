<?php
require_once "connect.php";

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$sql = "
SELECT
    c.CourseID,
    c.Title,
    c.Description,
    c.Image,
    c.DurationWeeks,
    cat.CategoryName,
    l.LevelName
FROM Courses c
LEFT JOIN Categories cat
    ON c.CategoryID = cat.CategoryID
LEFT JOIN Levels l
    ON c.LevelID = l.LevelID
";

$params = [];

$where = [];

if ($search != "") {
    $where[] = "c.Title LIKE :search";
}

if ($filter != "") {
    $where[] = "l.LevelName = :filter";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

/* ---------- COUNT QUERY ---------- */

$countSql = "
SELECT COUNT(*)
FROM Courses c
LEFT JOIN Categories cat
    ON c.CategoryID = cat.CategoryID
LEFT JOIN Levels l
    ON c.LevelID = l.LevelID
";

if (!empty($where)) {
    $countSql .= " WHERE " . implode(" AND ", $where);
}

$countStmt = $pdo->prepare($countSql);

if ($search != "") {
    $countStmt->bindValue(":search", "%" . $search . "%");
}

if ($filter != "") {
    $countStmt->bindValue(":filter", $filter);
}

$countStmt->execute();

$totalRecords = $countStmt->fetchColumn();

$totalPages = max(1, ceil($totalRecords / $perPage));

$offset = ($page - 1) * $perPage;

/* ---------- MAIN QUERY ---------- */

$sql .= " ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

if ($search != "") {
    $stmt->bindValue(":search", "%" . $search . "%");
}

if ($filter != "") {
    $stmt->bindValue(":filter", $filter);
}

$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

$stmt->execute();

$featuredCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StudySphere | FullStack Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Header -->
<header>
    <div class="logo">
        <img src="images/logo.png" alt="StudySphere">
        <h1>StudySphere | Learning Platform For Students</h1>
    </div>

    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#media">Media</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="hero-text">
        <h1>Learn Smarter With StudySphere</h1>
        <p>
            Discover advanced Tutorials, Learn about HTML,
            CSS and JavaScript in detail with StudySphere.
        </p>
        <a href="#resources" class="btn">Explore Resources</a>
    </div>

    <div class="hero-image">
        <img src="images/hero.jpg" alt="Student Learning Online">
    </div>
</section>

<!-- Main -->
<main>

<div class="main-content">

<!-- Featured Courses -->
<section id="courses">
    <h2>Featured Courses</h2>
    <div class="pagination">

<?php for ($i = 1; $i <= $totalPages; $i++): ?>

<a href="?page=<?= $i ?>&q=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>">
    <?= $i ?>
</a>

<?php endfor; ?>

</div>

    <a href="add.php" class="btn">+ Add Course</a>

    <form method="get" action="index.php">
        <input
            type="search"
            name="q"
            placeholder="Search course..."
            value="<?= htmlspecialchars($search) ?>">

            <select name="filter">
    <option value="">All Levels</option>

    <option value="Beginner"
        <?= ($filter ?? '') == 'Beginner' ? 'selected' : '' ?>>
        Beginner
    </option>

    <option value="Intermediate"
        <?= ($filter ?? '') == 'Intermediate' ? 'selected' : '' ?>>
        Intermediate
    </option>

    <option value="Advanced"
        <?= ($filter ?? '') == 'Advanced' ? 'selected' : '' ?>>
        Advanced
    </option>
</select>

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>
    </form>

    <?php if (!$featuredCourses): ?>
        <p>No records found.</p>
    <?php endif; ?>

    <?php foreach ($featuredCourses as $course): ?>

        <article class="course-card">

            <?php if (!empty($course["Image"])): ?>
                <img
src="uploads/<?= htmlspecialchars($course["Image"]); ?>"
alt="<?= htmlspecialchars($course["Title"]); ?>">
            <?php endif; ?>

            <h3><?= htmlspecialchars($course["Title"]); ?></h3>

            <p><?= htmlspecialchars($course["Description"]); ?></p>

            <p>
                <strong>Category:</strong>
                <?= htmlspecialchars($course["CategoryName"] ?? "N/A"); ?>
            </p>

            <p>
                <strong>Level:</strong>
                <?= htmlspecialchars($course["LevelName"]); ?>
            </p>

            <p>
                <strong>Duration:</strong>
                <?= htmlspecialchars($course["DurationWeeks"]); ?> Weeks
            </p>

            <a href="#">Read More</a>
            <a href="edit.php?id=<?= $course['CourseID']; ?>">Edit</a>
            <a href="delete.php?id=<?= $course['CourseID']; ?>">Delete</a>

        </article>

    <?php endforeach; ?>

</section>





<!-- Learning Resources -->
<section id="resources">
    <h2>Learning Resources</h2>

    <div class="resources-grid">

        <article class="card">
            <img src="images/html.jpg" alt="HTML basics">
            <h3>HTML</h3>
            <p>Learn how to build the structure of webpages using semantic HTML.</p>
        </article>

        <article class="card">
            <img src="images/css.jpg" alt="CSS basics">
            <h3>CSS</h3>
            <p>Create beautiful and responsive websites using CSS.</p>
        </article>

        <article class="card">
            <img src="images/javascript.jpg" alt="JavaScript">
            <h3>JavaScript</h3>
            <p>Learn JavaScript and add interactivity to your webpages.</p>
        </article>

    </div>
</section>

<!-- Figure -->
<section>
    <h2>Students Community</h2>

    <figure>
        <img src="images/students.jpg" alt="Students Learning Together">
        <figcaption>
            Students Collaborating and Learning Web Development Together
        </figcaption>
    </figure>
</section>

<!-- Media -->
<section id="media">
    <h2>Video Tutorials</h2>

    <video controls width="100%">
        <source src="media/intro.mp4" type="video/mp4">
        Your browser does not support video.
    </video>
</section>

<!-- Audio -->
<section>
    <h2>Motivational Audio</h2>

    <audio controls>
        <source src="media/audio.mp3" type="audio/mpeg">
        Your browser does not support audio.
    </audio>
</section>

</div>

<!-- Sidebar -->
<aside>

    <h2>Announcements</h2>

    <ul>
        <li>HTML assignment due Friday</li>
        <li>CSS Quiz on Thursday</li>
        <li>JavaScript viva upcoming week</li>
        <li>Final Assessment Submission due December</li>
    </ul>

    <h2>Quick Links</h2>

    <ul>
        <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
        <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
        <li><a href="https://www.freecodecamp.org/" target="_blank">freeCodeCamp</a></li>
    </ul>

</aside>

</main>

<!-- Footer -->
<footer id="contact">
    <h3>StudySphere</h3>
    <p>Email: info@studysphere.com</p>
    <p>Phone: +977-9800000000</p>
    <p>&copy; 2026 StudySphere. All Rights Reserved.</p>
</footer>

</body>
</html>