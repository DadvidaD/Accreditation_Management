<?php
include 'config.php';

// determine page to load
$page = $_GET['page'] ?? 'dashboard/dashboard.php';

// sanitize path to prevent directory traversal
$allowed_prefixes = ['dashboard', 'students', 'faculty', 'criteria', 'documents'];
$parts = explode('/', $page);
if (!in_array($parts[0], $allowed_prefixes)) {
    $page = 'dashboard/dashboard.php';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Accreditation Management System</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <h2 class="brand">Accreditor Management System</h2>
    <nav>
      <a href="index.php?page=dashboard/dashboard.php">Dashboard</a>
      <a href="index.php?page=students/list.php">Students</a>
      <a href="index.php?page=faculty/list.php">Faculty</a>
      <a href="index.php?page=criteria/list.php">Criteria</a>
      <a href="index.php?page=documents/list.php">Documents</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="content">
    <header class="topbar">
      <button id="toggleSidebar" class="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <h1>Accreditation Management System</h1>
    </header>

    <section class="page">
      <?php
      // include the requested page safely
      $fullpath = __DIR__ . '/' . $page;
      if (file_exists($fullpath)) {
          include $fullpath;
      } else {
          echo "<p>Page not found.</p>";
      }
      ?>
    </section>
  </main>

  <script src="js/main.js"></script>
</body>
</html>
