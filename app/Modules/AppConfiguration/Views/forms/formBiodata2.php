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
            echo vite_asset(['js/forms/formBiodata2_preview.js']);     
        }else{
            echo vite_asset(['js/forms/formBiodata2.js']);
        }
 
 
 
 ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- biodata2 +dsd3 -->
<div class="card mb-3">
    <div class="alert alert-info mb-0 d-none" id="mainAlert">
        <h5>Batas Pengisian formulir hingga: </h5>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Formulir Peserta</h4>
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
                                role="tab" aria-controls="datadiri" aria-selected="true">Data Diri</a>

                            <a class="nav-link mb-2" id="rpendidikan-tab" data-bs-toggle="pill" href="#rpendidikan"
                                role="tab" aria-controls="rpendidikan" aria-selected="false">Riwayat Pendidikan</a>

                            <a class="nav-link mb-2" id="rpekerjaan-tab" data-bs-toggle="pill" href="#rpekerjaan"
                                role="tab" aria-controls="rpekerjaan" aria-selected="false">Pengalaman kerja</a>

                            <a class="nav-link mb-2" id="organisasi-tab" data-bs-toggle="pill" href="#organisasi"
                                role="tab" aria-controls="organisasi" aria-selected="false">Kegiatan Lainnya</a>

                            <a class="nav-link" id="deskripsi_diri-tab" data-bs-toggle="pill" href="#deskripsi_diri"
                                role="tab" aria-controls="deskripsi_diri" aria-selected="false">Inventori Diri</a>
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
                                                <div class="mb-3">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="valid_agreement" id="valid_agreement" value="1">
                                                    <label class="form-check-label" for="valid_agreement"> Saya
                                                        bersedia menjamin bahwa semua yang saya tulis di Formulir
                                                        Data
                                                        Diri beserta dokumen pendukung ini adalah benar. Saya
                                                        memahami
                                                        bahwa adanya informasi yang tidak benar didalam formulir
                                                        ataupun dokumen pendukungnya, merupakan bukti yang memadai
                                                        untuk pembatalan keikutsertaan dalam kegiatan
                                                        psikotes</label>
                                                    <span
                                                        class="help-block text-danger col-11 offset-1 font-weight-bold"></span>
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

                                        <hr>

                                        <form class="form-horizontal" method="post" id="form_data_keahlian"
                                            enctype='multipart/form-data' action="#">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />
                                            <div class="form-group ">
                                                <label class="col-md col-form-label" for="text-input">2. Keahlian /
                                                    Keterampilan Khusus yang dimiliki</label>
                                                <div class="col-md">
                                                    <textarea class="form-control" id="keahlian"
                                                        name="keahlian"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 py-4">
                                            <button type="button" id="btnSaveKeahlian"
                                                class="SaveBtn btn btn-primary float-end" data-label="data_keahlian"
                                                data-tipe="forms">Simpan Keahlian</button>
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
                                    <div class="col-12">
                                        <hr>
                                        <form class="form-horizontal" method="post" id="form_data_kegiatan"
                                            enctype='multipart/form-data' action="#">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">2. Kegemaran /
                                                    Hobi</label>
                                                <div class="col-12">
                                                    <textarea class="form-control" id="hobi" name="hobi"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">3. Pengalaman
                                                    Memimpin</label>
                                                <div class="col-12">
                                                    <textarea class="form-control" id="pengalaman_memimpin"
                                                        name="pengalaman_memimpin"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 py-4">
                                        <button type="button" id="btnSaveKegiatan"
                                            class="SaveBtn btn btn-primary float-end" data-label="data_kegiatan"
                                            data-tipe="forms">Simpan Kegiatan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="deskripsi_diri" role="tabpanel">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>INVENTORI DIRI</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <form class="form-horizontal" method="post" id="form_deskripsi_diri"
                                                    enctype='multipart/form-data' action="#">
                                                    <div name="timeLimit"> </div>
                                                    <span class="help-block"></span>
                                                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                                                    <input type="hidden" name="item_id" id="item_id" value="" />

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">1. Sebutkan
                                                            aturan, kebijakan, perintah dari atasan/perusahaan (bila
                                                            anda pernah bekerja) atau dosen dari kampus (bila anda
                                                            belum memiliki pengalaman bekerja) yang paling sulit
                                                            untuk
                                                            anda ikuti? </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="1a"
                                                                type="text" name="1a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Mengapa hal tersebut sulit anda
                                                            ikuti?</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="1b"
                                                                type="text" name="1b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Apa tindakan yang anda lakukan saat
                                                            itu ?</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="1c"
                                                                type="text" name="1c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">2. Ceritakan
                                                            keberhasilan terbesar yang pernah anda raih? ( boleh
                                                            ceritakan yang sudah anda peroleh dalam karir dan
                                                            pekerjaan bila anda sudah bekerja atau di kampus bila
                                                            anda
                                                            belum punya pengalaman bekerja)! </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="2a"
                                                                type="text" name="2a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Langkah-langkah apa yang telah anda
                                                            lakukan sehingga anda memperoleh keberhasilan
                                                            tersebut?</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="2b"
                                                                type="text" name="2b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Mengapa anda merasa bangga dengan
                                                            keberhasilan tersebut?</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="2c"
                                                                type="text" name="2c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">3. Ceritakan
                                                            pengalaman anda dalam memberikan pelayanan orang lain?
                                                        </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3a"
                                                                type="text" name="3a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Apa kesulitan yang anda alami saat
                                                            itu?
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3b"
                                                                type="text" name="3b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Bagaimana perasaan anda saat
                                                            mengalami
                                                            kesulitan tersebut? </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3c"
                                                                type="text" name="3c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">c. Bagaimana upaya/cara anda mengatasi
                                                            kesulitan tersebut? </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3d"
                                                                type="text" name="3d"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">d. Bagaimana akhirnya ? </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3e"
                                                                type="text" name="3e"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">4. Ceritakan
                                                            pengalaman anda saat bekerjasama dengan orang yang
                                                            memiliki
                                                            karakter yang sulit diajak bekerjasama! </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="4a"
                                                                type="text" name="4a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Apa kendala yang anda hadapi?
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="4b"
                                                                type="text" name="4b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Bagaimana anda menyelesaikan
                                                            persoalan
                                                            tersebut? </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="4c"
                                                                type="text" name="4c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">5. Ceritakan
                                                            pengalaman anda saat melakukan sesuatu yang bertentangan
                                                            dengan hati nurani atau nilai hidup anda! </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="5a"
                                                                type="text" name="5a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Apa nilai yang bertentangan
                                                            tersebut?
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="5b"
                                                                type="text" name="5b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Jelaskan mengapa hal tersebut
                                                            terjadi!
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="5c"
                                                                type="text" name="5c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">c. Apa tindakan yang anda lakukan saat
                                                            itu?
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="5d"
                                                                type="text" name="5d"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">d. Bagaimana akhirnya? </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="5e"
                                                                type="text" name="5e"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">6. Ceritakan
                                                            pengalaman Anda ketika menyelesaikan sebuah tugas yang
                                                            sulit
                                                            hingga selesai</p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Jelaskan tugas yang dimaksud !
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="6a"
                                                                type="text" name="6a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Jelaskan hambatan-hambatan yang
                                                            muncul
                                                            dalam mencapai target tugas tersebut </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="6b"
                                                                type="text" name="6b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">c. Jelaskan upaya-upaya yang Anda
                                                            lakukan
                                                            dalam mengatasi hambatan tersebut ! </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="6c"
                                                                type="text" name="6c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">7. Ceritakan
                                                            pengalaman Anda dalam memberikan ide-ide baru pada
                                                            sebuah
                                                            pelaksanaan kerja yang memberikan nilai tambah pada
                                                            hasil
                                                            akhirnya ! </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="7a"
                                                                type="text" name="7a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">8. Jelaskan
                                                            pengalaman Anda dalam memimpin organisasi, kelompok
                                                            kerja
                                                            atau orang lain baik dalam kegiatan formal maupun non
                                                            formal
                                                            ! </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="8a"
                                                                type="text" name="8a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class=" card-footer">
                                        <div class="col-12">
                                            <div id="autosave-status" class="float-start text-muted"></div>
                                            <button type="button" id="btnSaveDeskripsi"
                                                class="SaveBtn btn btn-primary float-end" data-label="deskripsi_diri"
                                                data-tipe="collections">Simpan</button>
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


<div class="modal fade " id="modal_data_pendidikan" tabindex="-1" role="dialog" aria-labelledby="modalForm"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalForm">Data Pendidikan Formal</h5>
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

<div class="modal fade " id="modal_data_organisasi" tabindex="-1" role="dialog" aria-labelledby="modalForm"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalForm"> Data Pengalaman Organisasi</h5>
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

<div class="modal fade " id="modal_data_pekerjaan" tabindex="-1" role="dialog" aria-labelledby="modalForm"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalForm"> Data Pengalaman Kerja</h5>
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
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Penugasan /
                            Jabatan</label>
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