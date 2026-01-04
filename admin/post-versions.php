<?php
session_start();
require_once('../db/config.php');
require_once('../const/check_session.php');

if ($res != '1' || $_SESSION['role'] !== 'admin') {
  $_SESSION['reply'] = array(array("danger", "Access denied"));
  header("location:./");
  exit;
}

$post_id = intval($_GET['post_id']);

$conn = new PDO(
  'mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset,
  DBUser,
  DBPass,
  array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
);

$stmt = $conn->prepare("
  SELECT v.*, a.email 
  FROM tbl_post_versions v
  LEFT JOIN tbl_admin a ON v.created_at = a.id
  WHERE post_id = ?
  ORDER BY created_at DESC
");
$stmt->execute([$post_id]);
$versions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Post Versions</title>
  <link href="../cpanel/dist/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container mt-30">
  <h3>Version History</h3>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($versions as $v) { ?>
      <tr>
        <td><?php echo $v['id']; ?></td>
        <td><?php echo htmlspecialchars($v['title']); ?></td>
        <td><?php echo $v['created_at']; ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
