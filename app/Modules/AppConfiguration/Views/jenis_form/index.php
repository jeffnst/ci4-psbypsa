<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
<?= vite_asset(['js/appDashboard.js','js/jenisForm.js']) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>


<div class="card">
    <div class="card-body">

        <h4 class="card-title">Konfigurasi Jenis Form</h4>
        <p class="card-title-desc"></p>

        <!-- Nav tabs -->
        <ul class="nav nav-pills nav-justified" role="tablist">
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link active" data-bs-toggle="tab" href="#tabJenisForm" role="tab" aria-selected="true">
                    <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                    <span class="d-none d-sm-block">Jenis Form</span>
                </a>
            </li>
            <li class="nav-item waves-effect waves-light">
                <a class="nav-link" data-bs-toggle="tab" href="#tabDetailForm" role="tab" aria-selected="false">
                    <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                    <span class="d-none d-sm-block">Detail Form</span>
                </a>
            </li>

        </ul>

        <!-- Tab panes -->
        <div class="tab-content p-3 text-muted">
            <div class="tab-pane active" id="tabJenisForm" role="tabpanel">

                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>Form Templates</strong>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Templates', [
                    'buttons' => ['reload','add'],
                    'excel'   => ['import'=>false,'export'=>false],
                    'scope'   => 'templates',
                    'data'    => [
                        'table'           => 'templatesTable',
                        'delete-url'      => 'konfigurasi/jenisform/template/delete',
                        'delete-one-url'  => 'konfigurasi/jenisform/template/delete',
                    ],
                    ]) ?>
                        <table class="table table-sm mt-2" id="templatesTable">
                            <thead>

                            </thead>
                            <tbody>
                                <!-- ajax -->
                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
            <div class="tab-pane" id="tabDetailForm" role="tabpanel">


                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong>Form Packages</strong>

                    </div>
                    <div class="card-body">
                        <?= ui_table_head_btns('Packages', [
                    'buttons' => ['reload','add'],
                    'excel'   => ['import'=>false,'export'=>false],
                    'scope'   => 'packages',
                    'data'    => [
                        'table'        => 'packagesTable',
                        'delete-url'   =>'konfigurasi/jenisform/package/delete',
                        'delete-one-url' => 'konfigurasi/jenisform/package/delete',
                    ],
                    ]) ?>

                        <table class="table table-sm mt-2" id="packagesTable">
                            <thead>

                            </thead>
                            <tbody>
                                <!-- ajax -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal data event -->
<div class="modal  fade" id="templatesModal">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title" name="modal-title">Pengaturan Template</h5>
                <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="templatesForm" name="templatesForm" accept-charset="utf-8">
                    <input type="hidden" name="id" id="id" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  code">
                                <label for="code" class="col-md-4 col-form-label">Kode Template </label>
                                <div class="col-md-8">
                                    <input class="form-control text-uppercase" type="text" placeholder="kode template"
                                        id="code" name="code">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row name  ">
                                <label for="name" class="col-md-4 col-form-label">Nama Template </label>
                                <div class="col-md-8">
                                    <input class="form-control " type="text" placeholder="nama template" id="name"
                                        name="name">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3 row is_active">
                                <label for="is_active" class="col-md-4 col-form-label">Status </label>
                                <div class="col-md-8">
                                    <select class="form-control " id="is_active" name="is_active">
                                        <option value="">Pilih Status...</option>
                                        <option value="0"> Non-Aktif </option>
                                        <option value="1"> Aktif </option>
                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3 row view_path">
                                <label for="view_path" class="col-md-2 col-form-label">Path template </label>
                                <div class="col-md-10">
                                    <input class="form-control " type="text" id="view_path" name="view_path">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3 row description_templates">
                            <label for="description_templates" class="col-md-2 col-form-label">Deskripsi Template
                            </label>
                            <div class="col-md-10">
                                <textarea class="form-control summernote" placeholder="deskripsi template"
                                    id="description_templates" name="description_templates"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary SaveBtn" data-label="templates"
                    id="btnSaveTemplates">Simpan</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="packagesModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pengaturan Detail Form (Package)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="packagesForm" name="packagesForm" accept-charset="utf-8">
                    <input type="hidden" name="id" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row code">
                                <label for="code" class="col-md-4 col-form-label">Kode Package</label>
                                <div class="col-md-8">
                                    <input class="form-control text-uppercase" type="text" placeholder="kode package"
                                        name="code">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row name">
                                <label for="name" class="col-md-4 col-form-label">Nama Package</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" placeholder="nama package" name="name">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row template_id">
                                <label for="template_id" class="col-md-4 col-form-label">Pilih Template</label>
                                <div class="col-md-8">
                                    <select class="form-select" name="template_id">
                                        <option value="">Pilih...</option>

                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 row version">
                                <label for="version" class="col-md-4 col-form-label">Versi</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="number" value="1" name="version" id="version">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 row is_locked">
                                <label for="is_locked" class="col-md-4 col-form-label">Kunci</label>
                                <div class="col-md-8">
                                    <select class="form-select" name="is_locked">
                                        <option value="0">Terbuka</option>
                                        <option value="1">Terkunci</option>
                                    </select>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row schema_json">
                                <label for="schema_json" class="col-md-12 col-form-label">Schema JSON</label>
                                <div class="col-md-12">
                                    <textarea class="form-control" rows="8" name="schema_json" value="{}"
                                        placeholder='{ "fields": [...] }'></textarea>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row ui_config_json">
                                <label for="ui_config_json" class="col-md-12 col-form-label">UI Config JSON</label>
                                <div class="col-md-12">
                                    <textarea class="form-control" rows="8" name="ui_config_json" value="{}"
                                        placeholder='{ "layout": [...] }'></textarea>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="btnSavePackages">Simpan</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal sederhana untuk preview -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <strong class="modal-title">Preview</strong>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="previewBody">
                <!-- iframe/fragment -->
            </div>
        </div>
    </div>
</div>



<?= $this->endSection() ?>