<?php
include '../config.php';
$id = $_GET['id'] ?? null;
if ($id) {
  $stmt = $pdo->prepare("SELECT filename FROM documents WHERE id = :id");
  $stmt->execute([':id'=>$id]);
  $row = $stmt->fetch();
  if ($row) {
      $file = __DIR__ . '/../uploads/' . $row['filename'];
      if (file_exists($file)) @unlink($file);
      $del = $pdo->prepare("DELETE FROM documents WHERE id = :id");
      $del->execute([':id'=>$id]);
  }
}
header('Location: ../index.php?page=documents/list.php');
exit;
