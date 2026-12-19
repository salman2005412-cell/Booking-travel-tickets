
<?php
include 'db.php';

// استقبال رقم الرحلة
$trip_id = $_GET['trip_id'] ?? 0;

// جلب تفاصيل الرحلة
$sql = "SELECT * FROM trips WHERE trip_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ الرحلة غير موجودة");
}

$trip = $result->fetch_assoc();
$stmt->close();

// جلب المقاعد المحجوزة لهذي الرحلة
$seat_sql = "SELECT seat_number FROM bookings WHERE trip_id = ?";
$seat_stmt = $conn->prepare($seat_sql);
$seat_stmt->bind_param("i", $trip_id);
$seat_stmt->execute();
$seat_result = $seat_stmt->get_result();

$booked_seats = [];
while ($row = $seat_result->fetch_assoc()) {
    $booked_seats[] = $row['seat_number'];
}
$seat_stmt->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حجز رحلة</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; }
        header { background: #17365d; color: white; padding: 20px; text-align: center; }
        .container { max-width: 650px; margin: 25px auto; background: white; padding: 25px; border-radius: 10px; }
        .trip-info { background: #e7f3ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .trip-info p { margin: 6px 0; }
        label { display: block; margin-top: 12px; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; margin-top: 20px; padding: 13px; background: #28a745; color: white; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; }
        button:hover { background: #1e7e34; }
        .seats-info { background: #fff3cd; padding: 10px; border-radius: 5px; margin-top: 10px; font-size: 14px; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<header>
    <h1>📝 حجز رحلة</h1>
</header>

<div class="container">

    <div class="trip-info">
        <h3>🚌 تفاصيل الرحلة</h3>
        <p><strong>الشركة:</strong> <?php echo htmlspecialchars($trip['company_name']); ?></p>
        <p><strong>من:</strong> <?php echo htmlspecialchars($trip['from_city']); ?> 
           <strong>إلى:</strong> <?php echo htmlspecialchars($trip['to_city']); ?></p>
        <p><strong>التاريخ:</strong> <?php echo htmlspecialchars($trip['travel_date']); ?></p>
        <p><strong>المغادرة:</strong> <?php echo htmlspecialchars($trip['departure_time']); ?> 
           <strong>الوصول:</strong> <?php echo htmlspecialchars($trip['arrival_time']); ?></p>
        <p><strong>السعر:</strong> <?php echo number_format($trip['price']); ?> ريال</p>
    </div>

    <form action="save_booking.php" method="POST">
        <input type="hidden" name="trip_id" value="<?php echo $trip['trip_id']; ?>">

        <label>الاسم الكامل</label>
        <input type="text" name="full_name" required>

        <label>رقم الجوال</label>
        <input type="text" name="phone" required>

        <label>رقم الجواز</label>
        <input type="text" name="passport_number" required>

        <label>الجنسية</label>
        <input type="text" name="nationality" value="يمني" required>

        <label>رقم المقعد (1 - 40)</label>
        <input type="number" name="seat_number" min="1" max="40" required>

        <div class="seats-info">
            <strong>المقاعد المحجوزة:</strong>
            <?php echo empty($booked_seats) ? 'لا يوجد' : implode(', ', $booked_seats); ?>
        </div>

        <button type="submit">تأكيد الحجز</button>
    </form>

</div>

</body>
</html>