<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khóa học PHP cơ bản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 30px;
            background-color: #fff;
            font-family: Arial, sans-serif;
        }
        h3 {
            text-align: center;
            color: #000;
            background-color: #f9cccc; /* Hồng nhạt đúng như hình */
            padding: 10px;
            border-radius: 4px;
        }
        thead {
            background-color: #f4b6b6 !important; /* Hồng đậm hơn tiêu đề */
            color: #000;
        }
        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .nav {
            width: 150px;
        }
        .container {
            display: flex;
        }
        .content {
            flex: 1;
            padding-left: 20px;
        }
        .table {
            border: 1px solid #ddd;
        }
        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }
        .nav-link.active {
            color: #0d6efd !important; /* xanh chuẩn bootstrap */
            font-weight: 600;
        }
        .nav-link.disabled {
            color: #6c757d !important;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Menu trái -->
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link active" href="#">Active</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item">
            <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
        </li>
    </ul>

    <!-- Nội dung chính -->
    <div class="content">
        <h3>Chào mừng bạn đến với khóa học lập trình PHP cơ bản</h3>

        <?php
        class Student {
            public $id;
            public $name;
            public $age;
            public $gender;

            public function __construct($id, $name, $age, $gender) {
                $this->id = $id;
                $this->name = $name;
                $this->age = $age;
                $this->gender = $gender;
            }
        }

        $students = [
            new Student(1, "Nguyễn Văn A", 20, "Nam"),
            new Student(2, "Trần Thị B", 20, "Nữ"),
            new Student(3, "Đào Văn C", 21, "Nam"),
            new Student(4, "Đào Văn D", 21, "Nam"),
            new Student(5, "Nguyễn Văn E", 20, "Nam"),
        ];
        ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?= $s->id ?></td>
                        <td><?= $s->name ?></td>
                        <td><?= $s->age ?></td>
                        <td><?= $s->gender ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
