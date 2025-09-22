<?php
// documents/upload.php

// ensure uploads folder exists: /accreditation-system/uploads/
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$allowed = [
  'application/pdf',
  'image/png','image/jpeg','image/jpg',
  'application/msword',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $f = $_FILES['file'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $error = "Upload error code: " . $f['error'];
    } elseif ($f['size'] > 10 * 1024 * 1024) { // limit 10MB
        $error = "File too large (max 10MB).";
    } elseif (!in_array(mime_content_type($f['tmp_name']), $allowed)) {
        $error = "File type not allowed.";
    } else {
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $safeName = bin2hex(random_bytes(8)) . '.' . $ext;
        $dest = $uploadDir . $safeName;
        if (move_uploaded_file($f['tmp_name'], $dest)) {
            $stmt = $pdo->prepare("INSERT INTO documents (filename, original_name, uploaded_by, criteria_id, file_type, file_size)
                                   VALUES (:filename,:original_name,:uploaded_by,:criteria_id,:file_type,:file_size)");
            $stmt->execute([
              ':filename'=>$safeName,
              ':original_name'=>$f['name'],
              ':uploaded_by'=>$_POST['uploaded_by'] ?? 'unknown',
              ':criteria_id'=>$_POST['criteria_id'] ?: null,
              ':file_type'=>mime_content_type($dest),
              ':file_size'=>$f['size']
            ]);
            header('Location: index.php?page=documents/list.php');
            exit;
        } else {
            $error = "Failed to move uploaded file.";
        }
    }
}

$critStmt = $pdo->query("SELECT id, code, title FROM criteria ORDER BY code");
$criteria = $critStmt->fetchAll();
?>
<h2>Upload Document</h2>
<?php if(!empty($error)): ?><div style="color:red"><?=$error?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <div class="form-row">
    <label>File</label>
    <input type="file" name="file" required />
  </div>
  <div class="form-row">
    <label>For criteria (optional)</label>
    <select name="criteria_id">
      <option value="">-- none --</option>
      <?php foreach($criteria as $c): ?>
        <option value="<?=$c['id']?>"><?=htmlspecialchars($c['code'].' - '.$c['title'])?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-row">
    <label>Uploaded by</label>
    <input name="uploaded_by" placeholder="Your name or user" />
  </div>
  <button type="submit">Upload</button>
</form>
