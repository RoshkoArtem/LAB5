# Лабораторна робота №5 – MySQL + PHP (MySQLi)  
**Тема:** Продаж слабоалкогольних напоїв (варіант №11)  

Автор: **Рошко Артем Олександрович**  
Група: **42 КН**

---

## 1. Опис роботи

У рамках лабораторної роботи реалізовано:

- розробку бази даних **`lab5_softalco`** у **3-й нормальній формі**;
- створення 4-х взаємопов’язаних таблиць:
  - `manufacturers` – виробники;
  - `drink_types` – види напоїв;
  - `brands` – марки напоїв;
  - `drinks` – конкретні товари;
- наповнення **кожної таблиці 10 записами**;
- веб-сторінку на **PHP (MySQLi)** для виводу даних:
  - таблиця всіх напоїв;
  - пошук по виду / марці / виробнику.

Головна сторінка проєкту:

![Сторінка index.php з таблицею напоїв](screenshots/Index_php_photo.png)

---

## 2. Необхідне ПЗ

Для відтворення роботи потрібні:

- **XAMPP** (Apache + PHP + MySQL + phpMyAdmin) – для Windows;
- будь-який сучасний браузер (Chrome / Firefox / Opera тощо).

### 2.1. Встановлення XAMPP

1. Завантажити XAMPP з офіційного сайту (версія для Windows).
2. Встановити зі стандартними налаштуваннями (залишити компоненти Apache, MySQL, PHP, phpMyAdmin).
3. Після встановлення запустити **XAMPP Control Panel**.
4. Натиснути **Start** біля:
   - **Apache**
   - **MySQL**

---

## 3. Структура проєкту

Папка проєкту (наприклад, `C:\\xampp\\htdocs\\lab5`) має такий вигляд:

```text
lab5/
 ├─ db.php
 ├─ index.php
 └─ screenshots/
     ├─ Php_Admin.png
     ├─ DrinkTypes.png
     ├─ Manufactrures.png
     ├─ Brands.png
     ├─ Drinks.png
     └─ Index_php_photo.png
```

Скріншоти використовуються для ілюстрації БД та веб-інтерфейсу.

---

## 4. Створення бази даних у phpMyAdmin

### 4.1. Запуск phpMyAdmin

1. Запустити **Apache** та **MySQL** у XAMPP.
2. Відкрити в браузері:

```text
http://localhost/phpmyadmin
```

3. На головній сторінці phpMyAdmin можна побачити список БД і вибрану БД `lab5_softalco` з таблицями:

![Головна сторінка phpMyAdmin з БД lab5_softalco](screenshots/Php_Admin.png)

### 4.2. Створення БД

1. Натиснути **«Нова» / New»** зліва.
2. Ввести назву бази даних:

```text
lab5_softalco
```

3. Вибрати кодування **utf8mb4_general_ci**.
4. Натиснути **«Створити» / Create**.

---

## 5. SQL-скрипт для створення таблиць та заповнення даними

> ⚠️ Найпростіший варіант – виконати один готовий SQL-скрипт.  
> Він створить таблиці, зв’язки (FOREIGN KEY) і заповнить по 10 записів.

1. У phpMyAdmin зліва вибрати БД **`lab5_softalco`**.
2. Вгорі перейти на вкладку **SQL**.
3. Вставити **повністю** наведений нижче код.
4. Натиснути **«Виконати»**.

```sql
-- Працюємо в потрібній БД
CREATE DATABASE IF NOT EXISTS lab5_softalco
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE lab5_softalco;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS drinks;
DROP TABLE IF EXISTS brands;
DROP TABLE IF EXISTS drink_types;
DROP TABLE IF EXISTS manufacturers;
SET FOREIGN_KEY_CHECKS = 1;

-- ВИРОБНИКИ
CREATE TABLE manufacturers (
  manufacturer_id INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  country     VARCHAR(50)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO manufacturers (name, country) VALUES
('Carlsberg Ukraine',          'Україна'),
('AB InBev Efes Україна',      'Україна'),
('Оболонь',                    'Україна'),
('Heineken N.V.',              'Нідерланди'),
('Molson Coors',               'США'),
('Royal Unibrew',              'Данія'),
('Somersby Brewery',           'Данія'),
('Перша приватна броварня',    'Україна'),
('Asahi Breweries',            'Японія'),
('Efes Breweries',             'Туреччина');

-- ВИДИ НАПОЇВ
CREATE TABLE drink_types (
  type_id   INT AUTO_INCREMENT PRIMARY KEY,
  type_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO drink_types (type_name) VALUES
('Пиво світле'),
('Пиво темне'),
('Сидр яблучний'),
('Сидр грушевий'),
('Слабоалкогольний коктейль лимонний'),
('Слабоалкогольний коктейль енергетичний'),
('Hard Seltzer з лаймом'),
('Hard Seltzer з малиною'),
('Радлер лимонний'),
('Радлер грейпфрутовий');

-- МАРКИ НАПОЇВ
CREATE TABLE brands (
  brand_id        INT AUTO_INCREMENT PRIMARY KEY,
  brand_name      VARCHAR(100) NOT NULL,
  manufacturer_id INT NOT NULL,
  CONSTRAINT fk_brands_manufacturer
    FOREIGN KEY (manufacturer_id)
    REFERENCES manufacturers(manufacturer_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO brands (brand_name, manufacturer_id) VALUES
('Garage Hard Lemon',       2),
('Somersby Apple',          7),
('Somersby Pear',           7),
('Carlsberg',               1),
('Lvivske Radler',          8),
('Obolon Cider',            3),
('Stella Artois Light',     2),
('Heineken Light',          4),
('Corona Hard Seltzer',     9),
('Zibert Light',            3);

-- КОНКРЕТНІ ТОВАРИ
CREATE TABLE drinks (
  drink_id         INT AUTO_INCREMENT PRIMARY KEY,
  type_id          INT NOT NULL,
  brand_id         INT NOT NULL,
  volume_ml        INT NOT NULL,
  alcohol_percent  DECIMAL(3,1) NOT NULL,
  price_uah        DECIMAL(6,2) NOT NULL,
  CONSTRAINT fk_drinks_type
    FOREIGN KEY (type_id)
    REFERENCES drink_types(type_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_drinks_brand
    FOREIGN KEY (brand_id)
    REFERENCES brands(brand_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO drinks (type_id, brand_id, volume_ml, alcohol_percent, price_uah) VALUES
(5, 1, 500, 4.6, 45.00),
(3, 2, 500, 4.5, 42.50),
(4, 3, 500, 4.5, 42.50),
(1, 4, 500, 4.8, 35.00),
(9, 5, 500, 2.5, 30.00),
(3, 6, 1000, 4.0, 52.00),
(1, 7, 500, 4.6, 38.00),
(1, 8, 500, 4.5, 37.00),
(7, 9, 330, 5.0, 55.00),
(1,10, 500, 4.2, 28.00);
```

