
<?php
// نعرف الصفحة الحالية عشان نلوّن الزر النشط
$current = basename($_SERVER['PHP_SELF']);
?>
<style>
    .navbar {
        background-color: #0d2540;
        padding: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .navbar ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }
    .navbar li {
        margin: 0;
    }
    .navbar a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 15px 22px;
        font-size: 15px;
        font-weight: bold;
        transition: background 0.3s;
        border-bottom: 3px solid transparent;
    }
    .navbar a:hover {
        background-color: #17365d;
    }
    .navbar a.active {
        background-color: #17365d;
        border-bottom-color: #f0ad4e;
    }
</style>

<nav class="navbar">
    <ul>
        <li><a href="index.php"          class="<?php echo $current == 'index.php' ? 'active' : ''; ?>">🏠 الرئيسية</a></li>
        <li><a href="manage_trips.php"   class="<?php echo $current == 'manage_trips.php' ? 'active' : ''; ?>">⚙️ إدارة الرحلات</a></li>
        <li><a href="view_bookings.php"  class="<?php echo $current == 'view_bookings.php' ? 'active' : ''; ?>">📊 الحجوزات</a></li>
    </ul>
</nav>