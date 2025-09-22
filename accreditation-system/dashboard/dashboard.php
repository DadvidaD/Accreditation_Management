<?php

$stmt = $pdo->query("SELECT 
  (SELECT COUNT(*) FROM students) AS students_count,
  (SELECT COUNT(*) FROM faculty) AS faculty_count,
  (SELECT COUNT(*) FROM documents) AS docs_count,
  (SELECT COUNT(*) FROM criteria) AS criteria_count
");
$counts = $stmt->fetch();
?>
<h2>Dashboard</h2>
<div style="display:flex;gap:12px;flex-wrap:wrap">
  <div style="padding:12px;background:#fff;border-radius:8px;min-width:160px">
    <strong>Students</strong>
    <div style="font-size:24px"><?=$counts['students_count']?></div>
  </div>
  <div style="padding:12px;background:#fff;border-radius:8px;min-width:160px">
    <strong>Faculty</strong>
    <div style="font-size:24px"><?=$counts['faculty_count']?></div>
  </div>
  <div style="padding:12px;background:#fff;border-radius:8px;min-width:160px">
    <strong>Documents</strong>
    <div style="font-size:24px"><?=$counts['docs_count']?></div>
  </div>
  <div style="padding:12px;background:#fff;border-radius:8px;min-width:160px">
    <strong>Criteria</strong>
    <div style="font-size:24px"><?=$counts['criteria_count']?></div>
  </div>
</div>
