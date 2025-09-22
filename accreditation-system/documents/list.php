<?php

$stmt = $pdo->query("SELECT d.*, c.code AS criteria_code, c.title AS criteria_title
                     FROM documents d
                     LEFT JOIN criteria c ON d.criteria_id = c.id
                     ORDER BY d.uploaded_at DESC");
$docs = $stmt->fetchAll();
?>
<h2>
  Documents 
  <a href="index.php?page=documents/upload.php" style="float:right">
    <button>Upload</button>
  </a>
</h2>
<table class="table">
  <thead>
    <tr>
      <th>Name</th>
      <th>Criteria</th>
      <th>Uploaded by</th>
      <th>Size</th>
      <th>Uploaded at</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($docs as $d): ?>
      <tr>
        <td><?=htmlspecialchars($d['original_name'])?></td>
        <td><?= $d['criteria_code'] ? htmlspecialchars($d['criteria_code'].' - '.$d['criteria_title']) : '—' ?></td>
        <td><?=htmlspecialchars($d['uploaded_by'])?></td>
        <td><?=round($d['file_size']/1024,2)?> KB</td>
        <td><?=htmlspecialchars($d['uploaded_at'])?></td>
        <td>
          <a href="uploads/<?=rawurlencode($d['filename'])?>" target="_blank">View</a> |
          <a href="documents/delete.php?id=<?=$d['id']?>" onclick="return confirm('Delete file?')">Delete</a>
        </td>
      </tr>
    <?php endforeach;?>
  </tbody>
</table>
