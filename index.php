<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// Original featured courses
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

// Original homepage functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);


// SEARCH AND FILTER

$search = trim($_GET['q'] ?? '');

$courseFilter = $_GET['course'] ?? '';

if ($courseFilter !== '' && !filter_var($courseFilter, FILTER_VALIDATE_INT)) {
    $courseFilter = '';
}


// PAGINATION

$limit = 3;
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

// BUILD SQL CONDITIONS

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseFilter !== '') {
    $where[] = 'r.CourseID = :course';
    $params['course'] = (int) $courseFilter;
}

$whereSQL = '';

if (!empty($where)) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}


// COUNT RESOURCES

$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Resources r' . $whereSQL
);

$countStmt->execute($params);

$totalResources = $countStmt->fetchColumn();
$totalPages = (int) ceil($totalResources / $limit);


// FETCH RESOURCES

$sql = 'SELECT r.ResourceID, r.Title, r.Description,
               c.CourseName, r.ThumbnailFile
        FROM Resources r
        INNER JOIN Courses c ON r.CourseID = c.CourseID'
        . $whereSQL .
        ' ORDER BY r.ResourceID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();


// COURSES FOR FILTER DROPDOWN

$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();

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
    <?php if (isset($_SESSION['user_id'])): ?>

    <span>
        Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
    </span>

    <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>

        <a href="register.php">Register</a>

    <?php endif; ?>
    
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

<main id="home">

    <section class="welcome">
        <h2>Welcome to StudyHub!!</h2>
        <p>
            Explore courses, learn new languages, materials
            and improve your knowledge with StudyHub.
        </p>
    </section>

    <div class="content-layout">

        <section id="courses" class="courses">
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

    <!-- Learning Resources from Database -->

    <section id="resources" class="resources">

        <h2>Learning Resources</h2>

        <!-- Add Resource Link -->
        <p>
            <a href="add.php">Add New Resource</a>
        </p>

            <!-- Search and Course Filter -->
            <form method="GET" action="index.php" class="resource-search">

                <input
                    type="text"
                    name="q"
                    placeholder="Search resources by title..."
                    value="<?= htmlspecialchars($search) ?>"
                >

                <select name="course">
                    <option value="">All Courses</option>

                    <?php foreach ($courses as $course): ?>
                        <option
                            value="<?= $course['CourseID'] ?>"
                            <?= (string)$courseFilter === (string)$course['CourseID'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($course['CourseName']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php" class="reset-search">Reset</a>

            </form>

        <div class="resource-container">

            <?php if (empty($resources)): ?>

                <p>No records found.</p>

            <?php else: ?>

                <?php foreach ($resources as $row): ?>

                    <article class="resource-card">

                        <?php if (!empty($row['ThumbnailFile'])): ?>

                            <figure>
                                <img
                                    src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                                    alt="<?= htmlspecialchars($row['Title']) ?>"
                                >

                                <figcaption>
                                    <?= htmlspecialchars($row['Title']) ?>
                                </figcaption>
                            </figure>

                        <?php endif; ?>

                        <?php if (empty($row['ThumbnailFile'])): ?>

                            <h3>
                                <?= htmlspecialchars($row['Title']) ?>
                            </h3>

                        <?php endif; ?>

                        <p>
                            <?= htmlspecialchars($row['Description'] ?? '') ?>
                        </p>

                        <p>
                            Course:
                            <?= htmlspecialchars($row['CourseName']) ?>
                        </p>

                        <p>
                            <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">
                                Edit
                            </a>

                            |
                            
                            <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">
                                Delete
                            </a>
                        </p>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- PAGINATION -->
        <div class="pagination">

            <?php if ($page > 1): ?>
                <a href="?<?= http_build_query([
                    'q' => $search,
                    'course' => $courseFilter,
                    'page' => $page - 1
                ]) ?>">Previous</a>
            <?php endif; ?>

            <span>
                Page <?= $page ?> of <?= max(1, $totalPages) ?>
            </span>

            <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query([
                    'q' => $search,
                    'course' => $courseFilter,
                    'page' => $page + 1
                ]) ?>">Next</a>
            <?php endif; ?>

        </div>

    </section>

    <!-- Beginner Courses -->

    <section class="resources">

        <h2>Beginner Courses</h2>

        <div class="resource-container">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="resource-card">

                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                    <p><?= htmlspecialchars($course["description"]) ?></p>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- Course Summaries -->

    <section class="resources">

        <h2>Courses at a Glance</h2>

        <ul>
            <?php foreach ($courseSummaries as $summary): ?>

                <li><?= htmlspecialchars($summary) ?></li>

            <?php endforeach; ?>
        </ul>

    </section>

    <!-- Total Study Time -->

    <section class="resources">

        <h2>Total Study Time</h2>

        <p>
            Total study time: <?= (int) $totalWeeks ?> weeks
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

