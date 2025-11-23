<?php

    if(isset($layout) && $layout != null){
        echo $this->extend('layouts/'.$layout);
    } else {
        echo $this->extend('layouts/main_member_dashboard');
    }
?>

<?= $this->section('assets') ?>
<?= vite_asset(['js/appDashboard.js']) ?>
<?php
        if (isset($preview) && $preview == true) {   
            echo vite_asset(['js/forms/formBiodata5_preview.js']);     
        }else{
            echo vite_asset(['js/forms/formBiodata5.js']);
        }
 
 ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

<div class="card mb-3">
    <div class="alert alert-info mb-0 d-none" id="mainAlert">
        <h5>Batas Pengisian formulir hingga: </h5>
    </div>
</div>


<div class="card">
    <div class="card-header">
        <h4>Form Biodata</h4>
        <p>No.Registrasi#: <?= isset($registration_code) ? $registration_code : ''; ?> </p>
        <input type='hidden' id='registration_id' value='<?= isset($registration_id) ? $registration_id : ''; ?>'>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-3">
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <a class="nav-link mb-2 active" id="datadiri-tab" data-bs-toggle="pill" href="#datadiri"
                                role="tab" aria-controls="datadiri" aria-selected="true"><i class="fas fa-user"></i>
                                Data Diri</a>
                            <a class="nav-link mb-2" id="rpendidikan-tab" data-bs-toggle="pill" href="#rpendidikan"
                                role="tab" aria-controls="rpendidikan" aria-selected="false"><i class="fas fa-list"></i>
                                Riwayat Pendidikan</a>
                            <a class="nav-link mb-2" id="rpelatihan-tab" data-bs-toggle="pill" href="#rpelatihan"
                                role="tab" aria-controls="rpelatihan" aria-selected="false"><i class="fas fa-tools"></i>
                                Riwayat Pelatihan</a>
                            <a class="nav-link mb-2" id="rpekerjaan-tab" data-bs-toggle="pill" href="#rpekerjaan"
                                role="tab" aria-controls="rpekerjaan" aria-selected="false"><i
                                    class="fas fa-briefcase"></i> Pengalaman kerja</a>
                            <a class="nav-link" id="organisasi-tab" data-bs-toggle="pill" href="#organisasi" role="tab"
                                aria-controls="organisasi" aria-selected="false"><i class="far fa-address-card"></i>
                                Kegiatan Lainnya</a>
                        </div>
                    </div>

                    <div class="col-9">
                        <div class="tab-content">

                            <div class="tab-pane active" id="datadiri" role="tabpanel">
                                <div class="row">
                                    <form class="form-horizontal" method="post" id="form_data_biodata"
                                        enctype='multipart/form-data' action="#">
                                        <div name="timeLimit"> </div>
                                        <span class="help-block text-danger"></span>

                                        <div class="col-12">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />

                                            <div class="col-12 alert alert-secondary">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="text-center">
                                                            <img src="<?php echo base_url('assets/images/no_foto.png'); ?>"
                                                                class="rounded py-2 img-thumbnail" id="imgUser" alt=""
                                                                width="150px">
                                                        </div>
                                                        <div class="form-group mb-3 row">
                                                            <label class="col-md-3 col-form-label" for="text-input">Foto
                                                                Terbaru</label>
                                                            <div class="col-md-9">
                                                                <input class="form-control" id="foto" type="file"
                                                                    name="foto" />
                                                                <span class="help-block text-danger"></span>
                                                                <span>*File Foto .jpg, max 1 MB</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Nama</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="nama" type="text" name="nama" />
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Jenis
                                                    Kelamin</label>
                                                <div class="col-md-9">
                                                    <select class="form-control" id="gender" name="gender">
                                                        <option value="">-pilih-</option>
                                                        <option value="L">Laki-laki</option>
                                                        <option value="P">Perempuan</option>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Tempat
                                                    Lahir</label>
                                                <div class="col-md-3">
                                                    <input class="form-control" id="pob" type="text" name="pob" />
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                                <label class="col-md-2 col-form-label" for="text-input">Tgl.
                                                    Lahir</label>
                                                <div class="col-md-4">
                                                    <input class="form-control" id="dob" type="date" name="dob" />
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Nomor
                                                    Whatsapp</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="no_whatsapp" type="text"
                                                        name="no_whatsapp" />
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Alamat
                                                    Rumah</label>
                                                <div class="col-md-9">
                                                    <textarea class="form-control" id="alamat_tinggal" type="text"
                                                        name="alamat_tinggal"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Agama</label>
                                                <div class="col-md-9">
                                                    <select class="form-control" id="agama" name="agama">
                                                        <option value="">--pilih--</option>
                                                        <option value="islam">Islam</option>
                                                        <option value="protestan">Protestan</option>
                                                        <option value="katolik">Katolik</option>
                                                        <option value="hindu">Hindu</option>
                                                        <option value="budha">Budha</option>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Suku
                                                    Bangsa</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="suku" type="text" name="suku" />
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Pendidikan
                                                    Terakhir</label>
                                                <div class="col-md-9">
                                                    <select class="form-control" id="pendidikan" type="text"
                                                        name="pendidikan">
                                                        <option value="">--pilih--</option>
                                                        <option value="SD">SD</option>
                                                        <option value="SLP">SLP</option>
                                                        <option value="SLA">SLA</option>
                                                        <option value="D1">D1</option>
                                                        <option value="D2">D2</option>
                                                        <option value="D3">D3</option>
                                                        <option value="D4">D4</option>

                                                        <option value="S1">Strata 1</option>
                                                        <option value="S2">Strata 2</option>
                                                        <option value="S3">Strata 3</option>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Status
                                                    Perkawinan</label>
                                                <div class="col-md-9">
                                                    <select class="form-control" id="marital" type="text"
                                                        name="marital">
                                                        <option value="">-pilih-</option>
                                                        <option value="belum_kawin">Belum Kawin </option>
                                                        <option value="kawin">Kawin</option>
                                                        <option value="cerai_hidup">Cerai Hidup</option>
                                                        <option value="cerai_mati">Cerai Mati</option>
                                                    </select>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Tahun
                                                    Menikah</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="marital_year" type="number"
                                                        min="1950" name="marital_year" max="2100">
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Jumlah
                                                    Anak</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="jumlah_anak" type="number" min="0"
                                                        name="jumlah_anak" max="30">
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="alert-info p-3 rounded">
                                        <div class="form-group row">
                                            <div class="col-md-12 col-form-label">
                                                <div class="mb-3 form-check">
                                                    <input class_awal="form-control ml-2" class="form-check-input"
                                                        type="checkbox" name="valid_agreement" id="valid_agreement"
                                                        value="1">
                                                    <label class="form-check-label" for="valid_agreement"> Saya
                                                        bersedia menjamin bahwa semua yang saya tulis di Formulir Data
                                                        Diri beserta dokumen pendukung ini adalah benar. Saya memahami
                                                        bahwa adanya informasi yang tidak benar didalam formulir
                                                        ataupun dokumen pendukungnya, merupakan bukti yang memadai
                                                        untuk pembatalan keikutsertaan dalam kegiatan psikotes</label>
                                                    <span class="help-block text-danger font-weight-bold"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert-info p-3 rounded mt-2">
                                        <div class="form-group row">
                                            <label class="col-md-11 col-form-label">Saya mengizinkan data-data yang
                                                saya berikan dalam tes psikologi ini digunakan lebih lanjut untuk
                                                keperluan penelitian
                                                <div class="mb-3">
                                                    <input class="form-check-input" type="radio" name="inform_concern"
                                                        id="inform_concern1" value="1"> Ya
                                                    <input class="form-check-input" type="radio" name="inform_concern"
                                                        id="inform_concern0" value="0"> Tidak
                                                    <span id="inform" class="help-block text-danger"></span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 py-4">
                                            <button type="button" id="btnSaveDataDiri"
                                                class="SaveBtn btn btn-primary float-end" data-label="data_biodata"
                                                data-tipe="forms">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="rpendidikan" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p><strong>DATA PENDIDIKAN DAN KETERAMPILAN</strong></p>
                                        <label class="col-md-3 col-form-label" for="text-input">1. Pendidikan
                                            Formal</label>
                                        <div id="tpendidikan" class="" style="overflow-x: auto; margin: 5px;">
                                            <div class="py-2">
                                                <?= ui_table_head_btns('Data Pendidikan', [
                                                  'buttons' => ['reload','add'],
                                                  'excel'   => ['import'=>false,'export'=>false],
                                                  'scope'   => 'dataPendidikan',
                                                  'data'    => [
                                                      'table'        => 'table_data_pendidikan',
                                                      'delete-url'   =>'',
                                                      'delete-one-url' => '',
                                                  ],
                                                ]); ?>
                                            </div>
                                            <table id="tabel_data_pendidikan"
                                                class="table tableData table-striped table-bordered" cellspacing="0"
                                                width="100%" data-source="table_data_pendidikan"
                                                data-label="data_pendidikan">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%">No.</th>
                                                        <th style="">Jenis Institusi</th>
                                                        <th style="">Nama Institusi</th>
                                                        <th style="">Tempat (kota)</th>
                                                        <th style="">Tahun Lulus</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="rpelatihan" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p><strong>DATA PELATIHAN, KURSUS, DAN WORKSHOP</strong></p>
                                        <label class="col-md-12 col-form-label" for="text-input"> Pelatihan, kursus,
                                            workshop yang pernah diikuti</label>
                                        <div id="tpelatihan" class="" style="overflow-x: auto; margin: 5px;">
                                            <div class="py-2">
                                                <?= ui_table_head_btns('Data Pelatihan', [
                                                  'buttons' => ['reload','add'],
                                                  'excel'   => ['import'=>false,'export'=>false],
                                                  'scope'   => 'dataPelatihan',
                                                  'data'    => [
                                                      'table'        => 'table_data_pelatihan',
                                                      'delete-url'   =>'',
                                                      'delete-one-url' => '',
                                                  ],
                                                ]); ?>
                                            </div>
                                            <table id="tabel_data_pelatihan"
                                                class="table tableData table-striped table-bordered" cellspacing="0"
                                                width="100%" data-source="table_data_pelatihan"
                                                data-label="data_pelatihan">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%">No.</th>
                                                        <th>Nama Kegiatan</th>
                                                        <th style="">Nama Institusi/Instansi</th>
                                                        <th style="">Tempat (kota)</th>
                                                        <th style="">Tahun Kegiatan</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="organisasi" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p>1. Aktivitas Pengalaman Organisasi</p>
                                        <div id="torgansasi" class="" style="overflow-x: auto; margin: 5px;">
                                            <div class="py-2">
                                                <?= ui_table_head_btns('Data Organisasi', [
                                                  'buttons' => ['reload','add'],
                                                  'excel'   => ['import'=>false,'export'=>false],
                                                  'scope'   => 'dataOrganisasi',
                                                  'data'    => [
                                                      'table'        => 'table_data_organisasi',
                                                      'delete-url'   =>'',
                                                      'delete-one-url' => '',
                                                  ],
                                                ]); ?>
                                            </div>
                                            <table id="tabel_data_organisasi"
                                                class="table tableData table-striped table-bordered" cellspacing="0"
                                                width="100%" data-source="table_data_organisasi"
                                                data-label="data_organisasi">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%">No.</th>
                                                        <th style="">Nama Organisasi</th>
                                                        <th style="">Jenis Organisasi</th>
                                                        <th style="">Jabatan</th>
                                                        <th style="">Tahun</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="rpekerjaan" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p>Sebutkan Pengalaman kerja Anda </p>
                                        <div id="tpekerjaan" class="" style="overflow-x: auto; margin: 5px;">
                                            <div class="py-2">
                                                <?= ui_table_head_btns('Data Pekerjaan', [
                                                  'buttons' => ['reload','add'],
                                                  'excel'   => ['import'=>false,'export'=>false],
                                                  'scope'   => 'dataPekerjaan',
                                                  'data'    => [
                                                      'table'        => 'table_data_pekerjaan',
                                                      'delete-url'   =>'',
                                                      'delete-one-url' => '',
                                                  ],
                                                ]); ?>
                                            </div>
                                            <table id="tabel_data_pekerjaan"
                                                class="table tableData table-striped table-bordered" cellspacing="0"
                                                width="100%" data-source="table_data_pekerjaan"
                                                data-label="data_pekerjaan">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%">No.</th>
                                                        <th style="">Nama Instansi</th>
                                                        <th style="">Alamat Instansi</th>
                                                        <th style="">Jabatan</th>
                                                        <th style="">Dari Tahun</th>
                                                        <th style="">Sampai Tahun</th>
                                                        <th style="">Gaji & Tunjangan (Rp)</th>
                                                        <th style="">Alasan Berhenti</th>
                                                        <th>Aksi</th>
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
    </div>
