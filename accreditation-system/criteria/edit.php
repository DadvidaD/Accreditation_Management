<?php
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../index.php?page=criteria/list.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM criteria WHERE id=:id");
$stmt->execute([':id'=>$id]);
$criteria = $stmt->fetch();

if (!$criteria) {
    echo "<p>Criteria not found.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';

    $stmt = $pdo->prepare("UPDATE criteria 
        SET code=:code, title=:title, description=:description 
        WHERE id=:id");
    $stmt->execute(compact('code','title','description','id'));

    header('Location: ../index.php?page=criteria/list.php');
    exit;
}
?>
<h2>Edit Criteria</h2>
<form method="post">
  <div class="form-row">
    <label>Criteria Code</label>
    <input name="code" value="<?=htmlspecialchars($criteria['code'])?>" required />
  </div>
  <div class="form-row">
    <label>Title</label>
    <input name="title" value="<?=htmlspecialchars($criteria['title'])?>" required />
  </div>
  <div class="form-row">
    <label>Description</label>
    <textarea name="description" rows="4"><?=htmlspecialchars($criteria['description'])?></textarea>
  </div>
  <button type="submit">Update</button>
</form>
