<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO criteria (code, title, description)
                           VALUES (:code,:title,:description)");
    $stmt->execute(compact('code','title','description'));

    header('Location: ../index.php?page=criteria/list.php');
    exit;
}
?>
<h2>Add Criteria</h2>
<form method="post">
  <div class="form-row">
    <label>Criteria Code</label>
    <input name="code" required />
  </div>
  <div class="form-row">
    <label>Title</label>
    <input name="title" required />
  </div>
  <div class="form-row">
    <label>Description</label>
    <textarea name="description" rows="4"></textarea>
  </div>
  <button type="submit">Save</button>
</form>
