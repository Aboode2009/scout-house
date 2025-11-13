<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>رفع فيديو جديد</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>📤 رفع فيديو جديد</h2>

  <form action="upload.php" method="POST" enctype="multipart/form-data">
      <label>اختر الفيديو:</label><br>
      <input type="file" name="video" accept="video/*" required><br><br>
      
      <label>اسم الفيديو:</label><br>
      <input type="text" name="title" placeholder="اكتب اسم الفيديو" required><br><br>

      <button type="submit" name="upload">رفع الفيديو</button>
  </form>
</body>
</html>
<?php
include 'config.php'; // الاتصال بقاعدة البيانات

if (isset($_POST['upload'])) {

    $title = $_POST['title'];
    $target_dir = "uploads/";
    $video_name = basename($_FILES["video"]["name"]);
    $target_file = $target_dir . $video_name;

    // إنشاء مجلد الرفع إذا ما موجود
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // التحقق من أن الملف فعلاً فيديو
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = array("mp4", "avi", "mov", "wmv", "mkv");

    if (in_array($file_type, $allowed_types)) {
        if (move_uploaded_file($_FILES["video"]["tmp_name"], $target_file)) {
            // حفظ الفيديو بقاعدة البيانات
            $sql = "INSERT INTO videos (title, file_name) VALUES ('$title', '$video_name')";
            if ($conn->query($sql) === TRUE) {
                echo "✅ تم رفع الفيديو بنجاح!";
            } else {
                echo "❌ خطأ في حفظ البيانات: " . $conn->error;
            }
        } else {
            echo "⚠️ فشل في رفع الملف للسيرفر.";
        }
    } else {
        echo "❌ نوع الملف غير مدعوم، استخدم mp4 أو avi أو mov.";
    }
}
?>
