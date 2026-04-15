 <?php
require 'config.php';

// دالة مساعدة لعرض الصور مع التحقق من وجودها
function getImageSrc($fileName) {
    if (empty($fileName)) {
        return 'placeholder.jpg'; // صورة افتراضية
    }

    // أضف مجلد photo قبل اسم الملف
    $fileName = 'photo/' . $fileName;

    // تحقق من وجود الملف
    if (file_exists(__DIR__ . '/' . $fileName)) {
        return $fileName;
    }

    return 'placeholder.jpg';
}


// جلب البيانات لكل جدول
$tables = [
    'banars' => "SELECT * FROM banars",
    'depts' => "SELECT * FROM depts",
    'our_helps' => "SELECT * FROM our_helps",
    'photo_view' => "SELECT * FROM photo_view",
    'producers' => "SELECT * FROM producers",
    'works' => "SELECT * FROM works"
];

$data = [];
foreach ($tables as $key => $sql) {
    $stmt = $pdo->query($sql);
    $data[$key] = $stmt->fetchAll();
}
?>
<!doctype html>
<html lang="ar">
<head>
<meta charset="utf-8">
<title>Dashboard - عرض البيانات</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-img-top { width:100%; height:200px; object-fit:cover; }
.section-title { margin-top:30px; margin-bottom:15px; }
</style>
</head>
<body class="p-4">
<div class="container">

    <?php foreach ($data as $table => $rows): ?>
        <h3 class="section-title text-primary"><?= ucfirst(str_replace('_',' ',$table)) ?></h3>
        <div class="row gy-3">

        <?php if (count($rows) === 0): ?>
            <div class="col-12"><div class="alert alert-info">لا توجد بيانات في جدول <?= $table ?></div></div>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
            <div class="col-md-4">
                <div class="card">
                    <?php
                    // تحديد أي حقل صورة موجود
                    $imgFields = ['photo'];
                    $imgSrc = 'placeholder.png';
                    foreach ($imgFields as $f) {
                        if (!empty($row[$f])) {
                            $imgSrc = getImageSrc($row[$f]);
                            break;
                        }
                    }
                    ?>
                    
                    <img src="<?= htmlspecialchars($imgSrc) ?>" class="card-img-top" alt="صورة">
                    <div class="card-body">
                        <?php
                        // عرض بيانات حسب الجدول
                        switch($table){
                            case 'banars':
                                // فقط الصورة
                                echo "";
                                break;
                            case 'depts':
                                echo "<h5 class='card-title'>".htmlspecialchars($row['name'] ?? '')."</h5>";
                                echo "<p class='card-text'>تاريخ: ".htmlspecialchars($row['date'] ?? '')."</p>";
                                break;
                            case 'our_helps':
                                echo "<p class='card-text'>رقم الهاتف: ".htmlspecialchars($row['phone'] ?? '')."</p>";
                                echo "<p class='card-text'>".htmlspecialchars($row['name'] ?? '')."</p>";
                                break;
                            case 'photo_view':
                                echo "";
                                break;
                            case 'producers':
                                echo "<h5 class='card-title'>".htmlspecialchars($row['name'] ?? '')."</h5>";
                                echo "<p class='card-text'>".nl2br(htmlspecialchars($row['descrebtion'] ?? ''))."</p>";
                                echo "<p class='card-text'>السعر: ".htmlspecialchars($row['price'] ?? '')."</p>";
                                break;
                            case 'works':
                                echo "<p class='card-text'>".nl2br(htmlspecialchars($row['descrebtion'] ?? ''))."</p>";
                                break;
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

</div>
</body>
</html>
