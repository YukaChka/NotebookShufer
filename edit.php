<?php
// edit.php
// Использует $pdo

// Список записей для ссылок
$listStmt = $pdo->query('SELECT id, surname, name, lastname FROM contacts ORDER BY surname ASC, name ASC');
$list = $listStmt->fetchAll();

if (!$list) {
    ?>
    <main>
        <p>Нет записей для редактирования.</p>
    </main>
    <?php
    return;
}

$message = '';
$messageClass = '';

$currentId = null;

// Если пришёл POST — сохраняем
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['button'])) {
    $currentId = (int)($_POST['id'] ?? 0);

    $rowPost = [
        'surname'  => trim($_POST['surname']  ?? ''),
        'name'     => trim($_POST['name']     ?? ''),
        'lastname' => trim($_POST['lastname'] ?? ''),
        'gender'   => trim($_POST['gender']   ?? ''),
        'date'     => $_POST['date'] ?? '',
        'phone'    => trim($_POST['phone']    ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'email'    => trim($_POST['email']    ?? ''),
        'comment'  => trim($_POST['comment']  ?? ''),
    ];

    if ($rowPost['surname'] === '' || $rowPost['name'] === '') {
        $message = 'Фамилия и имя обязательны для заполнения.';
        $messageClass = 'error';
        $row = $rowPost;
        $row['id'] = $currentId;
    } else {
        try {
            $stmt = $pdo->prepare(
                'UPDATE contacts SET
                    surname  = :surname,
                    name     = :name,
                    lastname = :lastname,
                    gender   = :gender,
                    date     = :date,
                    phone    = :phone,
                    location = :location,
                    email    = :email,
                    comment  = :comment
                 WHERE id = :id'
            );
            $stmt->execute([
                ':surname'  => $rowPost['surname'],
                ':name'     => $rowPost['name'],
                ':lastname' => $rowPost['lastname'],
                ':gender'   => $rowPost['gender'],
                ':date'     => $rowPost['date'] !== '' ? $rowPost['date'] : null,
                ':phone'    => $rowPost['phone'],
                ':location' => $rowPost['location'],
                ':email'    => $rowPost['email'],
                ':comment'  => $rowPost['comment'],
                ':id'       => $currentId,
            ]);

            $message = 'Запись обновлена';
            $messageClass = 'success';
        } catch (PDOException $e) {
            $message = 'Ошибка: запись не обновлена';
            $messageClass = 'error';
        }
    }
}

// Если GET без POST — берём id из параметра или первую запись
if ($currentId === null) {
    if (isset($_GET['id'])) {
        $currentId = (int)$_GET['id'];
    } else {
        $currentId = (int)$list[0]['id'];
    }
}

// Загружаем текущую запись (если нет — берём первую)
$stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = :id');
$stmt->execute([':id' => $currentId]);
$row = $stmt->fetch();

if (!$row) {
    $currentId = (int)$list[0]['id'];
    $stmt->execute([':id' => $currentId]);
    $row = $stmt->fetch();
}

$button = 'Сохранить';
?>

<main class="add">
    <div class="div-edit">
        <?php if ($message): ?>
            <p class="<?= $messageClass ?>"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <?php foreach ($list as $item): ?>
            <?php
            $class = ($item['id'] == $currentId) ? 'currentRow' : '';
            $href  = 'index.php?mode=edit&id=' . (int)$item['id'];
            $text  = trim($item['surname'] . ' ' . $item['name'] . ' ' . $item['lastname']);
            ?>
            <div class="<?= $class ?>">
                <a href="<?= $href ?>"><?= htmlspecialchars($text) ?></a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="column">
        <?php include __DIR__ . '/form.php'; ?>
    </div>
</main>
