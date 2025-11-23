<?php

namespace App\Modules\AppConfiguration\Controllers;

use App\Controllers\BaseController;
use App\Modules\AppConfiguration\Models\JenisFormModel;
use App\Modules\AppConfiguration\Models\PackageModel; 
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;


class JenisFormController extends BaseController
{
    protected $db;
    protected $JenisFormModel;
    protected $PackageModel;

    public function __construct()
    {
        $this->db = db_connect();
        $this->JenisFormModel = new JenisFormModel();
        $this->PackageModel = new PackageModel();
    }

        // helper json_ok/json_fail -> pastikan helpernya sudah ada di project
    

    // ============== View Shell (admin) ==============
    public function index()
    {
        $data = [
            'title' => 'Konfigurasi > Jenis Form',
        ];
        // View shell ringan, asset di-handle Vite
        return view('AppConfiguration\jenis_form\index', $data);
    }

    // ============== Templates CRUD (AJAX) ==============
    public function templateList()
    {
        $request = $this->request;

        $draw   = (int) $request->getVar('draw');
        $start  = (int) $request->getVar('start');
        $length = (int) $request->getVar('length');
        $search = $request->getVar('search')['value'] ?? '';

        $orderColIndex = $request->getVar('order')[0]['column'] ?? 1;
        $orderDir      = $request->getVar('order')[0]['dir'] ?? 'asc';

        $orderMap = [
            1 => 'id',
            2 => 'code', 
            3 => 'name',
           
        ];
        $orderBy = $orderMap[$orderColIndex] ?? 'id';
        $q = $this->request->getPost('q');
        $builder = $this->JenisFormModel->select('*')->where('deleted_at', null);

         if ($search) {
            $builder->groupStart()
                ->like('code', $search)
                ->orLike('name', $search)
                ->orLike('view_path', $search)
            ->groupEnd();
        }

         $recordsTotal    = $this->JenisFormModel->where('deleted_at', null)->countAllResults(false);
        $recordsFiltered = clone $builder;
        $recordsFiltered = $recordsFiltered->countAllResults(false);

        $rows = $builder->orderBy($orderBy, $orderDir)->findAll($length, $start);
        //susun data untuk DataTables sesuai kolom
        $data = [];
        $no   = $start + 1;
        foreach ($rows as $r) {
           
            $act = ui_action_btns($r['id']);
            $data[] = [
                $no++,               
                $r['code'] ,            
                $r['name'],                                            
                $r['view_path'],                          
                $r['description_templates'],
                $r['is_active'],        
                $act,               
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'csrf'            => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ]);


    }

    public function templateDetail($id=null)
    {
        $row = $this->JenisFormModel->find($id);
        if (!$row) return json_fail('Template tidak ditemukan', 404);
        return json_ok(['row' => $row],'ok');
       
    }

    public function templateStore()
    {
        $payload =  $this->request->getPost();
        $now     = date('Y-m-d H:i:s');

        $id = $payload['id'] ?? null;
        $data = [
            'id' =>$id,
            'code'          => trim($payload['code'] ? strtoupper($payload['code']) :  ''),
            'name'          => trim($payload['name'] ?? ''),
            'view_path'     => trim($payload['view_path'] ?? ''),
            'description_templates'   => $payload['description_templates'] ?? null,
            'preview_route' => $payload['preview_route'] ?? null,
            'is_active'     => (int) ($payload['is_active'] ?? 1),
            'created_at'    => $now,
            'updated_at'    => $now,
        ];

       
        if ($this->JenisFormModel->save($data) === false) {
            // Jika validasi gagal, kembalikan error dari model
            return json_fail('Validasi Gagal', $this->PackageModel->errors(), 422);
        }

        $id = $payload['id'] ?: $this->JenisFormModel->getInsertID();
        return json_ok(['id' => $id], 'Data Template berhasil disimpan');
   

       
    }

    public function templateUpdate()
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $id      = (int) ($payload['id'] ?? 0);
        if (!$id) return json_fail('ID tidak valid',[], 422);

