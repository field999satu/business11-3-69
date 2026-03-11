<?php
require "connect.php";

if (isset($_GET["CustomerID"])) {
    $strCustomerID = $_GET["CustomerID"];
    echo "<b>ข้อมูลลูกค้า: " . $strCustomerID . "</b><br><br>";

    $sql = "SELECT * FROM customer where CustomerID = '" . $strCustomerID . "'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    // ดึงข้อมูลแบบ FETCH_ASSOC เพื่อไม่ให้มีตัวเลข Index ติดมาด้วย
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // เช็คว่ามีข้อมูลหรือไม่
    if (count($result) > 0) {
        // วนลูปแสดงข้อมูลทีละรายการ
        foreach ($result as $row) {
            echo "รหัสลูกค้า: " . $row['CustomerID'] . "<br>";
            echo "ชื่อ-นามสกุล: " . $row['Name'] . "<br>";
            echo "วันเกิด: " . $row['Birthdate'] . "<br>";
            echo "อีเมล: " . $row['Email'] . "<br>";
            echo "รหัสประเทศ: " . $row['CountryCode'] . "<br>";
            echo "ยอดหนี้: " . $row['OutstandingDebt'] . " บาท<br>";
            echo "<hr>"; // ขีดเส้นใต้แบ่งข้อมูล
        }
    } else {
        echo "ไม่พบข้อมูลลูกค้า";
    }
}
