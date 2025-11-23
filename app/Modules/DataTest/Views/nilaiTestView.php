<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
 <!-- Assets -->
     <?= vite_asset(['js/appDashboard.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
    <!-- start page title -->
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Nilai Test</h4>

        </div>
        <div class="card-body">
            <?= ui_table_head_btns('Data Nilai Test', [
                    'buttons' => ['reload','add','bulkDelete','excel'],
                    'excel'   => ['import'=>false,'export'=>true],
                    'scope'   => 'NilaiTest',
                    'data'    => [
                        'table'        => '#nilaiTestTable',
                        'delete-url'   =>'datatest/nilai-test/bulk-delete',
                        'delete-one-url' => 'datatest/nilai-test/delete',
                        'import-url'   => 'datatest/nilai-test/import-excel',
                        'export-url'   => 'datatest/nilai-test/export-excel',

                    ],
                    ]) ?>
            <div class="table-responsive">
                <div class="py-2 ">
                    <div>
                        <table width="100%" class="table table-hover" id="nilaiTestTable" data-source="table_source_data">
                            <thead>
                                <tr>
                                    <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                    <th width="5%">#</th>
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

<?= $this->endSection() ?>