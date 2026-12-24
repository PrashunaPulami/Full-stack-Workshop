<?php

require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

$petID = filter_input(INPUT_POST, 'petID', FILTER_VALIDATE_INT);

if (!$petID) {
    exit("Invalid pet ID.");
}

$sql = "DELETE FROM exam_pets WHERE petID = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$petID]);

header("Location: index.php");
exit;

?>
