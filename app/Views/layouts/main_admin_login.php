<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Siskolog P3M USU</title>
   
    <script >
        var BASE_URL = '<?= base_url() ?>';
        var SITE_URL = '<?= site_url() ?>';
        var CSRF_TOKEN = '<?= csrf_hash() ?>';
        var CSRF_KEY   = '<?= csrf_token() ?>';
        window.APP = { base: BASE_URL, site: SITE_URL, csrf: { key: CSRF_KEY, hash: CSRF_TOKEN } };
    </script>
<link href="<?= base_url('assets/css/icons.min.css'); ?>" rel="stylesheet" type="text/css" />
    <?= $this->renderSection('assets') ?>
   
</head>
<body>
   
     <?= $this->renderSection('content') ?>
       
</body>
</html>
