<?php
session_start();
include 'db.php';

// ================= إعدادات الدخول =================
$ADMIN_USER = "salman";
$ADMIN_PASS ="770052789";

// ================= تسجيل الخروج =================
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: manage_trips.php");
    exit;
}

// ================= معالجة تسجيل الدخول =================
$login_error = "";
if (isset($_POST['login'])) {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION['admin_logged'] = true;
        header("Location: manage_trips.php");
        exit;
    } else {
        $login_error = "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}

// ================= إذا لم يسجل الدخول → صفحة الدخول =================
if (!isset($_SESSION['admin_logged'])) {
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل دخول الإدارة</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { text-align: center; color: #17365d; margin-top: 0; }
        label { display: block; margin-top: 15px; margin-bottom: 5px; font-weight: bold; color: #17365d; }
        input { width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; font-size: 15px; }
        button { width: 100%; margin-top: 20px; padding: 13px; background: #17365d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #0d2540; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        .back { display: block; text-align: center; margin-top: 15px; color: #17365d; text-decoration: none; }
    </style>
</head>
<body>
<?php include 'navbar.php';?>
<div class="login-box">
    <h1>🔒 دخول الإدارة</h1>

    <?php if ($login_error): ?>
        <div class="error"><?php echo $login_error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>اسم المستخدم</label>
        <input type="text" name="username" required autofocus>

        <label>كلمة المرور</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">دخول</button>
    </form>

    <a href="index.php" class="back">🏠 العودة للرئيسية</a>
</div>

</body>
</html>
<?php
    exit;
}

// ================= من هنا: المستخدم مسجل دخول =================

$message = "";
$message_type = "";

// 1️⃣ إضافة رحلة
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $sql = "INSERT INTO trips (company_name, from_city, to_city, travel_date, departure_time, arrival_time, price) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssd",
        $_POST['company_name'], $_POST['from_city'], $_POST['to_city'],
        $_POST['travel_date'], $_POST['departure_time'], $_POST['arrival_time'], $_POST['price']
    );
    if ($stmt->execute()) {
        $message = "✅ تمت إضافة الرحلة بنجاح";
        $message_type = "success";
    } else {
        $message = "❌ خطأ: " . $conn->error;
        $message_type = "error";
    }
    $stmt->close();
}

// 2️⃣ تعديل رحلة
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $sql = "UPDATE trips SET company_name=?, from_city=?, to_city=?, travel_date=?, 
            departure_time=?, arrival_time=?, price=? WHERE trip_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssdi",
        $_POST['company_name'], $_POST['from_city'], $_POST['to_city'],
        $_POST['travel_date'], $_POST['departure_time'], $_POST['arrival_time'],
        $_POST['price'], $_POST['trip_id']
    );
    if ($stmt->execute()) {
        $message = "✅ تم تعديل الرحلة بنجاح";
        $message_type = "success";
    } else {
        $message = "❌ خطأ: " . $conn->error;
        $message_type = "error";
    }
    $stmt->close();
}

// 3️⃣ حذف رحلة
if (isset($_GET['delete'])) {
    $trip_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM trips WHERE trip_id = ?");
    $stmt->bind_param("i", $trip_id);
    if ($stmt->execute()) {
        $message = "🗑️ تم حذف الرحلة";
        $message_type = "success";
    }
    $stmt->close();
}

