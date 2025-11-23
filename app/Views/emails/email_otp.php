<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kode Verifikasi Anda</title>
    <style>
    /* CSS Reset & General Styles */
    body,
    table,
    td,
    a {
        -webkit-text-size-adjust: 100%;
        -ms-text-size-adjust: 100%;
    }

    table,
    td {
        mso-table-lspace: 0pt;
        mso-table-rspace: 0pt;
    }

    img {
        -ms-interpolation-mode: bicubic;
        border: 0;
        height: auto;
        line-height: 100%;
        outline: none;
        text-decoration: none;
    }

    table {
        border-collapse: collapse !important;
    }

    body {
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        background-color: #f4f4f4;
    }

    /* Main Styles */
    .container {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        color: #333333;
    }

    .header {
        background-color: #007bff;
        color: #ffffff;
        padding: 20px;
        text-align: center;
    }

    .content {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 5px;
    }

    .otp-code {
        font-size: 32px;
        font-weight: bold;
        letter-spacing: 5px;
        color: #007bff;
        background-color: #e9ecef;
        padding: 15px 20px;
        border-radius: 5px;
        display: inline-block;
        margin: 20px 0;
        text-align: center;
    }

    .footer {
        font-size: 12px;
        color: #777777;
        text-align: center;
        padding: 20px 0;
    }

    a {
        color: #007bff;
    }
    </style>
</head>

<body>
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="background-color: #f4f4f4;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;">
                    <tr>
                        <td align="center" valign="top" class="header">
                            <h1>Verifikasi Email Anda</h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" class="content">
                            <p style="font-size: 18px;">Halo <strong><?= esc($nama_pengguna) ?></strong>,</p>
                            <p>Terima kasih telah mendaftar. Gunakan kode berikut untuk memverifikasi alamat email Anda:
                            </p>

                            <div class="otp-code">
                                <?= esc($otp) ?>
                            </div>

                            <p>Kode ini akan kedaluwarsa dalam 10 menit. Mohon untuk tidak membagikan kode ini kepada
                                siapa pun.</p>
                            <p>Jika Anda tidak merasa meminta kode ini, silakan abaikan email ini.</p>
                            <br>
                            <p>Terima kasih,<br> [p3musu.com]</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="footer">
                            <p>&copy; <?= date('Y') ?> siskolog - P3M USU. Semua Hak Cipta Dilindungi.</p>
                            <p>Universitas Sumatera Utara</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>