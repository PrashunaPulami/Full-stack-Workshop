<?php

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$title = '';
$description = '';
$courseId = '';
$errors = [];

$thumbnailFile = null;

if (
    isset($_FILES['file']) &&
    $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE
) {
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed.';
    } elseif ($_FILES['file']['size'] > $maxSize) {
        $errors[] = 'Image must be smaller than 2 MB.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['file']['tmp_name']);

        if (!isset($allowed[$mime])) {
            $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
        } else {
            $thumbnailFile = bin2hex(random_bytes(16))
                . '.' . $allowed[$mime];
        }
    }
}

// Get courses for dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate title
    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate course
    if (!$courseId) {
        $errors[] = 'Please select a valid course.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Courses WHERE CourseID = :id'
        );
        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Selected course does not exist.';
        }
    }

    // Insert resource
    if (empty($errors)) {

        $uploadedPath = null;

        try {

            // Move uploaded image into uploads folder
            if ($thumbnailFile !== null) {

                $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

                if (!move_uploaded_file(
                    $_FILES['file']['tmp_name'],
                    $uploadedPath
                )) {
                    throw new RuntimeException('Could not save uploaded image.');
                }
            }

            // Save resource details and image filename
            $stmt = $pdo->prepare(
                'INSERT INTO Resources
                (Title, Description, CourseID, ThumbnailFile)
                VALUES (:title, :description, :course, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile
            ]);

            header('Location: index.php');
            exit;

        } catch (Throwable $e) {

            // Remove uploaded image if database insert fails
            if ($uploadedPath !== null && file_exists($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());
            $errors[] = 'Could not add resource. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Resource - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Add New Resource</h1>
    <a href="logout.php">Logout</a>
</header>

<main>

    <div class="resource-form-container">

        <h2>Add New Learning Resource</h2>

        <?php foreach ($errors as $error): ?>
            <p class="form-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data" class="resource-form">

            <label for="title">Resource Title</label>
            <input
                type="text"
                id="title"
                name="title"
                placeholder="Enter resource title"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                placeholder="Enter resource description"
                required
            ><?= htmlspecialchars($description) ?></textarea>

            <label for="course_id">Select Course</label>

            <select name="course_id" id="course_id" required>
                <option value="">Choose a course</option>

                <?php foreach ($courses as $course): ?>
                    <option
                        value="<?= (int) $course['CourseID'] ?>"
                        <?= (string) $courseId === (string) $course['CourseID'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="file">Upload Resource Image</label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Add Resource</button>

        </form>

        <a href="index.php" class="back-link">
            ← Back to StudyHub
        </a>

    </div>

</main>
</body>
</html>
