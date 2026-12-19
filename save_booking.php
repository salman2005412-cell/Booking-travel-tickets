
<?php
include 'db.php';

// استقبال البيانات
$trip_id         = $_POST['trip_id'];
$full_name       = $_POST['full_name'];
$phone           = $_POST['phone'];
$passport_number = $_POST['passport_number'];
$nationality     = $_POST['nationality'];
$seat_number     = $_POST['seat_number'];

// 🔒 الخطوة 1: إدخال المسافر
$sql1 = "INSERT INTO passengers (full_name, phone, passport_number, nationality) 
         VALUES (?, ?, ?, ?)";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("ssss", $full_name, $phone, $passport_number, $nationality);
$stmt1->execute();

$passenger_id = $conn->insert_id;  // ← نجيب رقم المسافر الجديد
$stmt1->close();

// 🔒 الخطوة 2: إدخال الحجز
$sql2 = "INSERT INTO bookings (passenger_id, trip_id, seat_number) 
         VALUES (?, ?, ?)";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("iii", $passenger_id, $trip_id, $seat_number);

if ($stmt2->execute()) {
    // نجاح
    header("Location: booking_success.php?booking_id=" . $conn->insert_id);
    exit;
} else {
    // فشل (مثلاً المقعد محجوز)
    if ($conn->errno == 1062) {
        echo "❌ عذراً، هذا المقعد محجوز بالفعل. <a href='javascript:history.back()'>رجوع</a>";
    } else {
        echo "❌ خطأ: " . $conn->error;
    }
}

$stmt2->close();
$conn->close();
?>