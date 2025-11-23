<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets -->
<?= vite_asset(['js/appDashboard.js','js/daftarEvent.js']) ?>

<?= $this->endSection() ?>


<?= $this->section('content') ?>
<!-- start page title -->

<div class="card">
    <div class="card-body">

        <h4 class="card-title">Data Event</h4>
        <p class="card-title-desc"></p>

        <!-- Nav tabs -->
        <ul class="nav nav-pills nav-justified" role="tablist">
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link active" data-bs-toggle="tab" href="#tabDaftarEvent" role="tab" aria-selected="true">
                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                    <span class="d-none d-sm-block">Daftar Event</span>
                </a>
            </li>
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link" data-bs-toggle="tab" href="#tabGrupEvent" role="tab" aria-selected="false">
                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                    <span class="d-none d-sm-block">Grup Event</span>
                </a>
            </li>

        </ul>

        <!-- Tab panes -->
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="tabDaftarEvent" role="tabpanel">

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Event</h4>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Data Event', [
                                'buttons' => ['reload','add','bulkDelete','excel'],
                                'excel'   => ['import'=>true,'export'=>true],
                                'scope'   => 'DataEvent',
                                'data'    => [
                                    'table'        => 'daftarEventTable',
                                    'delete-url'   =>'events/daftar-event/bulk-delete',
                                    'delete-one-url' => 'events/daftar-event/delete',
                                    'import-url'   => 'events/daftar-event/import-excel',
                                    'export-url'   => 'events/daftar-event/export-excel',

                                ],
                                ]) ?>
                        <div class="table-responsive">
                            <div class="py-2 ">
                                <div>
                                    <table width="100%" class="table table-hover" id="daftarEventTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                                <th width="5%">#</th>
                                                <th width="10%">Waktu</th>
                                                <th width="10%">Kode Event</th>
                                                <th width="10%">Jenis Event</th>
                                                <th width="10%">Jenis Pendaftaran</th>
                                                <th width="10%">Status Event</th>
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

            <div class="tab-pane " id="tabGrupEvent" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Grup Event</h4>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Grup Event', [
                                'buttons' => ['reload','add','bulkDelete','excel'],
                                'excel'   => ['import'=>true,'export'=>true],
                                'scope'   => 'GrupEvent',
                                'data'    => [
                                    'table'        => 'grupEventTable',
                                    'delete-url'   =>'events/grup-event/bulk-delete',
                                    'delete-one-url' => 'events/grup-event/delete',
                                    'import-url'   => 'events/grup-event/import-excel',
                                    'export-url'   => 'events/grup-event/export-excel',

                                ],
                                ]) ?>
                        <div class="table-responsive">
                            <div class="py-2 ">
                                <div>
                                    <table width="100%" class="table table-hover" id="grupEventTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                                <th width="5%">#</th>
                                                <th width="10%">Kode Event</th>
                                                <th width="10%">Kode Grup</th>
                                                <th width="10%">Nama Grup</th>
                                                <th width="10%">Paket Form</th>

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
        </div>

    </div>
</div>


