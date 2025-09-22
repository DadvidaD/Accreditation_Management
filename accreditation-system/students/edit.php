<?php
// students/edit.php
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../index.php?page=students/list.php');
    exit;
}

// Load student
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    echo "<p>Student not found.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $course = $_POST['course'] ?? '';
    $year_level = $_POST['year_level'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $stmt = $pdo->prepare("UPDATE students 
        SET student_id=:student_id, first_name=:first_name, last_name=:last_name, 
            course=:course, year_level=:year_level, email=:email, phone=:phone 
        WHERE id=:id");
    $stmt->execute(compact('student_id','first_name','last_name','course','year_level','email','phone','id'));

    header('Location: ../index.php?page=students/list.php');
    exit;
}
?>
<h2>Edit Student</h2>
<form method="post">
  <div class="form-row">
    <label>Student ID</label>
    <input name="student_id" value="<?=htmlspecialchars($student['student_id'])?>" required />
  </div>
  <div class="form-row">
    <label>First name</label>
    <input name="first_name" value="<?=htmlspecialchars($student['first_name'])?>" required />
  </div>
  <div class="form-row">
    <label>Last name</label>
    <input name="last_name" value="<?=htmlspecialchars($student['last_name'])?>" required />
  </div>
  <div class="form-row">
    <label>Course</label>
    <input name="course" value="<?=htmlspecialchars($student['course'])?>" />
  </div>
  <div class="form-row">
    <label>Year level</label>
    <input name="year_level" value="<?=htmlspecialchars($student['year_level'])?>" />
  </div>
  <div class="form-row">
    <label>Email</label>
    <input type="email" name="email" value="<?=htmlspecialchars($student['email'])?>" />
  </div>
  <div class="form-row">
    <label>Phone</label>
    <input name="phone" value="<?=htmlspecialchars($student['phone'])?>" />
  </div>
  <button type="submit">Update</button>
</form>
