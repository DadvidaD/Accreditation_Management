<?php
include '../config.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM criteria WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}

header('Location: ../index.php?page=criteria/list.php');
exit;