        $data = [
            'name'          => trim($payload['name'] ?? ''),
            'view_path'     => trim($payload['view_path'] ?? ''),
            'description'   => $payload['description'] ?? null,
            'preview_route' => $payload['preview_route'] ?? null,
            'is_active'     => (int) ($payload['is_active'] ?? 1),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        try {
            $this->db->table('form_templates')->update($data, ['id' => $id]);
            return json_ok(null, 'Berhasil diupdate');
        } catch (DatabaseException $e) {
            return json_fail('Update gagal',$e->getMessage(), 500);
        }
    }

    public function templateDelete()
    {
       // Ambil id dari form-encoded (jQuery $.post) atau JSON (fetch)
        $id = $this->request->getPost('id');
        if ($id === null) {
            $raw = $this->request->getJSON(true);         // array assoc
            $id  = $raw['id'] ?? null;
        }

        if (!$id) return json_fail('ID tidak valid',[], 422);

        $row = $this->JenisFormModel->find($id);
        if (!$row) return json_fail('Template tidak ditemukan',[], 404);
        try {
            $this->JenisFormModel->delete($id);
            return json_ok([], 'Berhasil dihapus (soft delete)');
        } catch (DatabaseException $e) {
            return json_fail('Proses Hapus Gagal',[$e->getMessage()], 500);
        }
    }

    // ============== Packages CRUD (AJAX) ==============

    public function templateOptions()
    {
        // Ambil hanya template yang aktif, dan hanya kolom id & name
        $templates = $this->JenisFormModel
            ->select('id, name')
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->findAll();

        return json_ok($templates); // Menggunakan helper json_ok yang sudah Anda miliki
    }

