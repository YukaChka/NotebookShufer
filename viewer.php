<?php
// viewer.php
// Использует $pdo, $sort, $page

if (!isset($pdo)) {
    die('Нет подключения к БД');
}

$perPage = 10;
$page    = max(1, (int)$page);

switch ($sort) {
    case 'surname':
        $orderBy = 'surname ASC, name ASC';
        break;
    case 'date':
        $orderBy = 'date ASC, surname ASC';
        break;
    case 'added':
    default:
        $sort    = 'added';
        $orderBy = 'created_at ASC, id ASC';
        break;
}

$total = (int)$pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM contacts ORDER BY $orderBy LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>

<main>
    <?php if ($total === 0): ?>
        <p>Записная книжка пуста.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Отчество</th>
                <th>Пол</th>
                <th>Дата рождения</th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Email</th>
                <th>Комментарий</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['surname']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['lastname']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php
                    $href  = 'index.php?mode=view&sort=' . urlencode($sort) . '&page=' . $i;
                    $style = ($i === $page) ? 'style="font-weight:bold;"' : '';
                    ?>
                    <a href="<?= $href ?>" <?= $style ?>><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>
