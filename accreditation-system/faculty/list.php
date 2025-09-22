<?php
$stmt = $pdo->query("SELECT * FROM faculty ORDER BY created_at DESC");
$faculty = $stmt->fetchAll();
?>
<h2>Faculty <a href="index.php?page=faculty/add.php" style="float:right"><button>Add Faculty</button></a></h2>

<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach($faculty as $f): ?>
      <tr>
        <td><?=htmlspecialchars($f['faculty_id'])?></td>
        <td><?=htmlspecialchars($f['first_name'].' '.$f['last_name'])?></td>
        <td><?=htmlspecialchars($f['department'])?></td>
        <td><?=htmlspecialchars($f['email'])?></td>
        <td>
          <a href="index.php?page=faculty/edit.php&id=<?=$f['id']?>">Edit</a> |
          <a href="faculty/delete.php?id=<?=$f['id']?>" onclick="return confirm('Delete this faculty?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
