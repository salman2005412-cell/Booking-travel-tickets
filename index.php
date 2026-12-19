<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز تذاكر الرحلات البرية</title>

    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; margin: 0; }
        header { background-color: #17365d; color: white; padding: 25px; text-align: center; }
        .container { width: 90%; max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; }
        h2 { text-align: center; color: #17365d; }
        label { display: block; margin-top: 15px; margin-bottom: 5px; }
        select, input { width: 100%; padding: 12px; box-sizing: border-box; }
        button { width: 100%; margin-top: 25px; padding: 14px; background-color: #17365d; color: white; border: none; cursor: pointer; font-size: 17px; }
        button:hover { background-color: #0d2540; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<header>
    <h1>نظام حجز تذاكر الرحلات البرية</h1>
    <p>رحلات من اليمن إلى خارج اليمن</p>
</header>

<div class="container">
    <h2>ابحث عن رحلة</h2>

    <form action="trips.php" method="POST">
        <label>مدينة الانطلاق</label>
        <select name="from" required>
            <option value="">اختر مدينة الانطلاق</option>
            <option value="صنعاء">صنعاء</option>
            <option value="تعز">تعز</option>
            <option value="إب">إب</option>
            <option value="الحديدة">الحديدة</option>
        </select>

        <label>الوجهة</label>
        <select name="to" required>
            <option value="">اختر الوجهة</option>
            <option value="السعودية">السعودية</option>
            <option value="عُمان">عُمان</option>
        </select>

        <label>تاريخ السفر</label>
        <input type="date" name="travel_date" required>

        <button type="submit">البحث عن الرحلات</button>
    </form>
</div>

</body>
</html>