<?php
// students/delete.php
include '../config.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}

header('Location: ../index.php?page=students/list.php');
exit;
