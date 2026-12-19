
<?php
include 'db.php';

$booking_id = $_GET['booking_id'] ?? 0;

$sql = "SELECT b.*, p.full_name, p.phone, p.passport_number, 
               t.company_name, t.from_city, t.to_city, t.travel_date, t.departure_time, t.price
        FROM bookings b
        INNER JOIN passengers p ON b.passenger_id = p.passenger_id
        INNER JOIN trips t ON b.trip_id = t.trip_id
        WHERE b.booking_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) die("الحجز غير موجود");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تم الحجز</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin: 0; padding: 20px; }
        .card { max-width: 600px; margin: 20px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #28a745; text-align: center; }
        .row { padding: 10px; border-bottom: 1px dashed #ddd; }
        .row strong { color: #17365d; }
        .btn { display: block; text-align: center; margin-top: 20px; padding: 12px; background: #17365d; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="card">
    <h1>✅ تم الحجز بنجاح</h1>

    <div class="row"><strong>رقم الحجز:</strong> #<?php echo $row['booking_id']; ?></div>
    <div class="row"><strong>اسم المسافر:</strong> <?php echo htmlspecialchars($row['full_name']); ?></div>
    <div class="row"><strong>الجواز:</strong> <?php echo htmlspecialchars($row['passport_number']); ?></div>
    <div class="row"><strong>الشركة:</strong> <?php echo htmlspecialchars($row['company_name']); ?></div>
    <div class="row"><strong>الرحلة:</strong> <?php echo $row['from_city']; ?> → <?php echo $row['to_city']; ?></div>
    <div class="row"><strong>التاريخ:</strong> <?php echo $row['travel_date']; ?></div>
    <div class="row"><strong>المقعد:</strong> <?php echo $row['seat_number']; ?></div>
    <div class="row"><strong>السعر:</strong> <?php echo number_format($row['price']); ?> ريال</div>

    <a href="view_bookings.php" class="btn">📋 عرض كل الحجوزات</a>
</div>

</body>
</html>