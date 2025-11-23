<?php
// app/Libraries/CustomValidation.php

namespace App\Libraries;

use CodeIgniter\Database\ConnectionInterface;

class CustomValidation
{
    /*
    * Memeriksa apakah kombinasi dari beberapa kolom unik dalam tabel.
    * Penggunaan: check_composite_unique[table.col1.col2.col3]
    * {value} akan menjadi nilai dari kolom yang pertama kali divalidasi (col1)
    */
    public function check_composite_unique(string $value, string $params, array $data): bool
    {
        // Pisahkan parameter: table.col1.col2.col3
        $params = explode('.', $params);
        $table = array_shift($params); // Ambil nama tabel
        $firstColumn = array_shift($params); // Ambil kolom pertama (yang sedang divalidasi)

        // Pastikan kita punya setidaknya satu kolom lain untuk diperiksa kombinasinya
        if (empty($params)) {
        // Ini seharusnya tidak terjadi jika aturan ditulis dengan benar
        return true;
        }

        $db = db_connect();
        $builder = $db->table($table);

        // Tambahkan klausa WHERE untuk kolom pertama
        $builder->where($firstColumn, $value);

        // Tambahkan klausa WHERE untuk kolom-kolom lainnya
        foreach ($params as $otherColumn) {
            if (isset($data[$otherColumn])) {
            $builder->where($otherColumn, $data[$otherColumn]);
            } else {
            // Jika data kolom lain tidak tersedia di input POST/PUT
            return false;
            }
        }

        // Cek apakah ada ID untuk mengecualikan baris saat update (opsional tapi disarankan)
        if (isset($data['id']) && !empty($data['id'])) {
        $builder->where('id !=', $data['id']);
        }

        $count = $builder->countAllResults();

        return $count === 0; // Kembalikan true jika tidak ada hasil (unik)
    }
}