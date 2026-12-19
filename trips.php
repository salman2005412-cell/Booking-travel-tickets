
<?php
// استدعاء ملف الاتصال بقاعدة البيانات
include 'db.php';

// استقبال بيانات البحث
$from        = $_POST["from"]        ?? '';
$to          = $_POST["to"]          ?? '';
$travel_date = $_POST["travel_date"] ?? '';

// تجهيز استعلام البحث (باستخدام Prepared Statement للحماية)
$sql = "SELECT * FROM trips 
        WHERE from_city = ? 
          AND to_city = ? 
          AND travel_date = ? 
        ORDER BY departure_time ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $from, $to, $travel_date);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرحلات المتاحة</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; margin: 0; }
        header { background-color: #17365d; color: white; padding: 20px; text-align: center; }
        .container { width: 90%; max-width: 900px; margin: 30px auto; background: white; padding: 25px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #17365d; color: white; padding: 12px; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-book { background: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
        .btn-book:hover { background: #1e7e34; }
        .back { display: inline-block; margin-top: 20px; color: #17365d; text-decoration: none; font-weight: bold; }
        .no-result { text-align: center; padding: 30px; color: #888; }
    </style>
</head>

<body>
<?php include 'navbar.php'; ?>
<header>
    <h1>🚌 الرحلات المتاحة</h1>
</header>

<div class="container">

    <h2>بيانات البحث</h2>
    <table>
        <tr><td><strong>مدينة الانطلاق</strong></td><td><?php echo htmlspecialchars($from); ?></td></tr>
        <tr><td><strong>الوجهة</strong></td><td><?php echo htmlspecialchars($to); ?></td></tr>
        <tr><td><strong>تاريخ السفر</strong></td><td><?php echo htmlspecialchars($travel_date); ?></td></tr>
    </table>

    <hr>

    <h2>الرحلات المتاحة</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>شركة النقل</th>
                <th>المغادرة</th>
                <th>الوصول</th>
                <th>السعر</th>
                <th>الحجز</th>
            </tr>

            <?php while ($trip = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($trip['company_name']); ?></td>
                    <td><?php echo htmlspecialchars($trip['departure_time']); ?></td>
                    <td><?php echo htmlspecialchars($trip['arrival_time']); ?></td>
                    <td><?php echo number_format($trip['price']); ?> ريال</td>
                    <td>
                        <a class="btn-book" 
                           href="book.php?trip_id=<?php echo $trip['trip_id']; ?>">
                           احجز الآن
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>
    <?php else: ?>
        <div class="no-result">
            <h3>😔 لا توجد رحلات متاحة</h3>
            <p>جرّب تغيير المدينة أو التاريخ</p>
        </div>
    <?php endif; ?>

    <br>
    <a class="back" href="index.php">⬅ العودة للبحث</a>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>