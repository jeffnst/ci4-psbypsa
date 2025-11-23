<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
 <!-- Assets -->
     <?= vite_asset(['js/appDashboard.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
    <!-- start page title -->
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Log Pesan Whatsapp</h4>
            
        </div>
        <div class="card-body">
            <?= ui_table_head_btns('Log WA', [
                    'buttons' => ['reload','bulkDelete','excel'],
                    'excel'   => ['import'=>false,'export'=>true],
                    'scope'   => 'logWaActivity',
                    'data'    => [
                        'table'        => '#logWaActivityTable',
                        'delete-url'   =>'log/wa/bulk-delete',
                        'delete-one-url' => 'log/wa/delete',
                        'export-url'   => 'log/wa/export-excel',

                    ],
                    ]) ?>
            <div class="table-responsive">
                <div class="py-2 ">
                    <div>
                        <table width="100%" class="table table-hover" id="logWaActivityTable" data-source="table_source_data">
                            <thead>
                                <tr>
                                    <th style="width: 3%"><input type="checkbox" id="check-all"></th>
                                    <th width="5%">#</th>
                                    <th width="10%">Waktu</th>
                                    <th width="10%">Nama</th>
                                    <th width="10%">Aktivitas</th>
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