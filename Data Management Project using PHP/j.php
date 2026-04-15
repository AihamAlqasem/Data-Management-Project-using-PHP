<?php
$input = $_POST['number'] ?? '';
$output = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($input === '') {
        $output = 'Please enter a number';
    } else {
        $converted = numberToWords($input);
        $output = $converted;
    }
}
function numberToWords($num) {
    $words = array(
        0 => 'zero',1 => 'one',2 => 'two',3 => 'three',4 => 'four',5 => 'five',6 => 'six',7 => 'seven',8 => 'eight',9 => 'nine',10 => 'ten',11 => 'eleven',12 => 'twelve',13 => 'thirteen',14 => 'fourteen',15 => 'fifteen',16 => 'sixteen',17 => 'seventeen',18 => 'eighteen',19 => 'nineteen',20 => 'twenty',30 => 'thirty',40 => 'forty',50 => 'fifty',60 => 'sixty',70 => 'seventy',80 => 'eighty',90 => 'ninety'
    );

    if ($num < 21) {
        return $words[$num];
    } elseif ($num < 100) {
        return $words[10 * floor($num/10)] . (($num % 10) ? '-' . $words[$num % 10] : '');
    } elseif ($num < 1000) {
        return $words[floor($num/100)] . ' hundred' . (($num % 100) ? ' and ' . numberToWords($num % 100) : '');
    } else {
        return (string)$num; 
    }
}

?>
<!doctype html>
<html lang="ar">
<head>
<meta charset="utf-8">
<title>تحويل رقم إلى نص - Number to Words</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
    body{font-family: Arial, sans-serif;background:#f7f7f9;padding:20px;direction:rtl}
    .container{max-width:820px;margin:0 auto;background:#fff;border-radius:8px;padding:18px;box-shadow:0 2px 8px rgba(0,0,0,.06)}
    h1{font-size:20px;margin:0 0 12px}
    form{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
    input[type="text"]{padding:8px 10px;font-size:16px;border:1px solid #ccc;border-radius:4px;width:220px}
    button{padding:9px 14px;font-size:15px;border:none;border-radius:6px;cursor:pointer;background:#2b6cb0;color:#fff}
    .tables{display:flex;gap:16px;margin-top:18px;flex-wrap:wrap}
    table{border-collapse:collapse;width:100%;max-width:380px}
    th,td{border:1px solid #ddd;padding:10px;text-align:center}
    th{background:#f1f5f9}
    .note{color:#666;margin-top:10px;font-size:14px}
    @media (max-width:640px){form{flex-direction:column;align-items:stretch}}
</style>
</head>
<body>
<div class="container">
    <h1>تحويل الرقم إلى نص بالإنجليزية — (Number to Words)</h1>
    <form method="post" action="">
        <label for="number">أدخل رقمًا:</label>
        <input id="number" name="number" type="text" value="<?php echo htmlspecialchars($input); ?>" >
        <button type="submit">حوّل</button>
        <button type="button" onclick="document.getElementById('number').value='';">مسح</button>
    </form>

    <div class="tables">
        <table>
            <thead><tr><th>المدخل</th></tr></thead>
            <tbody>
                <tr><td><?php echo $input === '' ? '-' : htmlspecialchars($input); ?></td></tr>
            </tbody>
        </table>
        <table>
            <thead><tr><th>الناتج كتابياً (English)</th></tr></thead>
            <tbody>
                <tr><td><?php echo $output === '' ? '-' : htmlspecialchars($output); ?></td></tr>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>