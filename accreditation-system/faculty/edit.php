<?php
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../index.php?page=faculty/list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM faculty WHERE id=:id");
$stmt->execute([':id'=>$id]);
$faculty = $stmt->fetch();

if (!$faculty) {
    echo "<p>Faculty not found.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty_id = $_POST['faculty_id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $department = $_POST['department'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $stmt = $pdo->prepare("UPDATE faculty 
        SET faculty_id=:faculty_id, first_name=:first_name, last_name=:last_name, 
            department=:department, email=:email, phone=:phone 
        WHERE id=:id");
    $stmt->execute(compact('faculty_id','first_name','last_name','department','email','phone','id'));

    header('Location: ../index.php?page=faculty/list.php');
    exit;
}
?>
<h2>Edit Faculty</h2>
<form method="post">
  <div class="form-row">
    <label>Faculty ID</label>
    <input name="faculty_id" value="<?=htmlspecialchars($faculty['faculty_id'])?>" required />
  </div>
  <div class="form-row">
    <label>First name</label>
    <input name="first_name" value="<?=htmlspecialchars($faculty['first_name'])?>" required />
  </div>
  <div class="form-row">
    <label>Last name</label>
    <input name="last_name" value="<?=htmlspecialchars($faculty['last_name'])?>" required />
  </div>
  <div class="form-row">
    <label>Department</label>
    <input name="department" value="<?=htmlspecialchars($faculty['department'])?>" />
  </div>
  <div class="form-row">
    <label>Email</label>
    <input type="email" name="email" value="<?=htmlspecialchars($faculty['email'])?>" />
  </div>
  <div class="form-row">
    <label>Phone</label>
    <input name="phone" value="<?=htmlspecialchars($faculty['phone'])?>" />
  </div>
  <button type="submit">Update</button>
</form>
