<?php
$books = [
    ["Lập trình PHP & MySQL", "Nguyễn Văn A", 120000],
    ["Docker Thực Chiến", "Trần Minh B", 185000],
    ["Git & GitHub Cơ Bản", "Lê Hoàng C", 95000],
    ["Phát Triển Phần Mềm Nguồn Mở", "Phạm Quốc D", 110000],
    ["Python Flask Cho Người Mới", "Võ Thanh E", 145000]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>PHP-Bookstore CI/CD</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            text-align: center;
            margin-top: 50px;
        }

        h1 {
            color: #2563eb;
        }

        table {
            width: 70%;
            margin: auto;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 15px;
        }

        th {
            background-color: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f1f5f9;
        }

        .price {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>PHP-Bookstore</h1>
    <h2>Danh sách sách</h2>
    <p>Version 3.0</p>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Giá bán</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($books as $index => $book): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($book[0]) ?></td>
                    <td><?= htmlspecialchars($book[1]) ?></td>
                    <td class="price">
                        <?= number_format($book[2], 0, ',', '.') ?> đ
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>