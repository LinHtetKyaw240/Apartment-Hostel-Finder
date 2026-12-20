<?php
$layout = $layout ?? 'public';
$active = $active ?? '';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Home') ?> | <?= e(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= url('public/assets/css/styles.css') ?>">
    <script src="<?= url('public/assets/js/app.js') ?>" defer></script>
</head>
<body class="<?= $layout === 'portal' ? 'bg-slate-50' : 'bg-white min-h-screen flex flex-col' ?> text-slate-800 antialiased">
<?php require ROOT . ($layout === 'portal' ? '/src/layouts/sidebar.php' : '/src/layouts/navbar.php'); ?>
