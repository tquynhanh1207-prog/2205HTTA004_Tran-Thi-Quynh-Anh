<?php
// hàm do người dùng định nghĩa: vẽ bảng
function DrawTable($row, $col)
{
    echo "<table border='1' style='color:yellow'>";
    for ($r = 1; $r <= $row; $r++) {
        echo "<tr>";
        for ($c = 1; $c <= $col; $c++) {
            echo "<td> any text here </td>";
        }
        echo "</tr>"; 
    }
    echo "</table>";
}
echo "<br>";

// Gọi hàm vẽ bảng 3x4
DrawTable(3, 4);

// foreach: lặp trong mảng
$cars = array("toyota", "nissan", "honda");

foreach ($cars as $car) {
    echo "Xe: $car <br>";
}

// hàm do người định nghĩa
function FunctionName() {
    return "Hello world <br>";
}
// gọi hàm
echo FunctionName();  

// phép so sánh
$x = 5;
$y = "5";
if ($x === $y)
    echo "x bằng y<br>";
else
    echo "x khác y<br>";

// toán tử
$x = 10;
$y = 2;
echo "x + y = " . ($x + $y) . "<br>";
echo "x - y = " . ($x - $y) . "<br>";
echo "x * y = " . ($x * $y) . "<br>";
echo "x / y = " . ($x / $y) . "<br>";
echo "x % y = " . ($x % $y) . "<br>";

// hằng số
// cách 1
const CARS = "Toyota";
echo CARS . "<br>";

// cách 2
define("OTO", ["NISSAN", "TOYOTA", "MITSUBISHI"]);
echo OTO[2] . "<br>";

// hàm toán học
echo pi() . "<br>";
echo "min: " . min(1, 2, 3, 4, -1) . "<br>";

// ép kiểu
$a = 5;
$b = 5.5;
$c = "5.5";
$d = true;
$e = NULL;

var_dump((string)$a);
echo "<br>";

// kiểu string
$name = "Tran Thi Quynh Anh %\$Anh";

// Độ dài chuỗi
echo strlen($name) . "<br>";

// Độ dài chuỗi sau khi trim
echo strlen(trim($name)) . "<br>";

// In ra chữ thường
echo strtolower($name) . "<br>";

// hàm tự định nghĩa
function test() {
    $name = "Tran thi Quynh Anh";
    echo "<h1 style='color:pink'>Xin chào bạn $name</h1>";
}
// gọi hàm
test();
?>