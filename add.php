<?php

require __DIR__ . '/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $petName = trim($_POST['petName'] ?? '');
    $species = $_POST['species'] ?? '';

    if ($petName === '' || !in_array($species, ['Dog', 'Cat'], true)) {

        $error = "Please enter a pet name and select a species.";

    } else {

        $sql = "INSERT INTO exam_pets (petName, species)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$petName, $species]);

        header("Location: index.php");
        exit;

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Pet</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Add New Pet</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="add.php">

        <label>Pet Name:</label>

        <input type="text" name="petName" required>

        <label>Species:</label>

        <select name="species" required>

            <option value="">Select Species</option>

            <option value="Dog">Dog</option>

            <option value="Cat">Cat</option>

        </select>

        <button type="submit">Add Pet</button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>