### 5.1. Перегляд вмісту таблиць

Нижче – скріншоти з вкладки **«Огляд / Browse»** для кожної таблиці.  
Добре видно, що в кожній таблиці є **10 записів**, як вимагається у лабораторній.

- Таблиця **drink_types** – перелік видів напоїв:

  ![Таблиця drink_types – 10 видів напоїв](screenshots/DrinkTypes.png)

- Таблиця **manufacturers** – 10 виробників:

  ![Таблиця manufacturers – 10 виробників](screenshots/Manufactrures.png)

- Таблиця **brands** – 10 марок напоїв з посиланням на виробника:

  ![Таблиця brands – 10 марок напоїв](screenshots/Brands.png)

- Таблиця **drinks** – 10 конкретних товарів з FK на тип та марку:

  ![Таблиця drinks – 10 товарів](screenshots/Drinks.png)

---

## 6. Файли PHP

### 6.1. `db.php` – підключення до MySQL

Файл `db.php` містить налаштування підключення до БД (логін/пароль XAMPP):

```php
<?php
// db.php — підключення до бази даних MySQL

$host = "localhost";
$user = "root";          // стандартний логін XAMPP
$pass = "";              // у XAMPP пароль порожній
$db   = "lab5_softalco"; // назва БД

// Створюємо підключення
$cn = mysqli_connect($host, $user, $pass, $db);

// Перевірка на помилку
if (!$cn) {
    die("Помилка підключення до MySQL: " . mysqli_connect_error());
}

// Кодування
mysqli_set_charset($cn, "utf8mb4");
```

### 6.2. `index.php` – вивід таблиці напоїв + пошук

Файл `index.php`:

- підключає `db.php`;
- виконує JOIN-запит по всіх таблицях;
- будує HTML-таблицю з результатами;
- реалізує простий пошук за видом, маркою або виробником.

Готова сторінка виглядає так:

![Головна сторінка index.php з пошуком і таблицею](screenshots/Index_php_photo.png)

---

## 7. Запуск проєкту

1. Переконатися, що в XAMPP запущені **Apache** і **MySQL**.
2. Скопіювати папку `lab5` до каталогу `htdocs` XAMPP, наприклад:

```text
C:\\xampp\\htdocs\\lab5
```

3. Відкрити браузер і перейти за адресою:

```text
http://localhost/lab5/index.php
```

4. На екрані має з’явитися таблиця з 10 напоями та формою пошуку.

---

## 8. Перевірка запитом (JOIN)

Щоб у phpMyAdmin перевірити, що всі зв’язки працюють коректно, можна виконати запит:

```sql
SELECT
    dt.type_name      AS 'Вид',
    b.brand_name      AS 'Марка',
    m.name            AS 'Виробник',
    d.price_uah       AS 'Ціна, грн'
FROM drinks d
JOIN drink_types   dt ON d.type_id = dt.type_id
JOIN brands        b  ON d.brand_id = b.brand_id
JOIN manufacturers m  ON b.manufacturer_id = m.manufacturer_id;
```

Результат відповідає полям варіанту: **вид, марка, виробник, ціна**.

---

## 9. Висновки

У ході лабораторної роботи:

- спроєктовано базу даних предметної області «Продаж слабоалкогольних напоїв»;
- виконано нормалізацію до **3НФ**:
  - види, марки й виробники винесені в окремі таблиці;
  - таблиця `drinks` містить лише ключі та фактичні характеристики товару;
- створено веб-інтерфейс на PHP (MySQLi) для перегляду й пошуку напоїв.

Роботу можна легко відтворити, виконавши описані кроки з встановлення XAMPP, створення БД через SQL-скрипт і розміщення файлів `db.php` та `index.php` у папці `htdocs`.
