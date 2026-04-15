<?php
$data = [
    ["key" => 5, "value" => "Apple"],
    ["key" => 2, "value" => "Orange"],
    ["key" => 8, "value" => "Banana"],
    ["key" => 1, "value" => "Mango"],
    ["key" => 7, "value" => "Grapes"],
];

// استلام اختيارات المستخدم
$column = $_POST['column'] ?? 'key';   
$order  = $_POST['order'] ?? 'desc';    

// الترتيب
usort($data, function($a, $b) use ($column, $order) {
    if ($a[$column] == $b[$column]) return 0;
    if ($order === 'asc') {
        return ($a[$column] < $b[$column]) ? -1 : 1;
    } else {
        return ($a[$column] > $b[$column]) ? -1 : 1;
    }
});
?>
<!doctype html>
<html lang="ar">
<head>
<meta charset="utf-8">
<title>ترتيب جدول</title>
<style>
    body{font-family:Arial,sans-serif;direction:rtl;background:#f8f9fa;padding:20px}
    .container{max-width:700px;margin:auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.1)}
    h2{margin-bottom:15px}
    form{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px}
    select,button{padding:8px 10px;font-size:15px;border-radius:5px;border:1px solid #ccc}
    button{background:#2b6cb0;color:#fff;cursor:pointer}
    table{width:100%;border-collapse:collapse;margin-top:10px}
    th,td{border:1px solid #ccc;padding:10px;text-align:center}
    th{background:#e2e8f0}
</style>
</head>
<body>
<div class="container">
    <h2> جدول للترتيب</h2>
    <form method="post">
        <label>الترتيب حسب:</label>
        <select name="column">
            <option value="key"   <?php if($column==='key') echo 'selected';?>>المفتاح (Key)</option>
            <option value="value" <?php if($column==='value') echo 'selected';?>>القيمة (Value)</option>
        </select>
        <select name="order">
            <option value="asc"  <?php if($order==='asc') echo 'selected';?>>تصاعدي</option>
            <option value="desc" <?php if($order==='desc') echo 'selected';?>>تنازلي</option>
        </select>
        <button type="submit">🔄 رتب</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Key</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['key']); ?></td>
                <td><?php echo htmlspecialchars($row['value']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>