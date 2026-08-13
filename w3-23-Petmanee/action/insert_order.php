<?php

$name = $_POST["name"];
$payment = $_POST["payment"]; // แก้ P ตัวใหญ่เป็น p ตัวเล็ก
$usage_type = $_POST["usage_type"];
$image = $_POST["image"];
$room_id = $_POST["room_id"];

include "connect.php";

$sql = "INSERT INTO orderss (name, payment, usage_type, room_id, image) 
        VALUES ('$name', '$payment', '$usage_type', '$room_id', '$image')";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo "Error: " . mysqli_error($con);
} else {
    header("location: ../manage_order.php"); // หรือ ../index.php ตามต้องการ
    exit();
}