    public function packageList()
    {
        $request = $this->request;
        $draw    = (int) $request->getVar('draw');
        $start   = (int) $request->getVar('start');
        $length  = (int) $request->getVar('length');
        $search  = $request->getVar('search')['value'] ?? '';
        $orderColIndex = $request->getVar('order')[0]['column'] ?? 1;
        $orderDir      = $request->getVar('order')[0]['dir'] ?? 'asc';

        $orderMap = [1 => 'p.id', 2 => 'p.code', 3 => 'p.name', 4 => 'template_name'];
        $orderBy  = $orderMap[$orderColIndex] ?? 'p.id';

        // Gunakan PackageModel sebagai dasar
        $builder = $this->PackageModel
            ->from('form_packages p') // Alias untuk join
            ->select('p.*, t.name AS template_name')
            ->join('form_templates t', 't.id = p.template_id', 'left')
            ->where('p.deleted_at', null);

        if ($search) {
            $builder->groupStart()
                ->like('p.code', $search)
                ->orLike('p.name', $search)
                ->orLike('t.name', $search)
            ->groupEnd();
        }

        

        $recordsTotal = $this->PackageModel->countAllResults(false);
        $recordsFiltered = clone $builder;
        $recordsFiltered = $recordsFiltered->countAllResults(false);
        
        $rows = $builder->orderBy($orderBy, $orderDir)->groupBy('p.id')
        ->findAll($length, $start);
        
        write_log('query', $builder->getLastQuery());
        $data = [];
        $no = $start + 1;
        foreach ($rows as $r) {
            $act = ui_action_btns($r['id']); // Pastikan helper ui_action_btns ada
            $data[] = [
                $no++,
                $r['code'],
                $r['name'],
                $r['template_name'],
                $r['is_locked'] ? 'Terkunci' : 'Terbuka',
                $act,
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    // [detail]
    public function packageDetail($id = null)
    {
        $row = $this->PackageModel->find($id);
        if (!$row) {
            return json_fail('Package tidak ditemukan', [], 404);
        }
        return json_ok(['row' => $row]);
    }

    // [save] - Jauh lebih simpel!
    public function packageStore()
    {
        $payload = $this->request->getPost();
        
        // Gunakan metode save() dari model yang akan menangani insert/update
        // dan validasi secara otomatis
        if ($this->PackageModel->save($payload) === false) {
            // Jika validasi gagal, kembalikan error dari model
            return json_fail('Validasi Gagal', $this->PackageModel->errors(), 422);
        }

        $id = $payload['id'] ?: $this->PackageModel->getInsertID();
        return json_ok(['id' => $id], 'Data package berhasil disimpan');
    }

    // [delete]
    public function packageDelete()
    {
        $id = $this->request->getPost('id');
        if ($id === null) {
            $raw = $this->request->getJSON(true);
            $id  = $raw['id'] ?? null;
        }

        if (!$id) return json_fail('ID tidak valid', [], 422);
        
        $row = $this->PackageModel->find($id);
        if (!$row) return json_fail('Package tidak ditemukan', [], 404);
        
        // Model akan handle soft delete secara otomatis
        if ($this->PackageModel->delete($id)) {
            return json_ok([], 'Package berhasil dihapus');
        } else {
            return json_fail('Gagal menghapus package', [], 500);
        }
    }

    





    // ============== Preview ==============
    // Preview by TEMPLATE code
    private function resolveFormViewName(string $filename): ?string
    {
    // hanya izinkan nama file aman (hindari path traversal)
    $name = basename($filename);
    if (!preg_match('/^[A-Za-z0-9_\-\.]+$/', $name)) {
        return null;
    }
    // buang .php
    $nameNoExt = preg_replace('/\.php$/i', '', $name);

    // bentuk "view name" relatif ke direktori Views
    // Contoh final: "Modules/AppConfiguration/Views/forms/formBiodata1"
   // return 'Modules/AppConfiguration/Views/forms/' . $nameNoExt;
    return 'AppConfiguration\forms' . DIRECTORY_SEPARATOR . $nameNoExt;
    }

    private function viewExists(string $viewName): bool
    {
        $locator = service('locator');
        $path = $locator->locateFile($viewName, 'Views');
        return is_string($path) && is_file($path);
    }

    // GET /konfigurasi/jenisform/preview/template/{id}
    public function previewTemplate(int $id = 0)
    {
        $row = $this->db->table('form_templates')
            ->select('id, code, name, view_path') // view_path = hanya nama file, ex: formBiodata1.php
            ->where('id', $id)
            ->where('deleted_at', null)
            ->get()->getRowArray();

        if (!$row) {
            return $this->response->setStatusCode(404)->setBody('Template tidak ditemukan!');
        }

        $viewName = $this->resolveFormViewName($row['view_path'] ?? '');
        //$viewName = 'AppConfiguration\jenis_form\\' . $row['view_path'];
        if (!$viewName || !$this->viewExists($viewName)) {
            return $this->response->setStatusCode(404)->setBody('File view tidak ditemukan!!');
        }

        // Flag preview=true bisa dipakai di view untuk menampilkan banner/info
        //return view($viewName, ['preview' => true, 'package' => null]);
        //$viewName = 'AppConfiguration\forms' . DIRECTORY_SEPARATOR . $row['view_path'];
        return view($viewName, ['preview' => true, 'package' => null]);
    }

    // GET /konfigurasi/jenisform/preview/package/{id}
    public function previewPackage(int $id = 0)
    {
        // Ambil package + template terkait
        $pkg = $this->db->table('form_packages')->where('id', $id)->where('deleted_at', null)->get()->getRowArray();
        if (!$pkg) {
            return $this->response->setStatusCode(404)->setBody('Package tidak ditemukan');
        }

        $tmpl = $this->db->table('form_templates')
            ->select('id, code, name, view_path')
            ->where('id', (int) $pkg['template_id'])
            ->where('deleted_at', null)
            ->get()->getRowArray();

        if (!$tmpl) {
            return $this->response->setStatusCode(404)->setBody('Template tidak ditemukan');
        }

        $viewName = $this->resolveFormViewName($tmpl['view_path'] ?? '');
        if (!$viewName || !$this->viewExists($viewName)) {
            return $this->response->setStatusCode(404)->setBody('File view tidak ditemukan');
        }

        // Kirim data package kalau view butuh membaca ui_config_json dsb (opsional)
        return view($viewName, [
            'preview' => true,
            'package' => $pkg,
        ]);
    }

   
}