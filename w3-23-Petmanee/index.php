<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการผู้เข้าพัก - สไตล์ชินจังพาสเทล</title>
    <!-- 🟢 เชื่อมต่อไฟล์ style.css ส่วนกลาง -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<?php
    include "action/connect.php";
    $sql = "SELECT * FROM orderss";
    $result = mysqli_query($con, $sql);
?>

<div class="table-container">

    <!-- 🟢 แถบเมนูนำทางสไตล์ชินจังพาสเทล -->
    <div class="nav-menu">
        <a href="manage_order.php" class="btn btn-manage">จัดการรายการ</a>
        <a href="add_order.php" class="btn btn-add">เพิ่มรายการ</a>
        <a href="edit_order.php" class="btn btn-edit">แก้ไขรายการ</a>
        <a href="room.php" class="btn btn-room">ห้องพัก</a>
    </div>

    <!-- 🟢 ตารางรายการผู้เข้าพัก -->
    <table>
        <thead>
            <tr>
                <th>รหัสรายการ</th>
                <th>ชื่อผู้เข้าพัก</th>
                <th>ชำระเงิน</th>
                <th>ประเภท</th>
                <th>ห้อง</th>
                <th>ภาพ</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($result as $order){ ?>
            <tr>
                <td><?php echo $order["order_id"]; ?></td>
                <td><?php echo $order["name"]; ?></td>
                <td><?php echo $order["Payment"]; ?></td>
                <td><?php echo $order["usage_type"]; ?></td>
                <td><?php echo $order["room_id"]; ?></td>
                <td>
                    <img src="<?php echo $order["image"]; ?>" width="70" height="70">
                </td>
                <td>
                    <a href="edit_order.php?id=<?php echo $order["order_id"]; ?>" class="btn btn-edit btn-sm">แก้ไข</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <!-- เพิ่มกล่องข้อความด้านล่างตาราง -->
    <div style="margin-top: 20px; padding: 15px; background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
        <p style="margin: 0; font-size: 16px; color: #333;"> ยินดีต้อนรับสู่ระบบจัดการห้องพัก</p>
    </div>

</div>

</body>
</html>