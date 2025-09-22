<?php
// students/list.php
$stmt = $pdo->query("SELECT * FROM students ORDER BY created_at DESC");
$students = $stmt->fetchAll();
?>
<h2>Students <a href="index.php?page=students/add.php" style="float:right"><button>Add Student</button></a></h2>

<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th>Course</th><th>Email</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach($students as $s): ?>
      <tr>
        <td><?=htmlspecialchars($s['student_id'])?></td>
        <td><?=htmlspecialchars($s['first_name'].' '.$s['last_name'])?></td>
        <td><?=htmlspecialchars($s['course'])?></td>
        <td><?=htmlspecialchars($s['email'])?></td>
        <td>
          <a href="index.php?page=students/edit.php&id=<?=$s['id']?>">Edit</a> |
          <a href="students/delete.php?id=<?=$s['id']?>" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
