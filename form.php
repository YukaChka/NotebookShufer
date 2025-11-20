<?php
// form.php
// Ожидает $row (массив полей) и $button (текст на кнопке)

// Дефолтные значения, если $row не задан
if (!isset($row) || !is_array($row)) {
    $row = [];
}
$defaults = [
    'id'       => '',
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
$row = array_merge($defaults, $row);

if (!isset($button)) {
    $button = 'Сохранить';
}
?>

<form name="form_add" method="post">
    <?php if (!empty($row['id'])): ?>
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <?php endif; ?>

    <div class="column">
        <div class="add">
            <label>Фамилия</label>
            <input type="text" name="surname" placeholder="Фамилия"
                   value="<?= htmlspecialchars($row['surname']) ?>" required>
        </div>
        <div class="add">
            <label>Имя</label>
            <input type="text" name="name" placeholder="Имя"
                   value="<?= htmlspecialchars($row['name']) ?>" required>
        </div>
        <div class="add">
            <label>Отчество</label>
            <input type="text" name="lastname" placeholder="Отчество"
                   value="<?= htmlspecialchars($row['lastname']) ?>">
        </div>
        <div class="add">
            <label>Пол</label>
            <select name="gender">
                <?php if ($row['gender'] !== ''): ?>
                    <option value="<?= htmlspecialchars($row['gender']) ?>">
                        <?= htmlspecialchars($row['gender']) ?>
                    </option>
                <?php else: ?>
                    <option value="">— выберите —</option>
                <?php endif; ?>
                <option value="мужской">мужской</option>
                <option value="женский">женский</option>
            </select>
        </div>
        <div class="add">
            <label>Дата рождения</label>
            <input type="date" name="date"
                   value="<?= htmlspecialchars($row['date']) ?>">
        </div>
    </div>

    <div class="column">
        <div class="add">
            <label>Телефон</label>
            <input type="text" name="phone" placeholder="Телефон"
                   value="<?= htmlspecialchars($row['phone']) ?>">
        </div>
        <div class="add">
            <label>Адрес</label>
            <input type="text" name="location" placeholder="Адрес"
                   value="<?= htmlspecialchars($row['location']) ?>">
        </div>
        <div class="add">
            <label>Email</label>
            <input type="email" name="email" placeholder="Email"
                   value="<?= htmlspecialchars($row['email']) ?>">
        </div>
        <div class="add">
            <label>Комментарий</label>
            <textarea name="comment" placeholder="Краткий комментарий"
                      rows="4"><?= htmlspecialchars($row['comment']) ?></textarea>
        </div>

        <button type="submit" value="<?= htmlspecialchars($button) ?>"
                name="button" class="form-btn">
            <?= htmlspecialchars($button) ?>
        </button>
    </div>
</form>
