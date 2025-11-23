<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
 <!-- Assets -->
     <?= vite_asset(['js/appDashboard.js','js/userAccount.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
    <!-- start page title -->
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Akun Pengguna</h4>
            
        </div>
        <div class="card-body">
            <?= ui_table_head_btns('User Account', [
                    'buttons' => ['reload','add','bulkDelete','excel'],
                    'excel'   => ['import'=>true,'export'=>true],
                    'scope'   => 'userAccount',
                    'data'    => [
                        'table'             => '#userAccountTable',
                        'save-url'          => 'account/user/save',
                        'detail-url'        => 'account/user/detail',
                        'delete-url'        => 'account/user/bulk-delete',
                        'delete-one-url'    => 'account/user/delete',
                        'import-url'        => 'account/user/import-excel',
                        'export-url'        => 'account/user/export-excel',
                        
                    ],
                    ]) ?>
            <div  >
                <div class="py-2 ">
                    <div class="table-responsive">
                        <table width="100%" class="table table-hover w-100" id="userAccountTable" data-source="table_source_data">
                            <thead>
                                
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


<div class="modal  fade" id="userAccountModal">
	<div class="modal-dialog  modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-title" name="modal-title">Form Data Akun Pengguna</h5>
				 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">

				<form action="#" method="post" id="userAccountForm" name="form_data_akun" accept-charset="utf-8">
					<input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="uuid" id="uuid" value="">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  fullname">
                                <label for="fullname" class="col-md-4 col-form-label">Nama Lengkap </label>
                                <div class="col-md-8">
                                    <input class="form-control text-uppercase" type="text" placeholder="nama lengkap" id="fullname" name="fullname">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row email  ">
                                <label for="email" class="col-md-4 col-form-label">Email </label>
                                <div class="col-md-8">
                                    <input class="form-control text-lowercase" type="text" placeholder="user@email" id="email" name="email">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  password">
                                <label for="password" class="col-md-4 col-form-label">Password </label>
                                <div class="col-md-8">
                                    <input class="form-control " type="password" id="password" name="password">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row repassword  ">
                                <label for="repassword" class="col-md-4 col-form-label">ulangi-password </label>
                                <div class="col-md-8">
                                    <input class="form-control " type="password"  id="repassword" name="repassword">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 row  level">
                                <label for="level" class="col-md-4 col-form-label" >Level</label>
                                <div class="col-md-8">
                                    <select name="level" class="form-control" id="level">
                                        <option value="">--PILIH--</option>
                                        <option value="superadmin">SuperAdmin</option>
                                        <option value="manager">Manager</option>
                                        <option value="staffadmin">Staff Admin</option>
                                        <option value="psikolog">Psikolog</option>
                                        <option value="tester">Tester</option>
                                        <option value="viewer">Viewer</option>

                                    </select>
								<span class="help-block"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 row status_user  ">
                                <label for="status_user" class="col-md-4 col-form-label">Aktif </label>
                                <div class="col-md-8">
                                    <select name="status_user" class="form-control" id="status_user">
                                        <option value="">--PILIH--</option>
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Non-Aktif</option>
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
				<button type="button" class="btn btn-primary SaveBtn" data-label="userAccount" id="btnSave">Simpan</button>
			</div>
		</div>
	</div>
</div>

<?= $this->endSection() ?>