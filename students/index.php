<?php
require 'db.php';

$message = '';
$error = '';

// حذف بطاقة
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('SELECT image FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        if ($row['image'] && file_exists('uploads/' . $row['image'])) {
            unlink('uploads/' . $row['image']);
        }
        $pdo->prepare('DELETE FROM students WHERE id = ?')->execute([$id]);
    }
    header('Location: index.php?deleted=1');
    exit;
}

// إضافة طالب
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $imageName = null;

    if ($name === '' || $status === '') {
        $error = 'الرجاء تعبئة اسم الطالب وحالة الطالب.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed) || $_FILES['image']['error'] !== UPLOAD_ERR_OK
                || !getimagesize($_FILES['image']['tmp_name'])) {
                $error = 'الملف يجب أن يكون صورة صالحة (jpg, png, gif, webp).';
            } else {
                $imageName = uniqid('st_', true) . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $imageName);
            }
        }
        if ($error === '') {
            $stmt = $pdo->prepare('INSERT INTO students (name, status, image) VALUES (?, ?, ?)');
            $stmt->execute([$name, $status, $imageName]);
            header('Location: index.php?added=1');
            exit;
        }
    }
}

if (isset($_GET['added'])) $message = 'تمت إضافة الطالب بنجاح ✅';
if (isset($_GET['deleted'])) $message = 'تم حذف البطاقة 🗑️';

$students = $pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>بيانات الطلاب</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>🎓 بيانات الطلاب</h1>

    <?php if ($message): ?><div class="alert success"><?= $message ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <!-- نموذج الإضافة -->
    <form class="form-card" method="post" enctype="multipart/form-data">
      <h2>إضافة طالب</h2>

      <label for="image">صورة الطالب</label>
      <input type="file" id="image" name="image" accept="image/*">

      <label for="name">اسم الطالب</label>
      <input type="text" id="name" name="name" placeholder="اكتب اسم الطالب" required>

      <label for="status">حالة الطالب</label>
      <input type="text" id="status" name="status" placeholder="مثال: منتظم / مستجد / متخرج" required>

      <button type="submit">إضافة</button>
    </form>

    <!-- البطاقات -->
    <h2 class="section-title">قائمة الطلاب (<?= count($students) ?>)</h2>
    <section class="cards">
      <?php if (!$students): ?>
        <p class="empty">لا يوجد طلاب بعد.</p>
      <?php endif; ?>

      <?php foreach ($students as $s): ?>
        <article class="card">
          <div class="card-img">
            <?php if ($s['image']): ?>
              <img src="uploads/<?= htmlspecialchars($s['image']) ?>" alt="صورة الطالب">
            <?php else: ?>
              <span class="no-img">👤</span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <p><strong>الاسم:</strong> <?= htmlspecialchars($s['name']) ?></p>
            <p><strong>الحالة:</strong> <?= htmlspecialchars($s['status']) ?></p>
          </div>
          <a class="delete" href="?delete=<?= (int)$s['id'] ?>" onclick="return confirm('حذف هذا الطالب؟')">حذف</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>
</body>
</html>
