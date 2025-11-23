<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Member – Siskolog</title>
  <link href="<?= base_url(''); ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
  <script>
   
    const CSRF_TOKEN = '<?= csrf_hash() ?>';
    const CSRF_KEY   = '<?= csrf_token() ?>';
  </script>
  <?= $this->renderSection('assets') ?>
 <?= vite_asset(['js/loginMember.js']) ?>
 

</head>
<body>
  <div class="auth-container">
     <?= $this->renderSection('content') ?>
  </div>

  
  

</body>
</html>
