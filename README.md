# UTM (CakePHP 2)

Мини-приложение на CakePHP 2, которое обрабатывает и визуализирует UTM-данные в виде древовидной структуры.

Решение рассчитано на использование в legacy-проектах и не требует
изменения ядра фреймворка.

---

## Используемый стек

- PHP 5.6
- CakePHP 2.10
- MariaDB / MySQL
- Apache

---

## Структура расширения

```
google
....cpc
........summer
............banner
................video
........winter      
............delta   
................NULL

```

---

## Установка

### 1. Копирование файлов

Скопируйте файлы расширения в существующий CakePHP-проект:

- app/Controller/UtmController.php  
- app/Model/UtmModel.php  
- app/View/Utm/utm_list.ctp  

---

### 2. Настройка маршрута

В файле `app/Config/routes.php` добавьте маршрут:

```php
Router::connect(
    '/statistics/utm/list',
    array(
        'controller' => 'utm',
        'action'     => 'utm_list'
    )
);
```

---

### 3. Создание таблицы в базе данных

```sql
CREATE TABLE utm_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    source VARCHAR(255) NOT NULL,
    medium VARCHAR(255) NOT NULL,
    campaign VARCHAR(255) NOT NULL,
    content VARCHAR(255) DEFAULT NULL,
    term VARCHAR(255) DEFAULT NULL,

    INDEX idx_utm_tree (
        source(64),
        medium(64),
        campaign(64),
        content(64),
        term(64)
    )
);
```

---

### 4. Тестовые данные

```sql
INSERT INTO utm_data (source, medium, campaign, content, term) VALUES
('google', 'cpc', 'summer', 'banner', 'video'),
('google', 'cpc', 'winter', 'delta', NULL);
```

---


### 4.1 Тестовые данные (для проверки пагинации)

```sql
INSERT INTO utm_data (source, medium, campaign, content, term)
SELECT 
    CONCAT('test_source_', n),
    'test_medium',
    'test_campaign',
    NULL,
    NULL
FROM (
    SELECT 1  AS n UNION ALL SELECT 2  UNION ALL SELECT 3  UNION ALL SELECT 4  UNION ALL
    SELECT 5  UNION ALL SELECT 6  UNION ALL SELECT 7  UNION ALL SELECT 8  UNION ALL
    SELECT 9  UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL
    SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15 UNION ALL SELECT 16 UNION ALL
    SELECT 17 UNION ALL SELECT 18 UNION ALL SELECT 19 UNION ALL SELECT 20 UNION ALL
    SELECT 21 UNION ALL SELECT 22 UNION ALL SELECT 23
) t;
```

---

### 5. Очистка кеша CakePHP

```bash
rm -rf app/tmp/cache/models/*
rm -rf app/tmp/cache/persistent/*
```

---

## Использование

Откройте в браузере:

```
/statistics/utm/list
```

На одной странице отображается не более 20 источников (`source`).

---

## Проверено на

- PHP 5.6.40
- CakePHP 2.10.24
- MariaDB 10.11
- Ubuntu 24.04 (WSL)