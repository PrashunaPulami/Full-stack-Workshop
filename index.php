<?php

require __DIR__ . '/connect.php';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM exam_pets";

if ($search !== '') {
    $sql .= " WHERE petName LIKE ? OR species LIKE ?";
}

$sql .= " ORDER BY petID DESC";

$stmt = $pdo->prepare($sql);

if ($search !== '') {
    $stmt->execute([
        "%$search%",
        "%$search%"
    ]);
} else {
    $stmt->execute();
}

$exam_pets = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Pet Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Pet Management System</h1>

    <a href="add.php" class="add-btn">Add New Pet</a>

    <form method="GET" action="index.php">

        <input
            type="text"
            name="search"
            placeholder="Search by pet name or species..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <button type="submit">Search</button>

        <a href="index.php">Reset</a>

    </form>

    <table>

        <tr>
            <th>petID</th>
            <th>petName</th>
            <th>species</th>
            <th>Actions</th>
        </tr>

        <?php if (count($exam_pets) > 0): ?>

            <?php foreach ($exam_pets as $exam_pet): ?>

            <tr>

                <td>
                    <?= (int)$exam_pet['petID'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($exam_pet['petName']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($exam_pet['species']) ?>
                </td>

                <td>

                    <a href="edit.php?id=<?= (int)$exam_pet['petID'] ?>"
                       class="edit-btn">Edit</a>

                    <form method="POST" action="delete.php"
                          class="inline-form"
                          onsubmit="return confirm('Are you sure?')">

                        <input type="hidden" name="petID"
                               value="<?= (int)$exam_pet['petID'] ?>">

                        <button type="submit" class="delete-btn">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No pets found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>