<!-- Modal data event -->
<div class="modal  fade" id="dataEventModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Event</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="#" method="post" id="dataEventForm" name="form_data_event" accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  kode_event">
                                <label for="kode_event" class="col-md-4 col-form-label">Kode Event </label>
                                <div class="col-md-8">
                                    <input class="form-control text-uppercase" type="text" placeholder="kode event"
                                        id="kode_event" name="kode_event">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row nama_event  ">
                                <label for="nama_event" class="col-md-4 col-form-label">Nama Event </label>
                                <div class="col-md-8">
                                    <input class="form-control text-lowercase" type="text" placeholder="nama event"
                                        id="nama_event" name="nama_event">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- NEW: Date Range (visible) + hidden start/stop -->
                    <div class="row">


                        <div class="col-md-6">
                            <div class="mb-3 row date_range">
                                <label for="date_range" class="col-md-4 col-form-label">Waktu Event</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" id="date_range" name="date_range"
                                        placeholder="Pilih rentang tanggal & jam">
                                    <input type="hidden" id="start_event" name="start_event">
                                    <input type="hidden" id="stop_event" name="stop_event">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row status_event">
                                <label for="status_event" class="col-md-4 col-form-label">Status Event </label>
                                <div class="col-md-8">
                                    <select class="form-control " id="status_event" name="status_event">
                                        <option value="draft">Draft</option>
                                        <option value="active">Active</option>
                                        <option value="closed">Closed</option>

                                        <option value="archived">Archived</option>
                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row jenis_event">
                                <label for="jenis_event" class="col-md-4 col-form-label">Jenis Event </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="jenis_event" name="jenis_event">
                                        <option value="once">Sekali</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row jenis_pendaftaran_event">
                                <label for="jenis_pendaftaran_event" class="col-md-4 col-form-label">Jenis Pendaftaran
                                </label>
                                <div class="col-md-8">

                                    <select class="form-control" id="jenis_pendaftaran_event"
                                        name="jenis_pendaftaran_event">
                                        <option value="">--Pilih--</option>
                                        <option value="self_open">Mandiri Terbuka</option>
                                        <option value="self_closed">Mandiri Tertutup</option>
                                        <option value="client">Client/Perusahaan</option>
                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row client_id">
                                <label for="client_id" class="col-md-4 col-form-label">Nama Client </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="client_id" name="client_id">
                                        <option value="0">--Pilih--</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row maksimal_member">
                                <label for="maksimal_member" class="col-md-4 col-form-label">Kuota Peserta </label>
                                <div class="col-md-8">
                                    <input class="form-control text-uppercase" type="text" placeholder="0 = unlimited"
                                        id="maksimal_member" name="maksimal_member">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row form_packages_id d-none">
                                <label for="form_packages_id" class="col-md-4 col-form-label">Paket Formulir </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="" name="">
                                        <option value="0">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row date_range">
                                <label for="form_range" class="col-md-4 col-form-label">Masa Pengisian Formulir</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" id="form_range" name="form_range"
                                        placeholder="Pilih rentang tanggal & jam">
                                    <input type="hidden" id="start_form" name="start_form">
                                    <input type="hidden" id="stop_form" name="stop_form">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3 row deskripsi_event">
                            <label for="deskripsi_event" class="col-md-2 col-form-label">Deskripsi Event </label>
                            <div class="col-md-10">
                                <textarea class="form-control text-uppercase" placeholder="deskripsi event"
                                    id="deskripsi_event" name="deskripsi_event"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>
                    </div>

                </form>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary SaveBtn" data-label="dataEvent"
                    id="btnSave">Simpan</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal Grup Event -->
<div class="modal  fade" id="grupEventModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Form Grup Event</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="#" method="post" id="grupEventForm" name="form_grup_event" accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="uuid" id="uuid" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row event_id">
                                <label for="event_id" class="col-md-4 col-form-label">Kode Event </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="event_id" name="event_id">
                                        <option value="">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  kode_group">
                                <label for="kode_group" class="col-md-4 col-form-label">Kode Grup </label>
                                <div class="col-md-8">
                                    <input class="form-control text-uppercase" type="text" placeholder="kode Grup"
                                        id="kode_group" name="kode_group">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row nama_group  ">
                                <label for="nama_group" class="col-md-4 col-form-label">Nama Grup </label>
                                <div class="col-md-8">
                                    <input class="form-control text-lowercase" type="text" placeholder="nama Grup"
                                        id="nama_group" name="nama_group">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row form_package_id">
                                <label for="form_package_id" class="col-md-4 col-form-label">Paket Formulir </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="form_package_id" name="form_package_id">
                                        <option value="0">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-12">
                        <div class="mb-3 row deskripsi_group">
                            <label for="deskripsi_group" class="col-md-2 col-form-label">Deskripsi Grup </label>
                            <div class="col-md-10">
                                <textarea class="form-control text-uppercase" placeholder="deskripsi grup"
                                    id="deskripsi_group" name="deskripsi_group"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>
                    </div>

                </form>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary " data-label="dataGrup"
                    id="btnSaveGrupEvent">Simpan</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>