</div>


<div class="modal fade " id="modal_data_pendidikan" tabindex="-1" role="dialog" aria-labelledby="modalFormPendidikan"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFormPendidikan">Data Pendidikan Formal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <form class="form-horizontal" method="post" id="form_data_pendidikan" enctype='multipart/form-data'
                    action="#">
                    <div name="timeLimit"> </div>
                    <span class="help-block text-danger"></span>
                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                    <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Jenis Institusi</label>
                        <div class="col-md-9">
                            <select class="form-control" id="jenjang" type="text" name="jenjang">
                                <option value="SD">SD</option>
                                <option value="SLP">SLP</option>
                                <option value="SLA">SLA</option>
                                <option value="Universitas">Unversitas</option>
                                <option value="Pasca">Pasca Sarjana</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Nama Institusi</label>
                        <div class="col-md-9">
                            <input class="form-control" id="nama_institusi" type="text" name="nama_institusi"
                                value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Kota</label>
                        <div class="col-md-3">
                            <input class="form-control" id="kota" type="text" name="kota" />
                            <span class="help-block text-danger"></span>
                        </div>
                        <label class="col-md-2 col-form-label" for="text-input">Tahun Lulus</label>
                        <div class="col-md-4">
                            <input class="form-control" id="tahun" type="number" min="1950" max="2100" name="tahun" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSavePendidikan" class="SaveBtn btn btn-primary"
                    data-label="data_pendidikan" data-tipe="collections">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade " id="modal_data_pelatihan" tabindex="-1" role="dialog" aria-labelledby="modalFormPelatihan"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFormPelatihan">Data Kursus, Pelatihan, dan Workshop</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <form class="form-horizontal" method="post" id="form_data_pelatihan" enctype='multipart/form-data'
                    action="#">
                    <div name="timeLimit"> </div>
                    <span class="help-block text-danger"></span>
                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                    <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Nama Kegiatan</label>
                        <div class="col-md-9">
                            <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Nama Institusi</label>
                        <div class="col-md-9">
                            <input class="form-control" id="nama_institusi" type="text" name="nama_institusi"
                                value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Kota</label>
                        <div class="col-md-3">
                            <input class="form-control" id="kota" type="text" name="kota" />
                            <span class="help-block text-danger"></span>
                        </div>
                        <label class="col-md-2 col-form-label" for="text-input">Tahun</label>
                        <div class="col-md-4">
                            <input class="form-control" id="tahun" type="number" min="1950" max="2100" name="tahun" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Biaya</label>
                        <div class="col-md-9">
                            <select class="form-control" id="biaya" type="text" name="biaya">
                                <option value="">--pilih--</option>
                                <option value="biaya_sendiri">Biaya Sendiri</option>
                                <option value="diutus_instansi">Diutus Instansi</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSavePelatihan" class="SaveBtn btn btn-primary" data-label="data_pelatihan"
                    data-tipe="collections">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade " id="modal_data_organisasi" tabindex="-1" role="dialog" aria-labelledby="modalFormOrganisasi"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFormOrganisasi"> Data Pengalaman Organisasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <form class="form-horizontal" method="post" id="form_data_organisasi" enctype='multipart/form-data'
                    action="#">
                    <div name="timeLimit"> </div>
                    <span class="help-block text-danger"></span>
                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                    <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Nama Organisasi</label>
                        <div class="col-md-9">
                            <input class="form-control" id="nama_organisasi" type="text" name="nama_organisasi"
                                value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Jenis Organisasi</label>
                        <div class="col-md-9">
                            <input class="form-control" id="jenis_organisasi" type="text" name="jenis_organisasi"
                                value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Jabatan</label>
                        <div class="col-md-9">
                            <input class="form-control" id="jabatan" type="text" name="jabatan" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Tahun</label>
                        <div class="col-md-4">
                            <input class="form-control" id="tahun" type="number" max="2100" min="1950" name="tahun" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSaveOrganisasi" class="SaveBtn btn btn-primary"
                    data-label="data_organisasi" data-tipe="collections">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade " id="modal_data_pekerjaan" tabindex="-1" role="dialog" aria-labelledby="modalFormPekerjaan"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFormPekerjaan"> Data Pengalaman Kerja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <form class="form-horizontal" method="post" id="form_data_pekerjaan" enctype='multipart/form-data'
                    action="#">
                    <div name="timeLimit"> </div>
                    <span class="help-block text-danger"></span>
                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                    <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Nama Instansi</label>
                        <div class="col-md-9">
                            <input class="form-control" id="instansi" type="text" name="instansi" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Alamat Instansi</label>
                        <div class="col-md-9">
                            <input class="form-control" id="alamat_instansi" type="text" name="alamat_instansi"
                                value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Penugasan / Jabatan</label>
                        <div class="col-md-9">
                            <input class="form-control" id="jabatan" type="text" name="jabatan" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Gaji & Tunjangan
                            (Rp.)</label>
                        <div class="col-md-9">
                            <input class="form-control" id="gaji" type="text" name="gaji" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-2 col-form-label" for="text-input"> Masa Kerja :</label>
                        <label class="col-md-2 col-form-label" for="text-input">Masuk</label>
                        <div class="col-md-3">
                            <input class="form-control" id="tgl_masuk" type="date" name="tgl_masuk" />
                            <span class="help-block text-danger"></span>
                        </div>
                        <label class="col-md-2 col-form-label" for="text-input">Keluar</label>
                        <div class="col-md-3">
                            <input class="form-control" id="tgl_keluar" type="date" name="tgl_keluar" />
                            <span class="help-block text-danger"></span>
                            <span> Kosongkan jika masih bekerja pada instansi ini </span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Alasan Berhenti</label>
                        <div class="col-md-9">
                            <textarea class="form-control" id="alasan_berhenti" type="text"
                                name="alasan_berhenti"></textarea>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSavePekerjaan" class="SaveBtn btn btn-primary" data-label="data_pekerjaan"
                    data-tipe="collections">Simpan</button>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection() ?>