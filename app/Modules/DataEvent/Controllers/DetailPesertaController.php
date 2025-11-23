<?php
namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Modules\DataEvent\Models\DetailFormPesertaModel;

class DetailPesertaController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
       $this->detailFormPsertaModel = new DetailFormPesertaModel();
        $this->session = session();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }
    public function viewFormByRegistrationID($registrationID='')
    {
        if($registrationID ){
            $form = $this->detailFormPsertaModel->getDetailFormByRegistrationId($registrationID);
            if($form){
                
            }
            
        } else {
            // display 404 page
            throw PageNotFoundException::forPageNotFound();
        }
    }
}
/* location : web\app\Modules\DataEvent\Controllers\DetailFormPesertaController.php */