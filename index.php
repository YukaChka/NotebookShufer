<?php
// index.php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/menu.php';

// режим
$mode = $_GET['mode'] ?? 'view';
if (!in_array($mode, ['view', 'add', 'edit', 'delete'], true)) {
    $mode = 'view';
}

// параметры для просмотра
$sort = $_GET['sort'] ?? 'added';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Записная книжка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php renderMenu($mode, $sort); ?>

<?php
switch ($mode) {
    case 'view':
        $GLOBALS['sort'] = $sort;
        $GLOBALS['page'] = $page;
        include __DIR__ . '/viewer.php';
        break;

    case 'add':
        include __DIR__ . '/add.php';
        break;

    case 'edit':
        include __DIR__ . '/edit.php';
        break;

    case 'delete':
        include __DIR__ . '/delete.php';
        break;
}
?>

<footer></footer>
</body>
</html>
