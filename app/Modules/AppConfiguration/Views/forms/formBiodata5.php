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
<!-- formbiodataPMB + DSD PMB -->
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
                            <a class="nav-link mb-2" id="keluarga-tab" data-bs-toggle="pill" href="#keluarga" role="tab"
                                aria-controls="keluarga" aria-selected="false"><i class="fas fa-users"></i> Keluarga</a>
                            <a class="nav-link mb-2" id="prestasi-tab" data-bs-toggle="pill" href="#prestasi" role="tab"
                                aria-controls="prestasi" aria-selected="false"><i class="far fa-address-card"></i>
                                Prestasi</a>
                            <a class="nav-link mb-2" id="lainnya-tab" data-bs-toggle="pill" href="#lainnya" role="tab"
                                aria-controls="lainnya" aria-selected="false"><i class="fas fa-clipboard-list"></i>
                                Kegiatan Lainnya</a>
                            <a class="nav-link mb-2" id="pilihan_pendidikan-tab" data-bs-toggle="pill"
                                href="#pilihan_pendidikan" role="tab" aria-controls="pilihan_pendidikan"
                                aria-selected="false"><i class="far fa-list-alt"></i> Pilihan Pendidikan</a>
                            <a class="nav-link mb-2" id="tuntutan_akademik-tab" data-bs-toggle="pill"
                                href="#tuntutan_akademik" role="tab" aria-controls="tuntutan_akademik"
                                aria-selected="false"><i class="fab fa-microsoft"></i> Tuntutan Akademik</a>
                            <a class="nav-link mb-2" id="kendala-tab" data-bs-toggle="pill" href="#kendala" role="tab"
                                aria-controls="kendala" aria-selected="false"><i class="fas fa-minus-circle"></i>
                                Kendala</a>
                            <a class="nav-link mb-2" id="rencana_belajar-tab" data-bs-toggle="pill"
                                href="#rencana_belajar" role="tab" aria-controls="rencana_belajar"
                                aria-selected="false"><i class="fas fa-briefcase"></i> Rencana / Strategi Belajar</a>
                            <a class="nav-link" id="deskripsi_diri-tab" data-bs-toggle="pill" href="#deskripsi_diri"
                                role="tab" aria-controls="deskripsi_diri" aria-selected="false"><i
                                    class="fas fa-book-reader"></i> Inventori Diri (ID)</a>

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
                                                <label class="col-md-3 col-form-label" for="text-input">Alamat Saat
                                                    ini</label>
                                                <div class="col-md-9">
                                                    <textarea class="form-control" id="alamat_tinggal" type="text"
                                                        name="alamat_tinggal"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Alamat asal
                                                    (bagi yang dari luar kota)</label>
                                                <div class="col-md-9">
                                                    <textarea class="form-control" id="alamat_ktp" type="text"
                                                        name="alamat_ktp"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Nomor Hp
                                                    (pribadi)</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="no_whatsapp" type="text"
                                                        name="no_whatsapp" />
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3 row">
                                                <label class="col-md-3 col-form-label" for="text-input">Nomor Hp (orang
                                                    tua)</label>
                                                <div class="col-md-9">
                                                    <input class="form-control" id="no_telp" type="text"
                                                        name="no_telp" />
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
                                        </div>
                                    </form>

                                    <div class="alert-info p-3 rounded">
                                        <div class="form-group row">
                                            <div class="col-md-12 col-form-label">
                                                <div class="mb-3 form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="valid_agreement" id="valid_agreement" value="1">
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
                            <div class="tab-pane " id="keluarga" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p>Susunan Keluarga (Ayah, ibu, dan saudara kandung termasuk diri anda)</p>
                                        <div id="tkeluarga" class="" style="overflow-x: auto; margin: 5px;">
                                            <div class="py-2">
                                                <?= ui_table_head_btns('Data Keluarga', [
                                                  'buttons' => ['reload','add'],
                                                  'excel'   => ['import'=>false,'export'=>false],
                                                  'scope'   => 'dataKeluarga',
                                                  'data'    => [
                                                      'table'        => 'table_data_keluarga',
                                                      'delete-url'   =>'',
                                                      'delete-one-url' => '',
                                                  ],
                                                ]); ?>
                                            </div>
                                            <table id="tabel_data_keluarga"
                                                class="table tableData table-striped table-bordered" cellspacing="0"
                                                width="100%" data-source="table_data_keluarga"
                                                data-label="data_keluarga">
                                                <thead>
                                                    <tr>
                                                        <th style="">Posisi</th>
                                                        <th style="">Nama </th>
                                                        <th style="">L/P</th>
                                                        <th style="">Usia</th>
                                                        <th style="">Pendidikan</th>
                                                        <th style="">Pekerjaan</th>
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
                            <div class="tab-pane " id="prestasi" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p>Sebutkan prestasi yang pernah Anda peroleh sampai saat ini. </p>
                                        <div id="tprestasi" class="" style="overflow-x: auto; margin: 5px;">
                                            <div class="py-2">
                                                <?= ui_table_head_btns('Data Prestasi', [
                                                  'buttons' => ['reload','add'],
                                                  'excel'   => ['import'=>false,'export'=>false],
                                                  'scope'   => 'dataPrestasi',
                                                  'data'    => [
                                                      'table'        => 'table_data_prestasi',
                                                      'delete-url'   =>'',
                                                      'delete-one-url' => '',
                                                  ],
                                                ]); ?>
                                            </div>
                                            <table id="tabel_data_prestasi"
                                                class="table tableData table-striped table-bordered" cellspacing="0"
                                                width="100%" data-source="table_data_prestasi"
                                                data-label="data_prestasi">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%">No.</th>
                                                        <th style="">Tahun</th>
                                                        <th style="">Prestasi </th>
                                                        <th style="">Tempat/level</th>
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
                            <div class="tab-pane " id="lainnya" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <p>Aktivitas Pengalaman Organisasi</p>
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
                                                        <th style="">Bidang</th>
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
                            <div class="tab-pane " id="pilihan_pendidikan" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <form class="form-horizontal" method="post" id="form_pilihan_pendidikan"
                                            enctype='multipart/form-data' action="#">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />
                                            <input type="hidden" name="item_id" id="item_id" value="" />
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">1. Alasan utama
                                                    memilih program studi psikologi:</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" rows="3" id="alasan_prodi"
                                                        name="alasan_prodi"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">2. Setelah
                                                    menjalani perkuliahan, apa mata kuliah favorit Anda?
                                                    Mengapa?</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="mk_favorit"
                                                        name="mk_favorit"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">3. Apa pula mata
                                                    kuliah yang kurang Anda sukai? Mengapa?</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="mk_hate"
                                                        name="mk_hate"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 py-4">
                                        <button type="button" id="btnSavePilihanPendidikan"
                                            class="SaveBtn btn btn-primary float-end" data-label="pilihan_pendidikan"
                                            data-tipe="collections">Simpan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="tuntutan_akademik" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <form class="form-horizontal" method="post" id="form_tuntutan_akademik"
                                            enctype='multipart/form-data' action="#">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />
                                            <input type="hidden" name="item_id" id="item_id" value="" />
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">1. Terangkan
                                                    bagaimana cara Anda menyesuaikan diri dengan tuntutan akademik di
                                                    Prodi Psikologi!</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="adaptasi"
                                                        name="adaptasi"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">2. Apa saja
                                                    fasilitas belajar yang Anda miliki untuk memenuhi tuntutan
                                                    tersebut?</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="fasilitas"
                                                        name="fasilitas"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 py-4">
                                        <button type="button" id="btnSaveTuntutanAkademik"
                                            class="SaveBtn btn btn-primary float-end" data-label="tuntutan_akademik"
                                            data-tipe="collections">Simpan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="kendala" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <form class="form-horizontal" method="post" id="form_data_kendala"
                                            enctype='multipart/form-data' action="#">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />
                                            <input type="hidden" name="item_id" id="item_id" value="" />
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">1. Apa kendala
                                                    utama Anda selama kuliah di Prodi Psikologi? Bagaimana
                                                    mengatasinya?</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="kendala_utama"
                                                        name="kendala_utama"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">2. Bagaimana
                                                    cara Anda menyesuaikan diri dengan lingkungan baru? (khusus bagi
                                                    yang dari luar daerah).</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="adaptasi_lingkungan"
                                                        name="adaptasi_lingkungan"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 py-4">
                                        <button type="button" id="btnSaveKendala"
                                            class="SaveBtn btn btn-primary float-end" data-label="data_kendala"
                                            data-tipe="collections">Simpan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="rencana_belajar" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <form class="form-horizontal" method="post" id="form_data_rencana_belajar"
                                            enctype='multipart/form-data' action="#">
                                            <input type="hidden" name="id" id="id" value="" aria-hidden />
                                            <input type="hidden" name="item_id" id="item_id" value="" />
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">1. Apakah anda
                                                    belajar secara teratur? Jika YA, jelaskan kenapa anda
                                                    melakukannya. Jika jawaban anda TIDAK, jelaskan juga kenapa anda
                                                    melakukannya!</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="cara_belajar"
                                                        name="cara_belajar"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <label class="col-12 col-form-label" for="text-input">2. Apa rencana
                                                    pilihan kekhususan/jurusan Anda di Prodi Psikologi ke depannya?
                                                    Mengapa memilihnya?</label>
                                                <div class="col-12">
                                                    <textarea class="form-control summernote" id="rencana_jurusan"
                                                        name="rencana_jurusan"> </textarea>
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 py-4">
                                        <button type="button" id="btnSaveRencanaBelajar"
                                            class="SaveBtn btn btn-primary float-end" data-label="data_rencana_belajar"
                                            data-tipe="collections">Simpan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane " id="deskripsi_diri" role="tabpanel">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>INVENTORY DIRI (ID)</h4>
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
                                                        <p class="alert alert-info font-weight-bold">1. Pernahkan anda
                                                            berperan sebagai ketua/pemimpin dalam suatu kelompok
                                                            organisasi? (YA/TIDAK). </p>
                                                        <div class="form-group">
                                                            <div class="col-2 offset-1">
                                                                <select class="form-control" id="1a" name="1a">
                                                                    <option value="">--pilih--</option>
                                                                    <option value="YA">YA</option>
                                                                    <option value="TIDAK">TIDAK</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">a. Bila Ya, sebutkan dalam kelompok/
                                                            organisasi apa saja (sebutkan sebanyak-banyaknya) !</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="1b"
                                                                type="text" name="1b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold"> 2. Ceritakan
                                                            pengalaman anda saat melakukan suatu kegiatan yang
                                                            bertentangan dengan aturan yang berlaku </p>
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
                                                            for="text-input">a. Jelaskan kegiatan yang
                                                            dilakukan.</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="2b"
                                                                type="text" name="2b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">b. Aturan apa yang anda langar</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="2c"
                                                                type="text" name="2c"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">c. Bagaimana akhirnya</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="2d"
                                                                type="text" name="2d"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">3. Dalam
                                                            pengembangan pengetahuan : </p>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">A. Kegiatan apa yang anda lakukan untuk
                                                            menanmbah wawasan pengetahuan?</label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3a"
                                                                type="text" name="3a"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input">B. Seberapa sering anda menyediakan waktu
                                                            terkait dengan kegiatan diatas (Point A) <br>
                                                            <ul>
                                                                <li> 1-2 kali dalam seminggu </li>
                                                                <li> 3-4 kali dalam seminggu </li>
                                                                <li> 5-6 kali dalam seminggu </li>
                                                                <li> Dll, sebutkan……………………………</li>
                                                            </ul>
                                                        </label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="3b"
                                                                type="text" name="3b"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">4. Apakah anda
                                                            senang membaca? Ya/Tidak. *) Mengenai apa?</p>
                                                        <div class="form-group">
                                                            <div class="col-2 offset-1">
                                                                <select class="form-control" id="4a" name="4a">
                                                                    <option value="">--pilih--</option>
                                                                    <option value="YA">YA</option>
                                                                    <option value="TIDAK">TIDAK</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-11 offset-1 col-form-label"
                                                            for="text-input"></label>
                                                        <div class="col-11 offset-1">
                                                            <textarea class="form-control summernote" id="4b"
                                                                type="text" name="4b"
                                                                placeholder="Mengenai apa?"> </textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <p class="alert alert-info font-weight-bold">5. Sebutkan
                                                            cita-cita yang anda inginkan: </p>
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
                            <input class="form-control" id="tahun" type="number" min="1950" max="2025" name="tahun" />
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

