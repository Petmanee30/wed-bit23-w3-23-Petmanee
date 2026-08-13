<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการรายการ – สไตล์ชินจังพาสเทล</title>
    <!-- 🟢 เชื่อมต่อไฟล์ style.css -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
    include "action/connect.php";
    $sql = "SELECT * FROM orderss";
    $result = mysqli_query($con, $sql);
?>

<div class="table-container">

    <!-- 🟢 แถบเมนูด้านบน -->
    <div class="nav-menu" style="justify-content: flex-start;">
        <a href="index.php" class="btn btn-main">← กลับหน้าหลัก (Index)</a>
        <a href="add_order.php" class="btn btn-add">+ เพิ่มรายการ</a>
    </div>

    <!-- 🟢 ตารางจัดการรายการ -->
    <table>
        <thead>
            <tr>
                <th>รหัสรายการ</th>
                <th>ชื่อผู้เข้าพัก</th>
                <th>ชำระเงิน</th>
                <th>ประเภท</th>
                <th>ห้อง</th>
                <th>ภาพ</th>
                <th>การจัดการ</th>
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
                    <a href="edit_order.php?id=<?php echo $order['order_id']; ?>" class="btn btn-edit btn-sm">แก้ไข</a>
                    <a href="action/delete_order.php?id=<?php echo $order['order_id']; ?>" class="btn btn-delete btn-sm" onclick="return confirm('ยืนยันการลบรายการนี้?');">ลบ</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>