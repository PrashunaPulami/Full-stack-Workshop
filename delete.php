<?php

require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];

// Get resource ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('Invalid resource ID.');
}

// Find resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

// Handle delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Delete resource from database
        $stmt = $pdo->prepare(
            'DELETE FROM Resources WHERE ResourceID = :id'
        );

        $stmt->execute(['id' => $id]);

        // Remove associated image
        if (!empty($resource['ThumbnailFile'])) {

            $imagePath = __DIR__ . '/uploads/' .
                basename($resource['ThumbnailFile']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $errors[] = 'Unable to delete this resource. It may be linked to other records.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Delete Resource</h1>
</header>

<main>

    <div class="resource-form-container">

        <h2>Confirm Deletion</h2>

        <?php foreach ($errors as $error): ?>

            <p class="form-error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endforeach; ?>

        <p>
            Are you sure you want to delete this resource?
        </p>

        <h3>
            <?= htmlspecialchars($resource['Title']) ?>
        </h3>

        <p>
            <?= htmlspecialchars($resource['Description'] ?? '') ?>
        </p>

        <form method="POST" class="resource-form">

            <button
                type="submit"
                style="background-color: #dc3545;"
            >
                Yes, Delete Resource
            </button>

        </form>

        <a href="index.php" class="back-link">
            Cancel and Go Back
        </a>

    </div>

</main>

</body>
</html>
