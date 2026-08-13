<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลการจอง - สไตล์ชินจังพาสเทล</title>
    <!-- 🟢 เชื่อมต่อไฟล์ style.css -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <!-- 🟢 แถบปุ่มเมนูธีมชินจังพาสเทล -->
        <div class="nav-menu" style="justify-content: flex-start;">
            <a href="manage_order.php" class="btn btn-main">← ย้อนกลับ</a>
            <a href="index.php" class="btn btn-main">หน้าหลัก</a>
        </div>

        <h2 style="margin-bottom: 20px; color: #4A3E3D;">เพิ่มข้อมูลการจอง</h2>

        <form action="action/insert_order.php" method="post">
            <label>ชื่อผู้เข้าพัก</label>
            <input type="text" name="name" required>

            <label>การจ่ายเงิน</label>
            <input type="text" name="payment" required>

            <label>ประเภทการใช้งาน</label>
            <input type="text" name="usage_type" required>

            <label>ภาพผู้เข้าพัก (URL รูปภาพ)</label>
            <input type="text" name="image" required>

            <?php
            include "action/connect.php";
            $sql = "SELECT * FROM rooms";
            $result = mysqli_query($con, $sql);
            ?>

            <label>เลือกห้องพัก</label>
            <select name="room_id">
                <?php while($room = mysqli_fetch_assoc($result)){ ?>
                    <option value="<?php echo $room['room_id']; ?>">
                        <?php echo $room['room_id']." - ".$room['price']." บาท"; ?>
                    </option>
                <?php } ?>
            </select>

            <!-- 🟢 ปุ่มบันทึกสไตล์ชินจังพาสเทล -->
            <button type="submit" class="btn btn-add" style="margin-top: 15px; width: 100%;">บันทึกข้อมูล</button>
        </form>
    </div>

</body>
</html>