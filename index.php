<?php
require "connect.php";

$search = $_GET["search"] ?? "";

$sql = "SELECT * FROM exam_pet
        WHERE petName LIKE ? OR species LIKE ?
        ORDER BY petID DESC";

$stmt = $pdo->prepare($sql);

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
            placeholder="Search by petName or species..."
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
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
                <td><?= $exam_pet['petID'] ?></td>
                <td><?= htmlspecialchars($exam_pet['petName']) ?></td>
                <td><?= htmlspecialchars($exam_pet['species']) ?></td>
                
                <td>
                    <a href="edit.php?id=<?= $exam_pet['petID'] ?>"
                       class="edit-btn">Edit</a>

                    <a href="delete.php?id=<?= $exam_pet['petID'] ?>"
                       class="delete-btn"
                       onclick="return confirm('Are you sure?')">
                       Delete
                    </a>
                </td>
            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="6">No pets found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
