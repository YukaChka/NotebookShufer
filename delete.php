<?php
// delete.php
// Использует $pdo

$message = '';
$messageClass = '';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = $pdo->prepare('SELECT surname FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if ($row) {
        try {
            $del = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
            $del->execute([':id' => $id]);

            $message = 'Запись с фамилией ' . htmlspecialchars($row['surname']) . ' удалена';
            $messageClass = 'success';
        } catch (PDOException $e) {
            $message = 'Ошибка: запись не удалена';
            $messageClass = 'error';
        }
    } else {
        $message = 'Запись не найдена';
        $messageClass = 'error';
    }
}

$listStmt = $pdo->query('SELECT id, surname, name, lastname FROM contacts ORDER BY surname ASC, name ASC');
$list = $listStmt->fetchAll();
?>

<main>
    <?php if ($message): ?>
        <p class="<?= $messageClass ?>"><?= $message ?></p>
    <?php endif; ?>

    <?php if (!$list): ?>
        <p>Нет записей для удаления.</p>
    <?php else: ?>
        <?php foreach ($list as $item): ?>
            <?php
            $fio = trim($item['surname'] . ' ' . $item['name'] . ' ' . $item['lastname']);
            $href = 'index.php?mode=delete&id=' . (int)$item['id'];
            ?>
            <div>
                <a href="<?= $href ?>"><?= htmlspecialchars($fio) ?></a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
