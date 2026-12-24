<?php

require __DIR__ . '/connect.php';

$petID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$petID) {
    exit("Invalid pet ID.");
}

$stmt = $pdo->prepare("SELECT * FROM exam_pets WHERE petID = ?");
$stmt->execute([$petID]);

$pet = $stmt->fetch();

if (!$pet) {
    exit("Pet not found.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $petName = trim($_POST['petName'] ?? '');
    $species = $_POST['species'] ?? '';

    if ($petName === '' || !in_array($species, ['Dog', 'Cat'], true)) {

        $error = "Please enter valid pet details.";

    } else {

        $sql = "UPDATE exam_pets
                SET petName = ?, species = ?
                WHERE petID = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$petName, $species, $petID]);

        header("Location: index.php");
        exit;

    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pet</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Edit Pet</h2>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Pet Name:</label>

        <input type="text" name="petName"
               value="<?= htmlspecialchars($_POST['petName'] ?? $pet['petName']) ?>"
               required>

        <label>Species:</label>

        <select name="species" required>

            <option value="Dog"
                <?= (($_POST['species'] ?? $pet['species']) === 'Dog') ? 'selected' : '' ?>>
                Dog
            </option>

            <option value="Cat"
                <?= (($_POST['species'] ?? $pet['species']) === 'Cat') ? 'selected' : '' ?>>
                Cat
            </option>

        </select>

        <button type="submit">Update Pet</button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>
