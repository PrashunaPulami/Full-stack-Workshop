<?php

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid resource ID.');
}

// Get existing resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Get courses for dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Courses ORDER BY CourseName'
)->fetchAll();

$title = $resource['Title'];
$description = $resource['Description'];
$courseId = $resource['CourseID'];
$thumbnailFile = null;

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

    // Validate new image if selected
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

    // Update resource
    if (empty($errors)) {

        $uploadedPath = null;
        $oldThumbnail = $resource['ThumbnailFile'];

        try {

            // Save new image if selected
            if ($thumbnailFile !== null) {

                $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

                if (!move_uploaded_file(
                    $_FILES['file']['tmp_name'],
                    $uploadedPath
                )) {
                    throw new RuntimeException('Could not save uploaded image.');
                }
            }

            // Update database
            $stmt = $pdo->prepare(
                'UPDATE Resources
                 SET Title = :title,
                     Description = :description,
                     CourseID = :course,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile,
                'id' => $id
            ]);

            // Remove old image after successful update
            if (
                $thumbnailFile !== null &&
                !empty($oldThumbnail)
            ) {
                $oldPath = __DIR__ . '/uploads/' . basename($oldThumbnail);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (Throwable $e) {

            // Remove new image if update fails
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());
            $errors[] = 'Could not update resource. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Edit Resource</h1>
    <a href="logout.php">Logout</a>
</header>

<main>

    <div class="resource-form-container">

        <h2>Update Learning Resource</h2>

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
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <label for="description">Description</label>

            <textarea
                id="description"
                name="description"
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

            <label>Current Image</label>

            <?php if (!empty($resource['ThumbnailFile'])): ?>

                <img
                    src="uploads/<?= rawurlencode(basename($resource['ThumbnailFile'])) ?>"
                    alt="Current resource image"
                    style="width:150px; border-radius:8px;"
                >

            <?php else: ?>

                <p>No image uploaded.</p>

            <?php endif; ?>

            <label for="file">Upload New Image (Optional)</label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit">Update Resource</button>

        </form>

        <a href="index.php" class="back-link">
            ← Back to StudyHub
        </a>

    </div>

</main>

</body>
</html>
