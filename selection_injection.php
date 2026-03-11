<?php
require "connect.php";

if (isset($_GET["CustomerID"])) {
    $strCustomerID = $_GET["CustomerID"];
    echo "<b>ข้อมูลลูกค้า: " . $strCustomerID . "</b><br><br>";

    $sql = "SELECT customer.*, country.CountryName 
            FROM customer 
            LEFT JOIN country ON customer.CountryCode = country.CountryCode 
            WHERE customer.CustomerID = '" . $strCustomerID . "'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($result) > 0) {
        foreach ($result as $row) {
            echo "รหัสลูกค้า: " . $row['CustomerID'] . "<br>";
            echo "ชื่อ-นามสกุล: " . $row['Name'] . "<br>";
            echo "วันเกิด: " . $row['Birthdate'] . "<br>";
            echo "อีเมล: " . $row['Email'] . "<br>";
            echo "ประเทศ: " . $row['CountryName'] . "<br>";
            echo "ยอดหนี้: " . $row['OutstandingDebt'];
        }
    } else {
        echo "ไม่พบข้อมูลลูกค้า";
    }
}
