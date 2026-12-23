<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $petID = $_POST["petID"];
    $petName = $_POST["petName"];
    $species = $_POST["Species"];

    $sql = "INSERT INTO exam_pets (petID, petName, species)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$petID, $petName, $species]);

    exit;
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

    <form action="add.php" method="POST">

        <label>petName:</label>
        <input type="text" name="title" required>

        <label>species:</label>
        <select name="category" required>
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