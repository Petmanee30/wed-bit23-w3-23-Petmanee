<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลห้องพัก - สไตล์ชินจังพาสเทล</title>
    <!-- 🟢 เชื่อมต่อไฟล์ style.css -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
    include "action/connect.php";
    $sql = "SELECT * FROM rooms";
    $result = mysqli_query($con, $sql);
?>

<div class="table-container">

    <!-- 🟢 แถบเมนูด้านบนสไตล์ชินจังพาสเทล -->
    <div class="nav-menu" style="justify-content: flex-start;">
        <a href="index.php" class="btn btn-main">← หน้าหลัก</a>
        <a href="manage_order.php" class="btn btn-manage">จัดการรายการ</a>
    </div>

    <!-- 🟢 ตารางแสดงข้อมูลห้องพัก -->
    <table>
        <thead>
            <tr>
                <th>รหัสห้อง (room_id)</th>
                <th>อนุญาตให้สูบบุหรี่ (smoke)</th>
                <th>อ่างอาบน้ำ (bathtub)</th>
                <th>ราคา (price)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($result as $room){ ?>
            <tr>
                <td><strong><?php echo $room["room_id"]; ?></strong></td>
                <td><?php echo $room["smoke"]; ?></td>
                <td><?php echo $room["bathtub"]; ?></td>
                <td style="color: #2E7D32; font-weight: 600;">
                    <?php echo number_format($room["price"]); ?> บาท
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>