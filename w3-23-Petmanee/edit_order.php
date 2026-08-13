<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการจอง - สไตล์ชินจังพาสเทล</title>
    <!-- 🟢 เชื่อมต่อไฟล์ style.css -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <!-- 🟢 ปุ่มนำทางธีมชินจังพาสเทล -->
        <div class="nav-menu" style="justify-content: flex-start;">
            <a href="manage_order.php" class="btn btn-main">← ย้อนกลับ</a>
            <a href="index.php" class="btn btn-main">หน้าหลัก</a>
        </div>

        <h2 style="margin-bottom: 20px; color: #4A3E3D;">แก้ไขข้อมูลการจอง</h2>

        <?php
        include "action/connect.php";
        
        // เช็ก id ที่ส่งมาทาง URL
        if(isset($_GET["id"])) {
            $id = $_GET["id"];
            $sql = "SELECT * FROM orderss WHERE order_id = '$id'";
            $result = mysqli_query($con, $sql);
            $order = mysqli_fetch_assoc($result);
        }
        ?>

        <form action="action/update_order.php" method="post">
            <label>ชื่อผู้เข้าพัก</label>
            <input type="text" name="name" value="<?php echo isset($order['name']) ? $order['name'] : ''; ?>">

            <label>การจ่ายเงิน</label>
            <input type="text" name="payment" value="<?php echo isset($order['Payment']) ? $order['Payment'] : ''; ?>">

            <label>ประเภทการใช้งาน</label>
            <input type="text" name="usage_type" value="<?php echo isset($order['usage_type']) ? $order['usage_type'] : ''; ?>">

            <label>ภาพผู้เข้าพัก</label>
            <input type="text" name="image" value="<?php echo isset($order['image']) ? $order['image'] : ''; ?>">

            <?php
            $sql_room = "SELECT * FROM rooms";
            $result_room = mysqli_query($con, $sql_room);
            ?>

            <label>เลือกห้องพัก</label>
            <select name="room_id">
                <?php while($room = mysqli_fetch_assoc($result_room)){ ?>
                    <option value="<?php echo $room['room_id']; ?>" 
                        <?php echo (isset($order['room_id']) && $order['room_id'] == $room['room_id']) ? 'selected' : ''; ?>>
                        <?php echo $room['room_id']." - ".$room['price']." บาท"; ?>
                    </option>
                <?php } ?>
            </select>

            <input type="hidden" name="order_id" value="<?php echo isset($order['order_id']) ? $order['order_id'] : ''; ?>">
            
            <button type="submit">บันทึกแก้ไข</button>
        </form>
    </div>

</body>
</html>