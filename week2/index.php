<?php

require_once "functions.php";

$featuredCourses = [
    [
        "title" => "HTML Fundamentals",
        "description" => "Learn the structure of webpages using semantic HTML.",
        "image" => "images/html.jpg",
        "alt" => "HTML Basics",
        "category" => ["Level" => "Beginner", "Length" => 4]
    ],
    [
        "title" => "CSS Mastery",
        "description" => "Learn Flexbox and responsive web design.",
        "image" => "images/css.jpg",
        "alt" => "CSS Basics",
        "category" => ["Level" => "Beginner", "Length" => 6]
    ],
    [
        "title" => "JavaScript Essentials",
        "description" => "Learn JavaScript and add interactivity to webpages.",
        "image" => "images/javascript.jpg",
        "alt" => "JavaScript",
        "category" => ["Level" => "Intermediate", "Length" => 8]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);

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

    <?php foreach ($featuredCourses as $course): ?>
        <article class="course-card">
            <img src="<?= htmlspecialchars($course["image"]); ?>" alt="<?= htmlspecialchars($course["alt"]); ?>">
            <h3><?= htmlspecialchars($course["title"]); ?></h3>
            <p><?= htmlspecialchars($course["description"]); ?></p>
            <p>Level: <?= htmlspecialchars($course["category"]["Level"]); ?></p>
            <p>Duration: <?= formatDuration($course["category"]["Length"]); ?></p>
            <a href="#">Read More</a>
        </article>
    <?php endforeach; ?>
</section>

<!-- Beginner Courses (array_filter) -->
<section id="beginner">
    <h2>Beginner Courses</h2>

    <?php foreach ($beginnerCourses as $course): ?>
        <article class="course-card">
            <img src="<?= htmlspecialchars($course["image"]); ?>" alt="<?= htmlspecialchars($course["alt"]); ?>">
            <h3><?= htmlspecialchars($course["title"]); ?></h3>
            <p><?= htmlspecialchars($course["description"]); ?></p>
            <p>Level: <?= htmlspecialchars($course["category"]["Level"]); ?></p>
            <p>Duration: <?= formatDuration($course["category"]["Length"]); ?></p>
            <a href="#">Read More</a>
        </article>
    <?php endforeach; ?>
</section>

<!-- Course at a Glance (array_map + array_reduce) -->
<section id="glance">
    <h2>Course at a Glance</h2>

    <ul>
        <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary); ?></li>
        <?php endforeach; ?>
    </ul>

    <p>Total study time: <?= formatDuration($totalWeeks); ?></p>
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