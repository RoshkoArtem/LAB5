<?php
require_once 'db.php'; 

$search = '';
$where  = '';

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($cn, $_GET['search']);

    $where = "WHERE dt.type_name LIKE '%$search%' 
              OR b.brand_name LIKE '%$search%'
              OR m.name LIKE '%$search%'";
}

$sql = "
    SELECT 
        d.drink_id,
        dt.type_name          AS type_name,
        b.brand_name          AS brand_name,
        m.name                AS manufacturer_name,
        d.volume_ml,
        d.alcohol_percent,
        d.price_uah
    FROM drinks d
    JOIN drink_types   dt ON d.type_id = dt.type_id
    JOIN brands        b  ON d.brand_id = b.brand_id
    JOIN manufacturers m  ON b.manufacturer_id = m.manufacturer_id
    $where
    ORDER BY d.price_uah ASC
";

$result = mysqli_query($cn, $sql);
if (!$result) {
    die("Помилка виконання запиту: " . mysqli_error($cn));
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лаба MySQLi – Продаж слабоалкогольних напоїв</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111827;
            color: #e5e7eb;
            margin: 0;
            padding: 0;
        }

        header {
            background: #1f2937;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #374151;
        }

        header .title-block h1 {
            margin: 0;
            font-size: 22px;
        }

        header .title-block p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #9ca3af;
        }

        main {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px 32px;
        }

        .search-box {
            margin-bottom: 16px;
            padding: 12px 16px;
            background: #1f2937;
            border-radius: 8px;
            border: 1px solid #374151;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .search-box label {
            font-size: 14px;
            color: #d1d5db;
        }

        .search-box input[type="text"] {
            flex: 1;
            padding: 8px 10px;
            border-radius: 4px;
            border: 1px solid #4b5563;
            background: #111827;
            color: #e5e7eb;
        }

        .search-box button {
            padding: 8px 14px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            background: #2563eb;
            color: white;
            font-weight: 600;
        }

        .search-box button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            background: #1f2937;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #374151;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #111827;
        }

        tbody tr:nth-child(even) {
            background: #111827;
        }

        tbody tr:hover {
            background: #374151;
        }

        .price {
            text-align: right;
            white-space: nowrap;
        }

        .volume, .alcohol {
            text-align: center;
            white-space: nowrap;
        }

        footer {
            text-align: center;
            padding: 16px;
            border-top: 1px solid #374151;
            background: #0b1120;
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>

<header>
    <div class="title-block">
        <h1>Продаж слабоалкогольних напоїв</h1>
        <p>Лабораторна робота MySQL / PHP (MySQLi)</p>
    </div>
    <div>
        <div>Виконав: <strong>Рошко Артем Олександрович</strong></div>
        <div>Група: <strong>42 КН</strong></div>
    </div>
</header>

<main>
    <section class="search-box">
        <form method="get">
            <label for="search">Пошук (вид, марка або виробник):</label>
            <input
                type="text"
                id="search"
                name="search"
                value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Наприклад: сидр, Somersby, Оболонь..."
            >
            <button type="submit">Знайти</button>
        </form>
    </section>

    <section>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Вид</th>
                <th>Марка</th>
                <th>Виробник</th>
                <th class="volume">Об’єм (мл)</th>
                <th class="alcohol">Алкоголь (%)</th>
                <th class="price">Ціна (грн)</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr>
                    <td colspan="7">Записів не знайдено.</td>
                </tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo (int)$row['drink_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['type_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['brand_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['manufacturer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="volume"><?php echo (int)$row['volume_ml']; ?></td>
                        <td class="alcohol"><?php echo (float)$row['alcohol_percent']; ?></td>
                        <td class="price"><?php echo number_format((float)$row['price_uah'], 2, ',', ' '); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<footer>
    Лабораторна робота: робота з базою даних MySQL (3НФ) та вивід даних за допомогою PHP (MySQLi).
</footer>

</body>
</html>
