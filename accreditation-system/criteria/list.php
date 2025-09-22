<?php
$stmt = $pdo->query("SELECT * FROM criteria ORDER BY created_at DESC");
$criteria = $stmt->fetchAll();
?>
<h2>Criteria <a href="index.php?page=criteria/add.php" style="float:right"><button>Add Criteria</button></a></h2>

<table class="table">
  <thead>
    <tr>
      <th>Code</th>
      <th>Title</th>
      <th>Description</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($criteria as $c): ?>
      <tr>
        <td><?=htmlspecialchars($c['code'])?></td>
        <td><?=htmlspecialchars($c['title'])?></td>
        <td><?=nl2br(htmlspecialchars($c['description']))?></td>
        <td>
          <a href="index.php?page=criteria/edit.php&id=<?=$c['id']?>">Edit</a> |
          <a href="criteria/delete.php?id=<?=$c['id']?>" onclick="return confirm('Delete this criteria?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
