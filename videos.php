<?php
include 'config.php';
$result = $conn->query("SELECT * FROM videos ORDER BY upload_date DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>عرض الفيديوهات</title>
</head>
<body>
  <h2>🎞️ قائمة الفيديوهات</h2>

  <?php while($row = $result->fetch_assoc()): ?>
    <div style="margin-bottom: 20px;">
      <h3><?= $row['title'] ?></h3>
      <video width="400" controls>
        <source src="uploads/<?= $row['file_name'] ?>" type="video/mp4">
      </video>
    </div>
  <?php endwhile; ?>

</body>
</html>
