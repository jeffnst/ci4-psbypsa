<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
 <!-- Assets -->
     <?= vite_asset(['js/appDashboard.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
    <!-- start page title -->
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Laporan Event</h4>
            
        </div>
        <div class="card-body">
            <?= ui_table_head_btns('Laporan Event', [
                    'buttons' => ['reload','add','bulkDelete','excel'],
                    'excel'   => ['import'=>false,'export'=>true],
                    'scope'   => 'LaporanEvent',
                    'data'    => [
                        'table'        => '#laporanEventTable',
                        'delete-url'   =>'events/laporan-hasil/bulk-delete',
                        'delete-one-url' => 'events/laporan-hasil/delete',
                        'import-url'   => 'events/laporan-hasil/import-excel',
                        'export-url'   => 'events/laporan-hasil/export-excel',

                    ],
                    ]) ?>
            <div class="table-responsive">
                <div class="py-2 ">
                    <div>
                        <table width="100%" class="table table-hover" id="laporanEventTable" data-source="table_source_data">
                            <thead>
                                <tr>
                                    <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                    <th width="5%">#</th>
                                    <th width="10%">Waktu</th>
                                    <th width="10%">Kode Event</th>
                                    <th width="10%">Jenis Event</th>
                                    <th width="10%">Laporan</th>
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