<div class="modal fade " id="modal_data_keluarga" tabindex="-1" role="dialog" aria-labelledby="modalFormKeluarga"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFormKeluarga"> Data Keluarga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <form class="form-horizontal" method="post" id="form_data_keluarga" enctype='multipart/form-data'
                    action="#">
                    <div name="timeLimit"> </div>
                    <span class="help-block text-danger"></span>
                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                    <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Nama </label>
                        <div class="col-md-9">
                            <input class="form-control" id="nama" type="text" name="nama" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Posisi</label>
                        <div class="col-md-9">
                            <select class="form-control" id="posisi" name="posisi">
                                <option value="">--Pilih--</option>
                                <option value="Ayah">Ayah</option>
                                <option value="Ibu">Ibu</option>
                                <option value="Anak-1">Anak ke 1</option>
                                <option value="Anak-2">Anak ke 2</option>
                                <option value="Anak-3">Anak ke 3</option>
                                <option value="Anak-4">Anak ke 4</option>
                                <option value="Anak-5">Anak ke 5</option>
                                <option value="Anak-6">Anak ke 6</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Jenis Kelamin</label>
                        <div class="col-md-9">
                            <select class="form-control" id="gender" name="gender">
                                <option value="">--Pilih--</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Usia</label>
                        <div class="col-md-9">
                            <input class="form-control" id="usia" type="number" name="usia" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Pendidikan</label>
                        <div class="col-md-9">
                            <select class="form-control" id="pendidikan" type="text" name="pendidikan">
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
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Pekerjaan </label>
                        <div class="col-md-9">
                            <input class="form-control" id="pekerjaan" type="text" name="pekerjaan" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSaveKeluarga" class="SaveBtn btn btn-primary" data-label="data_keluarga"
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
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Bidang</label>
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
                            <input class="form-control" id="tahun" type="number" max="2025" min="1950" name="tahun" />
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

<div class="modal fade " id="modal_data_prestasi" tabindex="-1" role="dialog" aria-labelledby="modalFormPrestasi"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFormPrestasi"> Data Prestasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <form class="form-horizontal" method="post" id="form_data_prestasi" enctype='multipart/form-data'
                    action="#">
                    <div name="timeLimit"> </div>
                    <span class="help-block text-danger"></span>
                    <input type="hidden" name="id" id="id" value="" aria-hidden />
                    <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Tahun</label>
                        <div class="col-md-4">
                            <input class="form-control" id="tahun" type="number" max="2025" min="1950" name="tahun" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Prestasi (Akademik &
                            Non-Akademik)</label>
                        <div class="col-md-9">
                            <input class="form-control" id="capaian" type="text" name="capaian" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label pull-right" for="text-input">Tempat/level</label>
                        <div class="col-md-9">
                            <input class="form-control" id="tingkat" type="text" name="tingkat" value="" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSavePrestasi" class="SaveBtn btn btn-primary" data-label="data_prestasi"
                    data-tipe="collections">Simpan</button>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection() ?>