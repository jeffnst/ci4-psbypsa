<?php
namespace App\Modules\AppConfiguration\Controllers;

use App\Controllers\BaseController;

class SiteConfigurationController extends BaseController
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
        return view('AppConfiguration\siteConfigurationView');
    }
}
/* location : web/app/Modules/AppConfiguration/Controllers/SiteConfiguration.php */