<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets -->
<?= vite_asset(['js/appDashboard.js', 'js/dataPeserta.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">

        <h4 class="card-title">Peserta Event</h4>
        <p class="card-title-desc"></p>
        <!-- Nav tabs -->
        <ul class="nav nav-pills nav-justified" role="tablist">
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link active" data-bs-toggle="tab" href="#tabPeserta" role="tab" aria-selected="true">
                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                    <span class="d-none d-sm-block">Peserta Terdaftar</span>
                </a>
            </li>
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link" data-bs-toggle="tab" href="#tabKandidat" role="tab" aria-selected="false">
                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                    <span class="d-none d-sm-block">Kandidat Peserta</span>
                </a>
            </li>

        </ul>

        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="tabPeserta" role="tabpanel">

                <!-- start card peserta -->
                <div class="card card-peserta">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Peserta Event</h4>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Peserta Event', [
                            'buttons' => ['reload', 'add', 'bulkDelete', 'excel'],
                            'excel'   => ['import' => false, 'export' => true],
                            'scope'   => 'PesertaEvent',
                            'data'    => [
                                'table'        => 'pesertaEventTable',
                                'delete-url'   => 'events/data-peserta/bulk-delete',
                                'delete-one-url' => 'events/data-peserta/delete',
                                'import-url'   => 'events/data-peserta/import-excel',
                                'export-url'   => 'events/data-peserta/export-excel',

                            ],
                        ]) ?>
                        <div class="table-responsive">
                            <div class="py-2 ">
                                <div>
                                    <table width="100%" class="table table-hover" id="pesertaEventTable"
                                        data-source="table_source_data">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                                <th width="5%">#</th>
                                                <th width="10%">No. Registrasi</th>
                                                <th width="10%">Kode Event</th>
                                                <th width="10%">Email</th>
                                                <th width="10%">Nama</th>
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
                <!-- end card peserta -->
            </div>
            <div class="tab-pane" id="tabKandidat" role="tabpanel">
                <!-- start card kandidat -->
                <div class="card card-kandidat">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Kandidat Peserta</h4>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Kandidat Event', [
                            'buttons' => ['reload', 'add', 'bulkDelete', 'excel'],
                            'excel'   => ['import' => true, 'export' => true],
                            'scope'   => 'KandidatEvent',
                            'data'    => [
                                'table'        => 'kandidatEventTable',
                                'delete-url'   => 'events/data-kandidat/bulk-delete',
                                'delete-one-url' => 'events/data-kandidat/delete',

                            ]
                        ]) ?>
                        <div class="table-responsive">
                            <div class="py-2 ">
                                <div>
                                    <table width="100%" class="table table-hover" id="kandidatEventTable"
                                        data-source="table_source_data">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                                <th width="5%">#</th>
                                                <th width="10%">Kode Event</th>
                                                <th width="10%">Email</th>
                                                <th width="10%">Nama</th>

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
                <!-- end card kandidat -->
            </div>
        </div>
    </div>

    <!-- Modal Kandidat -->
    <div class="modal fade" id="kandidatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kandidat Peserta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form class="form" id="kandidatForm">

                        <div class="mb-3 event_id">
                            <label class="form-label">Pilih Event</label>
                            <select name="event_id" id="event_id" class="form-select" required>
                                <option value="">Pilih...</option>
                            </select>
                            <div class="help-block text-danger small"></div>
                        </div>
                        <div class="mb-3 event_id">
                            <label class="form-label">Pilih Grup Event</label>
                            <select name="data_event_groups_id" id="data_event_groups_id" class="form-select" required>
                                <option value="">Pilih...</option>
                            </select>
                            <div class="help-block text-danger small"></div>
                        </div>

                        <div class="mb-3 email">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                            <div class="help-block text-danger small"></div>
                        </div>

                        <div class="mb-3 nama">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                            <div class="help-block text-danger small"></div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" id="btnSaveKandidat">Simpan</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Import -->
    <div class="modal fade" id="importKandidatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Kandidat Peserta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="importKandidatForm">
                        <?= csrf_field() ?>
                        <div class="mb-3 event_id">
                            <label class="form-label">Pilih Event</label>
                            <select name="event_id" id="event_id" class="form-select" required>
                                <option value="">Pilih...</option>
                            </select>
                            <div class="help-block text-danger small"></div>
                        </div>

                        <div class="mb-3 event_id">
                            <label class="form-label">Pilih Grup Event</label>
                            <select name="data_event_groups_id" id="data_event_groups_id" class="form-select" required>
                                <option value="">Pilih...</option>
                            </select>
                            <div class="help-block text-danger small"></div>
                        </div>

                        <div class="mb-3 file">
                            <label class="form-label">File Excel (.xlsx/.xls/.csv)</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <div class="help-block text-danger small"></div>
                            <div class="form-text">Kolom: no., nama, email (header di baris pertama)</div>
                        </div>
                    </form>
                    <div class="alert alert-info mb-0">
                        Pastikan email valid. Sistem akan melewati duplikat untuk event terpilih.
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button class="btn btn-primary" id="btnImportKandidat">Import</button>
                </div>
            </div>
        </div>
    </div>

    <?= $this->endSection() ?>