// جلب الرحلة المطلوب تعديلها
$edit_trip = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM trips WHERE trip_id = ?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $edit_trip = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// جلب كل الرحلات
$trips = $conn->query("SELECT * FROM trips ORDER BY travel_date DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الرحلات</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; }
        header { background: #17365d; color: white; padding: 20px; text-align: center; }
        .topbar { background: #0d2540; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .topbar a { color: #f0ad4e; text-decoration: none; font-weight: bold; }
        .container { max-width: 1000px; margin: 25px auto; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h2 { color: #17365d; margin-top: 0; border-bottom: 2px solid #17365d; padding-bottom: 8px; }
        label { display: block; margin-top: 12px; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .row { display: flex; gap: 15px; flex-wrap: wrap; }
        .row > div { flex: 1; min-width: 200px; }
        button { padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 15px; color: white; }
        .btn-add { background: #28a745; }
        .btn-edit { background: #007bff; }
        .btn-cancel { background: #6c757d; text-decoration: none; padding: 12px 25px; border-radius: 5px; color: white; display: inline-block; }
        .btns { margin-top: 20px; display: flex; gap: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #17365d; color: white; padding: 10px; }
        td { padding: 8px; border: 1px solid #ddd; text-align: center; }
        tr:nth-child(even) { background: #f9f9f9; }
        .action-btn { padding: 5px 12px; text-decoration: none; border-radius: 4px; color: white; font-size: 13px; margin: 0 2px; }
        .edit-link { background: #007bff; }
        .delete-link { background: #dc3545; }
        .msg { padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-weight: bold; }
        .msg.success { background: #d4edda; color: #155724; }
        .msg.error { background: #f8d7da; color: #721c24; }
        .edit-mode { border: 2px solid #007bff; }
        .back { display: inline-block; margin-top: 15px; color: #17365d; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<header>
    <h1>⚙️ إدارة الرحلات</h1>
</header>

<div class="topbar">
    <span>👋 مرحباً <strong> سلمان& محمد& صخر</strong></span>
    <a href="?logout=1">🚪 تسجيل الخروج</a>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="msg <?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- نموذج إضافة/تعديل -->
    <div class="card <?php echo $edit_trip ? 'edit-mode' : ''; ?>">
        <h2><?php echo $edit_trip ? '✏️ تعديل الرحلة #' . $edit_trip['trip_id'] : '➕ إضافة رحلة جديدة'; ?></h2>

        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $edit_trip ? 'edit' : 'add'; ?>">
            <?php if ($edit_trip): ?>
                <input type="hidden" name="trip_id" value="<?php echo $edit_trip['trip_id']; ?>">
            <?php endif; ?>

            <div class="row">
                <div>
                    <label>اسم الشركة</label>
                    <input type="text" name="company_name" required
                           value="<?php echo $edit_trip ? htmlspecialchars($edit_trip['company_name']) : ''; ?>">
                </div>
                <div>
                    <label>السعر (ريال)</label>
                    <input type="number" step="0.01" name="price" required
                           value="<?php echo $edit_trip ? $edit_trip['price'] : ''; ?>">
                </div>
            </div>

            <div class="row">
                <div>
                    <label>مدينة الانطلاق</label>
                    <select name="from_city" required>
                        <?php
                        $cities = ['صنعاء', 'تعز', 'إب', 'الحديدة'];
                        foreach ($cities as $city) {
                            $sel = ($edit_trip && $edit_trip['from_city'] == $city) ? 'selected' : '';
                            echo "<option value='$city' $sel>$city</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>الوجهة</label>
                    <select name="to_city" required>
                        <?php
                        foreach (['السعودية', 'عُمان'] as $d) {
                            $sel = ($edit_trip && $edit_trip['to_city'] == $d) ? 'selected' : '';
                            echo "<option value='$d' $sel>$d</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>تاريخ السفر</label>
                    <input type="date" name="travel_date" required
                           value="<?php echo $edit_trip ? $edit_trip['travel_date'] : ''; ?>">
                </div>
                <div>
                    <label>وقت المغادرة</label>
                    <input type="time" name="departure_time" required
                           value="<?php echo $edit_trip ? $edit_trip['departure_time'] : ''; ?>">
                </div>
                <div>
                    <label>وقت الوصول</label>
                    <input type="time" name="arrival_time" required
                           value="<?php echo $edit_trip ? $edit_trip['arrival_time'] : ''; ?>">
                </div>
            </div>

            <div class="btns">
                <button type="submit" class="<?php echo $edit_trip ? 'btn-edit' : 'btn-add'; ?>">
                    <?php echo $edit_trip ? '💾 حفظ التعديلات' : '➕ إضافة الرحلة'; ?>
                </button>
                <?php if ($edit_trip): ?>
                    <a href="manage_trips.php" class="btn-cancel">❌ إلغاء</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- جدول الرحلات -->
    <div class="card">
        <h2>📋 كل الرحلات (<?php echo $trips->num_rows; ?>)</h2>

        <?php if ($trips->num_rows > 0): ?>
            <table>
                <tr>
                    <th>#</th><th>الشركة</th><th>من</th><th>إلى</th>
                    <th>التاريخ</th><th>المغادرة</th><th>الوصول</th>
                    <th>السعر</th><th>إجراءات</th>
                </tr>
                <?php while ($t = $trips->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $t['trip_id']; ?></td>
                        <td><?php echo htmlspecialchars($t['company_name']); ?></td>
                        <td><?php echo htmlspecialchars($t['from_city']); ?></td>
                        <td><?php echo htmlspecialchars($t['to_city']); ?></td>
                        <td><?php echo $t['travel_date']; ?></td>
                        <td><?php echo $t['departure_time']; ?></td>
                        <td><?php echo $t['arrival_time']; ?></td>
                        <td><?php echo number_format($t['price']); ?></td>
                        <td>
                            <a href="manage_trips.php?edit=<?php echo $t['trip_id']; ?>" class="action-btn edit-link">✏️ تعديل</a>
                            <a href="manage_trips.php?delete=<?php echo $t['trip_id']; ?>" 
                               class="action-btn delete-link"
                               onclick="return confirm('هل أنت متأكد من الحذف؟ سيتم حذف كل الحجوزات المرتبطة');">🗑️ حذف</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center; color:#888;">لا توجد رحلات بعد</p>
        <?php endif; ?>

        <a href="index.php" class="back">🏠 الرئيسية</a>
    </div>

</div>

</body>
</html>