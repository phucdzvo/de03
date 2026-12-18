<?php
require 'config.php';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
if (!$conn->connect_error && $_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['name'] ?? '') !== '') {
    $conn->set_charset('utf8mb4');
    $stmt = $conn->prepare('INSERT INTO `user` (name) VALUES (?)');
    $stmt->bind_param('s', $_POST['name']);
    $stmt->execute();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>De 03 - Danh sach user</title></head>
<body>
  <h1>Danh sach user</h1>
  <p>Xin chao</p>
  <p>Nguyen Hoang Phuc - DH52301551 - D23_TH03</p>
    <form method="post">
    Ten: <input name="name" required>
    <button type="submit">Them user</button>
  </form>
  <?php if ($conn->connect_error): ?>
    <p>Loi ket noi database: <?php echo htmlspecialchars($conn->connect_error); ?></p>
  <?php else: ?>
    <?php
      $conn->set_charset('utf8mb4');
      $rs = $conn->query('SELECT id, name FROM `user` ORDER BY id');
    ?>
    <table border="1" cellpadding="6">
      <tr><th>id</th><th>name</th></tr>
      <?php while ($r = $rs->fetch_assoc()): ?>
        <tr><td><?php echo $r['id']; ?></td><td><?php echo htmlspecialchars($r['name']); ?></td></tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
</body>
</html>
