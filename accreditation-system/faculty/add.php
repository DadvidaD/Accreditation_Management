<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty_id = $_POST['faculty_id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $department = $_POST['department'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO faculty (faculty_id, first_name, last_name, department, email, phone)
                           VALUES (:faculty_id,:first_name,:last_name,:department,:email,:phone)");
    $stmt->execute(compact('faculty_id','first_name','last_name','department','email','phone'));
    header('Location: ../index.php?page=faculty/list.php');
    exit;
}
?>
<h2>Add Faculty</h2>
<form method="post">
  <div class="form-row">
    <label>Faculty ID</label>
    <input name="faculty_id" required />
  </div>
  <div class="form-row">
    <label>First name</label>
    <input name="first_name" required />
  </div>
  <div class="form-row">
    <label>Last name</label>
    <input name="last_name" required />
  </div>
  <div class="form-row">
    <label>Department</label>
    <input name="department" />
  </div>
  <div class="form-row">
    <label>Email</label>
    <input type="email" name="email" />
  </div>
  <div class="form-row">
    <label>Phone</label>
    <input name="phone" />
  </div>
  <button type="submit">Save</button>
</form>
