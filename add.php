<?php
// add.php
// Использует $pdo

$message = '';
$messageClass = '';

$row = [
    'surname'  => '',
    'name'     => '',
    'lastname' => '',
    'gender'   => '',
    'date'     => '',
    'phone'    => '',
    'location' => '',
    'email'    => '',
    'comment'  => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['button'])) {
    // Берём данные из формы
    $row['surname']  = trim($_POST['surname']  ?? '');
    $row['name']     = trim($_POST['name']     ?? '');
    $row['lastname'] = trim($_POST['lastname'] ?? '');
    $row['gender']   = trim($_POST['gender']   ?? '');
    $row['date']     = $_POST['date'] ?? '';
    $row['phone']    = trim($_POST['phone']    ?? '');
    $row['location'] = trim($_POST['location'] ?? '');
    $row['email']    = trim($_POST['email']    ?? '');
    $row['comment']  = trim($_POST['comment']  ?? '');

    if ($row['surname'] === '' || $row['name'] === '') {
        $message = 'Фамилия и имя обязательны для заполнения.';
        $messageClass = 'error';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO contacts
                 (surname, name, lastname, gender, date, phone, location, email, comment)
                 VALUES (:surname, :name, :lastname, :gender, :date, :phone, :location, :email, :comment)'
            );
            $stmt->execute([
                ':surname'  => $row['surname'],
                ':name'     => $row['name'],
                ':lastname' => $row['lastname'],
                ':gender'   => $row['gender'],
                ':date'     => $row['date'] !== '' ? $row['date'] : null,
                ':phone'    => $row['phone'],
                ':location' => $row['location'],
                ':email'    => $row['email'],
                ':comment'  => $row['comment'],
            ]);
            $message = 'Запись добавлена';
            $messageClass = 'success';

            // очистить форму
            $row = [
                'surname'  => '',
                'name'     => '',
                'lastname' => '',
                'gender'   => '',
                'date'     => '',
                'phone'    => '',
                'location' => '',
                'email'    => '',
                'comment'  => '',
            ];
        } catch (PDOException $e) {
            $message = 'Ошибка: запись не добавлена';
            $messageClass = 'error';
        }
    }
}

$button = 'Добавить';
?>

<main>
    <?php if ($message): ?>
        <p class="<?= $messageClass ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php include __DIR__ . '/form.php'; ?>
</main>
