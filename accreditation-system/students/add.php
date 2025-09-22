<?php
// students/add.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $course = $_POST['course'] ?? '';
    $year_level = $_POST['year_level'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO students (student_id, first_name, last_name, course, year_level, email, phone)
                           VALUES (:student_id,:first_name,:last_name,:course,:year_level,:email,:phone)");
    $stmt->execute(compact('student_id','first_name','last_name','course','year_level','email','phone'));
    header('Location: index.php?page=students/list.php');
    exit;
}
?>
<h2>Add Student</h2>
<form method="post">
  <div class="form-row">
    <label>Student ID</label>
    <input name="student_id" required />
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
    <label>Course</label>
    <input name="course" />
  </div>
  <div class="form-row">
    <label>Year level</label>
    <input name="year_level" />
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
