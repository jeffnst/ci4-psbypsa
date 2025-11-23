<?php
namespace App\Modules\Account\Controllers;

use App\Controllers\BaseController;
use App\Modules\Account\Models\UserAccountModel;
use Ramsey\Uuid\Uuid;
class UserAccountController extends BaseController
{
    protected $request;
    protected $session;
    protected UserAccountModel $users;
    public function __construct()
    {
        $this->users = new UserAccountModel();
        $this->session = session();
    }

    public function index()
    {
        return view('Account\user\index');
    }

    /** DataTables server-side */
    public function datatable()
    {
    // Kolom yang diizinkan untuk order/search (pakai status_user)
        $columns = ['id', 'fullname', 'email', 'level', 'status_user', 'created_at'];

        $req    = $this->request;
        $draw   = (int) $req->getGet('draw');
        $start  = (int) $req->getGet('start');
        $length = (int) $req->getGet('length');
        $search = trim((string) ($req->getGet('search')['value'] ?? ''));

        $orderColIdx = (int) ($req->getGet('order')[0]['column'] ?? 0);
        $orderDir    = strtoupper((string) ($req->getGet('order')[0]['dir'] ?? 'asc')) === 'DESC' ? 'DESC' : 'ASC';
        $orderCol    = $columns[$orderColIdx] ?? 'id';

        // ---- Base: hanya data yang belum dihapus (soft delete)
        $base = $this->users->builder()
            
            ->where('deleted_at', null);

        // Total rows tanpa search (hanya yang belum dihapus)
        $total = (clone $base)->countAllResults();

        // Builder untuk data (select + search)
        $builder = (clone $base)
        ->select('id, fullname, email, level, status_user, created_at');

        // Searching
        if ($search !== '') {
            $builder->groupStart()
                ->like('fullname', $search)
                ->orLike('email', $search)
                ->orLike('level', $search)
                ->orLike('status_user', $search)
            ->groupEnd();
        }

        // Filtered count (sesuai pencarian, tetap exclude deleted)
        $filtered = (clone $builder)->countAllResults();

        // Order + Limit
        $builder->orderBy($orderCol, $orderDir);
        if ($length > 0) {
            $builder->limit($length, $start);
        }

        $rows = $builder->get()->getResultArray();

        // Susun data untuk DataTables
        $data = [];
        $no   = $start + 1;
        foreach ($rows as $r) {
            $data[] = [
                checklist_table($r['id']),
                $no++,
                esc($r['fullname']),
                esc($r['email']),
                esc(strtoupper($r['level'])),
                $r['status_user'] === 'active'
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Non-Aktif</span>',
                esc($r['created_at']),
                btn_edit($r['id']) . ' ' . btn_delete($r['id']),
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
            'csrf'            => csrf_payload(),
        ]);
    }


    /** Create / Update (auto by id) */
    public function save()
    {
        
        $id = trim((int) $this->request->getPost('id'));

        // Validasi dasar
        $rules = [
            'fullname'   => 'required|min_length[3]',
            'email'      => 'required|valid_email',
            'level'      => 'required',
            'status_user'     => 'required|in_list[active,nonactive]',
        ];

        $isCreate = ($id == 0 || $id == '');
        if ($isCreate) {
            $rules['email']      .= '|is_unique[users.email]';
            $rules['password']    = 'required|min_length[6]';
            $rules['repassword']  = 'required_with[password]|matches[password]';
        } else {
            $idInt = (int) $id;
            $rules['email']      .= "|is_unique[users.email,id,{$idInt}]";
            // password opsional saat update
            $password = $this->request->getPost('password');
            if (!empty($password)) {
                $rules['password']   = 'min_length[6]';
                $rules['repassword'] = 'required_with[password]|matches[password]';
            }
        }

        if (! $this->validate($rules)) {
            return json_fail('Validasi gagal.', service('validation')->getErrors(), 422);
        }

        $payload = [
            
            'fullname' => strtoupper((string) $this->request->getPost('fullname')),
            'email'    => strtolower((string) $this->request->getPost('email')),
            'level'    => (string) $this->request->getPost('level'),
            'status_user'   => (string) $this->request->getPost('status_user'),
        ];

        $password = (string) $this->request->getPost('password');
        if ($isCreate || $password !== '') {
            $payload['password'] = $this->users->hashPassword($password);
        }

        if ($isCreate) {
            $payload['uuid'] = Uuid::uuid4()->toString();
            $newId = $this->users->insert($payload, true);
            return json_ok(['id' => $newId], 'Akun berhasil dibuat.', 201);
        }

        $idInt = (int) $id;
        if (! $this->users->find($idInt)) {
            return json_fail('Data tidak ditemukan.', [], 404);
        }

        $this->users->update($idInt, $payload);
        return json_ok(['id' => $idInt], 'Akun berhasil diperbarui.');
    }

    /** Detail untuk form edit */
    public function detail()
    {
        $id = (int) $this->request->getPost('id');
        if (! $id) {
            return json_fail('Parameter ID tidak valid.', [], 400);
        }

        $row = $this->users->select('uuid, id, fullname, email, level, status_user')->find($id);
        if (! $row) {
            return json_fail('Data tidak ditemukan.', [], 404);
        }
        
        return json_ok(['row' => $row], 'OK');
    }

    /** Hapus (hard delete; kalau mau soft delete, ubah ke status nonactive atau pakai SoftDeletes) */
    public function delete()
    {
        $id = (int) $this->request->getPost('id');
        if (! $id) return json_fail('Parameter ID tidak valid.', [], 400);

        if (! $this->users->find($id)) {
            return json_fail('Data tidak ditemukan.', [], 404);
        }

        $this->users->delete($id);
        return json_ok(['id' => $id], 'Akun berhasil dihapus.');
    }

    public function bulkDelete()
    {
        // 1) coba ambil dari post form (ids[]=1&ids[]=2)
            $ids = $this->request->getPost('ids');

            // 2) kalau tidak ada, ambil dari JSON body { "ids": [1,2], "csrf_...": "..." }
            if ($ids === null) {
                $json = $this->request->getJSON(true);
                $ids  = $json['ids'] ?? null;
            }

            // 3) normalization: "1,2" => [1,2]
            if (is_string($ids)) {
                $ids = array_filter(array_map('trim', explode(',', $ids)));
            }

            if (!is_array($ids) || empty($ids)) {
                return json_fail('Tidak ada data yang dipilih.', [], 400);
            }

            // cast ke int agar aman
            $ids = array_map('intval', $ids);

            // soft delete
            $this->users->whereIn('id', $ids)->delete();

            return json_ok(['ids' => $ids], 'Data terpilih berhasil dihapus.');
    }

    public function psikologUserOptions(){
        $find = $this->users->getAllPsikologUserOptions();
        return json_ok($find, 'OK');
    }
}
/* location : web\app\Modules\Account\Controllers\UserAccountController.php */