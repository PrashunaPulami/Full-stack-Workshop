<?php
require_once 'functions.php';
?>

<?php

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Explore HTML, CSS and JavaScript tutorials.",
        "image" => "https://betatestsolutions.com/wp-content/uploads/2024/05/What-Are-the-3-Main-Types-of-Web-Development-1024x640.webp",
        "alt" => "Web development learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Learn Python programming step by step.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTE_7emSNMihaSBeecqEwFkdID2IdqsdDJkGMXsQ3-sXhoBHDTj22kWhvs&s=3",
        "alt" => "Python programming learning",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Discover SQL and database management.",
        "image" => "https://trainings.internshala.com/blog/wp-content/uploads/2024/02/Database-Management-System-1.jpg",
        "alt" => "Database management learning",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    
<header>
    <div class="logo">
        <h1>StudyHub</h1>
        <p>Your Learning Journey Starts Here</p>
    </div>
</header>


<nav>
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#about">About Us</a></li>
    </ul>
</nav>

<main id = "home">
    <section class="welcome">
        <h2>Welcome to StudyHub!!</h2>
        <p>Explore courses, learn new languages, materials and improve your knowledge with StudyHub.</p>
        
    </section>
<div class="content-layout">
    
    <section id="courses" class= "courses">
        <h2>Popular Courses</h2>

         <article class="course-card">
                <h3>Web Development</h3>
                <p>Learn HTML, CSS and JavaScript.</p>
            </article>

            <article class="course-card">
                <h3>Python Programming</h3>
                <p>Learn programming from the basics.</p>
            </article>

            <article class="course-card">
                <h3>Database Management</h3>
                <p>Understand SQL and database concepts.</p>
            </article>
    </section>

        <aside class="sidebar">
            <h2>Announcements</h2>
            <p>New learning materials are available!</p>

            <h3>Study Tips</h3>
            <ul>
                <li>Plan your study time.</li>
                <li>Practise every day.</li>
                <li>Review your notes.</li>
            </ul>
        </aside> 
        
</div>


<!-- Learning Resources -->

<section id="resources" class="resources">

    <h2>Learning Resources</h2>

    <div class="resource-container">

        <?php foreach ($featuredCourses as $course): ?>

            <article class="resource-card">

                <figure>
                    <img src="<?= $course["image"] ?>"
                         alt="<?= $course["alt"] ?>">

                    <figcaption>
                        <?= $course["title"] ?>
                    </figcaption>
                </figure>

                <p><?= $course["description"] ?></p>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<section class="resources">

    <h2>Beginner Courses</h2>

    <div class="resource-container">

        <?php foreach ($beginnerCourses as $course): ?>

            <article class="resource-card">

                <h3><?= $course["title"] ?></h3>

                <p><?= $course["description"] ?></p>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<section class="resources">

    <h2>Courses at a Glance</h2>

    <ul>
        <?php foreach ($courseSummaries as $summary): ?>

            <li><?= $summary ?></li>

        <?php endforeach; ?>
    </ul>

</section>


<section class="resources">

    <h2>Total Study Time</h2>

    <p>
        Total study time: <?= $totalWeeks ?> weeks
    </p>

</section>

<!-- Tutorials and Multimedia -->
<section id="tutorials" class="tutorials">

    <h2>Watch and Learn</h2>

    <h3>HTML Tutorial</h3>

    <video controls width="100%">
        <source src="media/tutorial.mp4" type="video/mp4">
        Your browser does not support video.
    </video>

    <h3>Study Audio</h3>

    <audio controls>
        <source src="media/study-audio.mp3" type="audio/mpeg">
        Your browser does not support audio.
    </audio>

</section>


</main>

</body>

</html>
