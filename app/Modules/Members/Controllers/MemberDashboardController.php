<?php

namespace App\Modules\Members\Controllers;

use App\Controllers\BaseController;
use App\Modules\Members\Models\MemberDashboardModel;
use App\Modules\Members\Models\MemberEventGroupModel;


class MemberDashboardController extends BaseController
{
    protected $request;
    protected $session;
    protected $dashboardModel;
    protected $GroupEventModel;

    public function __construct()
    {
        $this->dashboardModel = new MemberDashboardModel();
        $this->GroupEventModel = new MemberEventGroupModel();
        $this->session = session();
    }

    public function index()
    {
        $photo = session()->get('auth.photo');
        if (empty($photo)) {
            $profilePic = 'assets/images/no_foto.png';
        } else {
            $profilePic = 'uploads/profile_photos/' . $photo;
        }
        return view('Members\dashboard\index', ['profilePic' => $profilePic]);
    }

    public function memberEventList()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }
        $memberEmail = session()->get('auth.email');

        // $model = new MemberDashboardModel();
        $list = $this->dashboardModel->getDataTablesEventMember($memberEmail);
        write_log('memberdashboard', 'dataTables query: ' . $this->dashboardModel->getLastQuery());
        $data = [];
        $no = $this->request->getPost('start');

        /* 
            head table:
            0: checkbox No.,
            1: Event (kode_event - nama_event. deskripsi),
            2: Schedule event,
            3: status,
            4: aksi
        */
        foreach ($list as $event) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = esc($event->kode_event) . '- ' . esc($event->nama_event) . '<br>' . $event->deskripsi_event;
            $row[] = dt_human($event->start_event) . ' - ' . dt_human($event->stop_event);

            $statusEvent = $this->_statusMemberEvent($event->status_event, $event->registration_status);
            $row[] = esc($statusEvent);

            // $status = $this->_actionMember($event->status_event, $event->registration_status);
            $row[] = memberEventActions($event->data_event_groups_id, $event->status_event, $event->registration_status);
            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $this->dashboardModel->countAll($memberEmail),
            'recordsFiltered' => $this->dashboardModel->countFiltered($memberEmail),
            'data' => $data,
            'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ];

        return $this->response->setJSON($output);
    }

    public function joinEvent($eventGroupId)
    {
        // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return  json_fail('Forbidden', [], 403);
        }



        // $model = new MemberDashboardModel();
        $event = $this->dashboardModel->findEventByGroupId($eventGroupId);
        $memberEmail = session()->get('auth.email');

        if (!$event) {
            // cek event availability
            return json_fail('Event not found', ['error' => 'Event not found'], 404);
        }


        /*  cek jenis_pendaftaran event
            1: self_closed
            2: self_open
            3: client

            - jika self_closed cek apakah email member ini boleh mendaftar event.
                - jika boleh, cek apakah waktu pendaftaran masih tersedia.
                - jika waktu masih tersedia, ambil konfigurasi formulir dan lakukan pendaftaran;
            - jika self_open cek apakah waktu pendaftaran masih tersedia.
                - jika waktu masih tersedia, ambil konfigurasi formulir dan lakukan pendaftaran;
            - jika client, cek apakah email ini sudah tersedia di table members;

        */

        $jenis_pendaftaran = $event['jenis_pendaftaran_event'];
        if ($jenis_pendaftaran == 'self_closed') {
            // Cek apakah email member ini boleh mendaftar event 
            $kandidatEvent = $this->dashboardModel->cekKandidatByEmail($memberEmail);
            if ($kandidatEvent) {
                // Jika email ditemukan, cek apakah waktu pendaftaran masih tersedia
                if ($event['start_event'] <= date('Y-m-d H:i:s') && $event['stop_event'] >= date('Y-m-d H:i:s')) {
                    $formPackagesid = $event['form_package_id'];
                    $eventUUID = $event['event_group_uuid'];
                    if ($formPackagesid) {
                        $data = array(
                            'form_id' => $formPackagesid,
                            'redirect_url' => base_url('member/formulir/' . $eventUUID),
                        );
                        return json_ok($data, 'OK', 200);
                    } else {

                        // event tidak butuh formulir
                        return json_ok(['form_id' => null, 'redirect_url' => ''], 'OK', 200);
                    }
                } else {
                    return json_fail('Waktu pendaftaran telah berakhir', ['error' => 'Waktu pendaftaran telah berakhir'], 404);
                }
            } else {
                return json_fail('Anda tidak diizinkan mengikuti event ini', ['error' => 'Anda tidak diizinkan mengikuti event ini'], 404);
            }
        } else if ($jenis_pendaftaran == 'self_open') {
        } else if ($jenis_pendaftaran == 'client') {
        } else {
        }
    }

    public function _statusMemberEvent($statusEvent = 'active', $statusRegistrasi = '')
    {
        if ($statusEvent == 'active' && $statusRegistrasi == '') {
            return 'Belum Mendaftar';
        } else if ($statusEvent == 'active' && $statusRegistrasi == 'pending') {
            return 'Sudah Mendaftar';
        } else if ($statusEvent == 'active' && $statusRegistrasi == 'submitted') {
            return 'Sudah Mendaftar';
        } else if ($statusEvent == 'active' && $statusRegistrasi == 'verified') {
            return 'Diverifikasi';
        } else if ($statusEvent == 'active' && $statusRegistrasi == 'completed') {
            return 'Selesai';
        } else {
            return 'Ditutup';
        }
    }

    public function _actionMember($statusEvent = 'active', $statusRegistrasi = '')
    {
        if ($statusEvent == 'active' && $statusRegistrasi == '') {
            return 'open';
        } else if ($statusEvent == 'active' && $statusRegistrasi == 'registered') {
            return 'registered';
        } else if ($statusEvent == 'active' && $statusRegistrasi == 'completed') {
            return 'completed';
        }
    }

    public function findEventCodeforMember()
    {
        $eventCode = $this->request->getPost('eventCode');
        return $eventCode;
    }
}
/* location : web\app\Modules\Members\Controllers\MemberDashboardController.php */