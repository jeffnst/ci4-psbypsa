<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets -->
<?= vite_asset(['js/appDashboard.js', 'js/pesanEmail.js']) ?>

<?= $this->endSection() ?>


<?= $this->section('content') ?>
<!-- start page title -->

<div class="card">
    <div class="card-body">

        <h4 class="card-title">Pesan Email</h4>
        <p class="card-title-desc"></p>

        <!-- Nav tabs -->
        <ul class="nav nav-pills nav-justified" role="tablist">
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link active" data-bs-toggle="tab" href="#tabDaftarEmail" role="tab" aria-selected="true">
                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                    <span class="d-none d-sm-block">Email Terkirim</span>
                </a>
            </li>
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link" data-bs-toggle="tab" href="#tabTemplateEmail" role="tab" aria-selected="false">
                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                    <span class="d-none d-sm-block">Template Email</span>
                </a>
            </li>

        </ul>

        <!-- Tab panes -->
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="tabDaftarEmail" role="tabpanel">

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Email</h4>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Daftar Email', [
                            'buttons' => ['reload', 'add', 'bulkDelete', 'excel'],
                            'excel'   => ['import' => true, 'export' => true],
                            'scope'   => 'DaftarEmail',
                            'data'    => [
                                'table'        => 'daftarEmailTable',
                                'delete-url'   => 'pesan/daftar-email/bulk-delete',
                                'delete-one-url' => 'pesan/daftar-email/delete',
                                'import-url'   => 'pesan/daftar-email/import-excel',
                                'export-url'   => 'pesan/daftar-email/export-excel',
                            ],
                        ]) ?>
                        <div class="table-responsive">
                            <div class="py-2 ">
                                <div>
                                    <table width="100%" class="table table-hover" id="daftarEmailTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                                <th width="5%">#</th>
                                                <th width="10%">Penerima</th>
                                                <th width="10%">Judul Email</th>
                                                <th width="10%">Isi</th>
                                                <th width="10%">Tag</th>
                                                <th width="10%">Status</th>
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

            <div class="tab-pane " id="tabTemplateEmail" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Template Email</h4>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Template Email', [
                            'buttons' => ['reload', 'add', 'bulkDelete'],
                            'excel'   => ['import' => false, 'export' => true],
                            'scope'   => 'TemplateEmail',
                            'data'    => [
                                'table'        => 'templateEmailTable',
                                'delete-url'   => 'pesan/template-email/bulk-delete',
                                'delete-one-url' => 'pesan/template-email/delete',


                            ],
                        ]) ?>
                        <div class="table-responsive">
                            <div class="py-2 ">
                                <div>
                                    <table width="100%" class="table table-hover" id="templateEmailTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                                <th width="5%">#</th>
                                                <th width="10%">Kode Template</th>
                                                <th width="10%">Nama Template</th>
                                                <th width="10%">Isi</th>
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
<div class="modal  fade" id="daftarEmailModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Email</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="#" method="post" id="daftarEmailForm" name="daftarEmailForm" accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row date_range">
                                <label for="scheduled_at" class="col-md-4 col-form-label">Jadwal Kirim</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" id="scheduled_at" name="scheduled_at"
                                        placeholder="Pilih tanggal & jam">
                                    <input type="hidden" id="start_scheduled_at" name="start_scheduled_at">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row date_range">
                                <label for="scheduled_at" class="col-md-4 col-form-label">Pilih Template</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="template_id" name="template_id">
                                        <option value="">Pilih Template</option>
                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row date_range">
                                <label for="scheduled_at" class="col-md-4 col-form-label">Pilih Sumber Data</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="sumber_data" name="sumber_data">
                                        <option value="manual">Manual</option>
                                        <option value="excel">Excel</option>
                                        <option value="database">Basis Data</option>
                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="data_excel" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3 row date_range">
                                    <label for="scheduled_at" class="col-md-4 col-form-label">Pilih Data</label>
                                    <div class="col-md-8">
                                        <input type="file" class="form-control" id="file_excel" name="file_excel">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div id="data_database" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3 row date_range">
                                    <label for="scheduled_at" class="col-md-4 col-form-label">Pilih Data</label>
                                    <div class="col-md-8">
                                        <select class="form-control" id="data_internal" name="data_internal">
                                            <option value="kandidat">Data Kandidat</option>
                                            <option value="peserta">Data Peserta</option>
                                            <option value="jadwal_wawancara">Data Jadwal Wawancara</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3 row event_id">
                                    <label for="event_id" class="col-md-4 col-form-label">Pilih Event</label>
                                    <div class="col-md-8">
                                        <select class="form-control" id="event_id" name="event_id">
                                            <option value="">Pilih Event</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3 row group_event_id">
                                    <label for="group_event_id" class="col-md-4 col-form-label">Pilih Grup Event</label>
                                    <div class="col-md-8">
                                        <select class="form-control" id="group_event_id" name="group_event_id">
                                            <option value="">Pilih Grup Event</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div id="data_variabel" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3 row variabel">
                                    <label for="variabel" class="col-md-4 col-form-label">Variabel</label>
                                    <div class="col-md-8">
                                        <textarea class="form-control" id="variabel" name="variabel"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>







                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3 row  recipient_email">
                                <label for="recipient_email" class="col-md-2 col-form-label">Kepada </label>
                                <div class="col-md-10">
                                    <input class="form-control " type="text" placeholder="penerima email"
                                        id="recipient_email" name="recipient_email">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3 row  subject">
                                <label for="subject" class="col-md-2 col-form-label">Judul Email </label>
                                <div class="col-md-10">
                                    <input class="form-control " type="text" placeholder="judul email"
                                        id="subject" name="subject">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="col-md-12">
                        <div class="mb-3 row body_html">
                            <label for="body_html" class="col-md-2 col-form-label">Isi Email </label>
                            <div class="col-md-10">
                                <textarea class="form-control summernote" placeholder="Isi email"
                                    id="body_html" name="body_html"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  tags_json">
                                <label for="tags_json" class="col-md-4 col-form-label">Tag Email </label>
                                <div class="col-md-8">
                                    <input class="form-control " type="text" placeholder="tandai email dengan #tag_email"
                                        id="tags_json" name="tags_json">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>

                </form>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary SaveBtn" data-label="dataEmail"
                    id="btnSaveEmail">Simpan</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal template email -->
<div class="modal  fade" id="templateEmailModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Form Template Email</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="#" method="post" id="templateEmailForm" name="templateEmailForm" accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="uuid" id="uuid" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row kode_template">
                                <label for="kode_template" class="col-md-4 col-form-label">Kode Template </label>
                                <div class="col-md-8">
                                    <input class="form-control" id="kode_template" name="kode_template">

                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  kode_template">
                                <label for="nama_template" class="col-md-4 col-form-label">Nama Template </label>
                                <div class="col-md-8">
                                    <input class="form-control " type="text" placeholder="nama Template"
                                        id="nama_template" name="nama_template">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                        </div>
                    </div>


                    <div class="col-md-12">
                        <div class="mb-3 row body_template">
                            <label for="body_template" class="col-md-2 col-form-label ">Isi Template </label>
                            <div class="col-md-10">
                                <textarea class="form-control summernote  " placeholder="Isi template"
                                    id="body_template" name="body_template"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>
                    </div>

                </form>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary " data-label="dataTemplateEmail"
                    id="btnSaveTemplateEmail">Simpan</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>