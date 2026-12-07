<?php
$servername = "db_server";
$username = "root";
$password = "123456";
$dbname = "calorie_app";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed"); }
$result_text = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food = trim($_POST['food_name']); $weight = (float)$_POST['weight'];
    $c = 0;
    if ($food == "تفاحة" || $food == "apple") $c = 52;
    if ($food == "موز" || $food == "banana") $c = 89;
    if ($food == "تمر" || $food == "dates") $c = 277;
    if ($food == "رز" || $food == "rice") $c = 130;
    if ($food == "دجاج" || $food == "chicken") $c = 165;
    if ($c > 0 && $weight > 0) {
        $total = ($c / 100) * $weight;
        $result_text = "الوزن: $weight جرام من $food يحتوي على <strong>" . round($total) . "</strong> سعرة حرارية.";
        $conn->query("INSERT INTO meals (food_name, calories) VALUES ('$food ($weight g)', " . round($total) . ")");
    }
}
$history = $conn->query("SELECT * FROM meals ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html><html dir="rtl"><head><meta charset="UTF-8"><title>🍎 SmartBite | اللقمة الذكية</title>
<style>
body { font-family: 'Segoe UI', Tahoma, sans-serif; text-align: center; padding: 50px 20px; background: linear-gradient(135deg, #f0f8f1 0%, #e0f2e9 100%); color: #333; }
h2 { color: #2e7d32; text-shadow: 1px 1px 3px rgba(0,0,0,0.1); font-size: 2.5em; margin-bottom: 10px; }
p { color: #555; font-size: 1.1em; margin-bottom: 30px;}
input { padding: 12px; margin: 5px; border-radius: 8px; border: 2px solid #c8e6c9; font-size: 1em; width: 200px; transition: 0.3s; }
input:focus { border-color: #4caf50; outline: none; }
button { padding: 12px 30px; background: #4caf50; color: white; border: none; cursor: pointer; border-radius: 8px; font-weight: bold; font-size: 1.1em; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s; }
button:hover { background: #388e3c; transform: translateY(-2px); }
.result { margin: 30px auto; padding: 20px; background: #d4edda; color: #155724; border-radius: 10px; width: 60%; font-size: 1.3em; border: 1px solid #c3e6cb; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
table { margin: 30px auto; border-collapse: collapse; width: 60%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
th, td { border: 1px solid #eee; padding: 15px; font-size: 1.1em; }
th { background: #2e7d32; color: white; font-weight: normal; }
tr:nth-child(even) { background: #f9f9f9; }
tr:hover { background: #f1f8e9; transition: 0.2s; }
h3 { margin-top: 50px; color: #2e7d32;}
</style></head><body>
<h2>🍎 SmartBite | اللقمة الذكية</h2>
<p>اكتبي اسم الأكلة (تفاحة، موز، تمر، رز، دجاج) والوزن بالجرام لحساب السعرات</p>
<form method="POST"><input type="text" name="food_name" placeholder="اسم الأكلة" required><input type="number" step="0.1" name="weight" placeholder="الوزن بالجرام" required><button type="submit">احسب السعرات</button></form>
<?php if ($result_text != ""): ?><div class="result"><?= $result_text ?></div><?php endif; ?>
<h3>📊 آخر العمليات المحسوبة</h3><table><tr><th>الأكلة والوزن</th><th>السعرات الحرارية</th></tr>
<?php while($row = $history->fetch_assoc()): ?><tr><td><?= $row['food_name'] ?></td><td><strong><?= $row['calories'] ?></strong></td></tr><?php endwhile; ?>
</table></body></html>
