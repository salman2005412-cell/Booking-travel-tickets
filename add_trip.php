<?php
include 'db.php';

$message = "";

// إذا ضغط زر "إضافة"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $company_name   = $_POST['company_name'];
    $from_city      = $_POST['from_city'];
    $to_city        = $_POST['to_city'];
    $travel_date    = $_POST['travel_date'];
    $departure_time = $_POST['departure_time'];
    $arrival_time   = $_POST['arrival_time'];
    $price          = $_POST['price'];

    // إدخال الرحلة
    $sql = "INSERT INTO trips 
            (company_name, from_city, to_city, travel_date, departure_time, arrival_time, price)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssd",
        $company_name, $from_city, $to_city,
        $travel_date, $departure_time, $arrival_time, $price
    );

    if ($stmt->execute()) {
        $message = "✅ تمت إضافة الرحلة بنجاح";
    } else {
        $message = "❌ خطأ: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة رحلة جديدة</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; }
        header { background: #17365d; color: white; padding: 20px; text-align: center; }
        .container { max-width: 600px; margin: 30px auto; background: white; padding: 25px; border-radius: 10px; }
        label { display: block; margin-top: 12px; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 12px; background: #17365d; color: white; border: none; cursor: pointer; font-size: 16px; }
        button:hover { background: #0d2540; }
        .msg { padding: 12px; margin-bottom: 15px; border-radius: 5px; text-align: center; background: #d4edda; color: #155724; }
        .msg.err { background: #f8d7da; color: #721c24; }
        a { color: #17365d; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>س
<header>
    <h1>➕ إضافة رحلة جديدة</h1>
</header>

<div class="container">

    <?php if ($message): ?>
        <div class="msg <?php echo strpos($message, '❌') !== false ? 'err' : ''; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>اسم الشركة</label>
        <input type="text" name="company_name" required>

        <label>مدينة الانطلاق</label>
        <select name="from_city" required>
            <option value="">اختر</option>
            <option value="صنعاء">صنعاء</option>
            <option value="تعز">تعز</option>
            <option value="إب">إب</option>
            <option value="الحديدة">الحديدة</option>
        </select>

        <label>الوجهة</label>
        <select name="to_city" required>
            <option value="">اختر</option>
            <option value="السعودية">السعودية</option>
            <option value="عُمان">عُمان</option>
        </select>

        <label>تاريخ السفر</label>
        <input type="date" name="travel_date" required>

        <label>وقت المغادرة</label>
        <input type="time" name="departure_time" required>

        <label>وقت الوصول</label>
        <input type="time" name="arrival_time" required>

        <label>السعر (ريال)</label>
        <input type="number" name="price" step="0.01" required>

        <button type="submit">إضافة الرحلة</button>
    </form>

    <p style="text-align:center; margin-top:20px;">
        <a href="index.php">🏠 الرئيسية</a>
    </p>
</div>

</body>
</html>