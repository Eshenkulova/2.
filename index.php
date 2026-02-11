<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Салон красоты Anileda</title>
    <style>
        * {
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        body {
            background: linear-gradient(145deg, #f6e6e6, #ffe0f0);
            padding: 30px;
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 40px 40px 20px 20px;
            box-shadow: 0 20px 50px rgba(156, 39, 176, 0.2);
            border-top: 10px solid #d46b6b;
        }
        h1 {
            text-align: center;
            color: #b34180;
            font-size: 40px;
            margin: 0;
            text-shadow: 2px 2px 0 #ffe6f0;
        }
        .sub {
            text-align: center;
            color: #9c4d6e;
            font-size: 18px;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        th {
            background: #b34180;
            color: white;
            padding: 15px;
            font-weight: 600;
        }
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #ffe6f0;
        }
        tr:hover {
            background: #fff0f5;
        }
        .status {
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .status-new { background: #fff1c1; color: #7a4f0e; border-left: 4px solid #ffb300; }
        .status-regular { background: #d9f0e1; color: #1e5f4b; border-left: 4px solid #2e7d5e; }
        .status-vip { background: #ffdbdb; color: #a13333; border-left: 4px solid #d32f2f; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { opacity: 0.9; } 50% { opacity: 1; } 100% { opacity: 0.9; } }
        .price {
            font-weight: 700;
            color: #2e7d5e;
        }
        .price:after { 
            content: " сом";         }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #9c4d6e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>💖 Anileda Beauty</h1>
        <div class="sub">✨ твоя красота — наша забота</div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Фамилия</th>
                    <th>Телефон</th>
                    <th>Услуга</th>
                    <th>Мастер</th>
                    <th>Дата</th>
                    <th>Цена</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($link, "SELECT * FROM clients ORDER BY visit_date DESC");
                
                if (!$result) {
                    echo '<tr><td colspan="9" style="text-align:center; padding:30px; color:red;">';
                    echo '❌ Ошибка запроса: ' . mysqli_error($link);
                    echo '</td></tr>';
                } else {
                    while($row = mysqli_fetch_assoc($result)) {
                        $cls = '';
                        $txt = '';
                        if($row['status'] == 'new') { $cls = 'status-new'; $txt = '🆕 Новый'; }
                        elseif($row['status'] == 'regular') { $cls = 'status-regular'; $txt = '⭐ Постоянный'; }
                        else { $cls = 'status-vip'; $txt = '💎 VIP'; }
                ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['first_name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['last_name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['service_type']) ?></td>
                            <td><?= htmlspecialchars($row['master_name'] ?? '-') ?></td>
                            <td><?= date('d.m.Y', strtotime($row['visit_date'])) ?></td>
                            <td class="price"><?= number_format($row['price'], 0, '', ' ') ?></td>
                            <td><span class="status <?= $cls ?>"><?= $txt ?></span></td>
                        </tr>
                <?php 
                    }
                }
                ?>
            </tbody>
        </table>
        <div class="footer">
            💅 Салон красоты "Anileda" | Элегантность в каждой детали
        </div>
    </div>
</body>
</html>