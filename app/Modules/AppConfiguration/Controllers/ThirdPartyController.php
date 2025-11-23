<?php
namespace App\Modules\AppConfiguration\Controllers;

use App\Controllers\BaseController;

class ThirdPartyController extends Controller
{
    protected $request;
    protected $session;

    public function __construct()
    {
        helper(['form','text']);
        $this->session = session();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }

}
/* location : web/app/Modules/AppConfiguration/Controllers/ThirdPartyController.php */