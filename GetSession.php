<?php
// Để đặt giá trị cho session: $_SESSION['TEN_BIEN'] = 'VALUE';

session_start(); // Bắt đầu session
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test GET Session</title>
</head>
<body>
<?php
    if (isset($_SESSION['subject'])) {
        echo "Subject: " . $_SESSION['subject'] . "<br>";
    }

    if (isset($_SESSION['grade'])) {
        echo "Grade: " . $_SESSION['grade'] . "<br>";
    }
?>
</body>
</html>
