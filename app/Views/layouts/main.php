<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Tes Online</title>

    <?= $this->renderSection('assets') ?>

</head>
<body>

    <?php // echo $this->include('layouts/navbar'); ?>

    <main class="container mt-4">
        <?= $this->renderSection('content') ?>
    </main>

    <?php // echo $this->include('layouts/footer'); ?>

</body>
</html>