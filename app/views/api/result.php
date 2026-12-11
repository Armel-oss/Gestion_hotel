<?php
$title = isset($title) && is_string($title) ? $title : 'Résultat';
$message = isset($message) && is_string($message) ? $message : '';
$data = isset($data) && is_array($data) ? $data : [];
$firstRow = $data === [] ? null : reset($data);
$isCollection = is_array($firstRow);
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?></title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/auth.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-card">
        <h1><?= $escape($title) ?></h1>
        <?php if ($message !== ''): ?>
            <p role="status"><?= $escape($message) ?></p>
        <?php endif; ?>

        <?php if ($data !== [] && $isCollection): ?>
            <?php $columns = array_keys($firstRow); ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($columns as $column): ?>
                                <th scope="col"><?= $escape($column) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                            <tr>
                                <?php foreach ($columns as $column): ?>
                                    <td><?= $escape($row[$column] ?? '') ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ($data !== []): ?>
            <dl>
                <?php foreach ($data as $label => $value): ?>
                    <dt><?= $escape($label) ?></dt>
                    <dd><?= $escape($value) ?></dd>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
