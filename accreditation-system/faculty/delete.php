<?php
include '../config.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM faculty WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}

header('Location: ../index.php?page=faculty/list.php');
exit;
