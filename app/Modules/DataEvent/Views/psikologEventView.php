<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets -->
<?= vite_asset(['js/appDashboard.js','js/psikologEvent.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<!-- start page title -->
<h4 class="card-title">Data Psikolog Event</h4>
<p class="card-title-desc"></p>

<!-- Nav tabs -->
<ul class="nav nav-pills nav-justified" role="tablist">
    <li class="nav-item waves-effect waves-light">
        <a class="nav-link active" data-bs-toggle="tab" href="#tabDaftarPsikologEvent" role="tab" aria-selected="true">
            <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
            <span class="d-none d-sm-block">Daftar Psikolog Event</span>
        </a>
    </li>
    <li class="nav-item waves-effect waves-light">
        <a class="nav-link" data-bs-toggle="tab" href="#tabPenugasanPsikolog" role="tab" aria-selected="false">
            <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
            <span class="d-none d-sm-block">Penugasan Psikolog</span>
        </a>
    </li>

</ul>

<!-- Tab panes -->
<div class="tab-content p-3 text-muted">
    <div class="tab-pane active" id="tabDaftarPsikologEvent" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Psikolog Event</h4>
                <span class="card-title-desc">Psikolog yang terlibat dalam event</span>

            </div>
            <div class="card-body">
                <?= ui_table_head_btns('Psikolog Event', [
                    'buttons' => ['reload','add','excel'],
                    'excel'   => ['import'=>false,'export'=>true],
                    'scope'   => 'PsikologEvent',
                    'data'    => [
                        'table'        => 'psikologEventTable',
                        'delete-url'   =>'events/data-psikolog/bulk-delete',
                        'delete-one-url' => 'events/data-psikolog/delete',
                        'import-url'   => 'events/data-psikolog/import-excel',
                        'export-url'   => 'events/data-psikolog/export-excel',

                    ],
                    ]) ?>
                <div class="table-responsive">
                    <div class="py-2 ">
                        <div>
                            <table width="100%" class="table table-hover" id="psikologEventTable"
                                data-source="table_source_data">
                                <thead>
                                    <tr>
                                        <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                        <th width="5%">#</th>
                                        <th width="10%">Kode Event</th>
                                        <th width="10%">Email</th>
                                        <th width="10%">Nama Psikolog</th>

                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane " id="tabPenugasanPsikolog" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Penugasan Psikolog</h4>
                <span class="card-title-desc">data penugasan psikolog </span>

            </div>
            <div class="card-body">
                <?= ui_table_head_btns('Penugasan Psikolog', [
                    'buttons' => ['reload','add','excel'],
                    'excel'   => ['import'=>false,'export'=>true],
                    'scope'   => 'psikologEventAssignment',
                    'data'    => [
                        'table'        => 'psikologEventAssignmentTable',
                        'delete-url'   =>'events/data-psikolog-assignment/bulk-delete',
                        'delete-one-url' => 'events/data-psikolog-assignment/delete',
                        'import-url'   => 'events/data-psikolog-assignment/import-excel',
                        'export-url'   => 'events/data-psikolog-assignment/export-excel',

                        ],
                    ]) ?>
                <div class="table-responsive">
                    <div class="py-2 ">
                        <div>
                            <table width="100%" class="table table-hover" id="psikologEventAssignmentTable"
                                data-source="table_source_data">
                                <thead>
                                    <tr>
                                        <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                        <th width="5%">#</th>
                                        <th width="10%">Kode Event</th>
                                        <th width="10%">No. Registrasi</th>
                                        <th width="10%">Nama Peserta</th>
                                        <th width="10%">Email Peserta</th>
                                        <th width="10%">Nama Psikolog</th>
                                        <th width="10%">Jadwal</th>
                                        <th width="10%">Aksi </th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal  fade" id="psikologEventModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Form Psikolog Event</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="#" method="post" id="psikologEventForm" name="psikologEventForm" accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="uuid" id="uuid" value="">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row data_events_id">
                                <label for="data_events_id" class="col-md-4 col-form-label">Kode Event </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="data_events_id" name="data_events_id">
                                        <option value="">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3 row users_id  ">
                                <label for="users_id" class="col-md-4 col-form-label">Psikolog Akun </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="users_id" name="users_id">
                                        <option value="">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>


                </form>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary " data-label="psikologEvent"
                    id="btnSavePsikologEvent">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal  fade" id="psikologEventAssignmentModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Form Penugasan Psikolog</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="#" method="post" id="psikologEventAssignmentForm" name="psikologEventAssignmentForm"
                    accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="uuid" id="uuid" value="">

                    <div class="row">


                        <div class="col-md-6">
                            <div class="mb-3 row users_id  ">
                                <label for="users_id" class="col-md-4 col-form-label">Psikolog Akun </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="users_id" name="users_id">
                                        <option value="">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row interview_at  ">
                                <label for="interview_at" class="col-md-4 col-form-label">Waktu Interview </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="interview_at" name="interview_at">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="mb-3">


                        </div>

                    </div>


                </form>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary " data-label="psikologEventAssignment"
                    id="btnSavePsikologEventAssignment">Simpan</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>