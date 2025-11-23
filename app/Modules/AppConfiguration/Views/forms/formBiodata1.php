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
            echo vite_asset(['js/forms/formBiodata1_preview.js']);     
        }else{
            echo vite_asset(['js/forms/formBiodata1.js']);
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
         <h5>Formulir Peserta Tes Psikologi</h5>
         <p>No.Registrasi#: <?= isset($registration_code) ? $registration_code : ''; ?>
         </p>
         <input type='hidden' id='registration_id' value='<?= isset($registration_id) ? $registration_id : ''; ?>'>

     </div>
     <div class="card-body">
         <div class="row">
             <div class="col-md-12">
                 <!-- tabs -->
                 <div class="row">
                     <div class="col-3">
                         <div class="foto-diri mb-3 text-center">
                             <img src="<?php echo base_url('assets/images/no_foto.png'); ?>"
                                 class="rounded py-2 img-thumbnail avatar-lg" style="width:10rem;height:auto;"
                                 id="imgUser" alt="">
                         </div>

                         <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                             aria-orientation="vertical">
                             <a class="nav-link mb-2 active" id="datadiri-tab" data-bs-toggle="pill" href="#datadiri"
                                 role="tab" aria-controls="datadiri" aria-selected="true">Data
                                 Diri</a>

                             <a class="nav-link mb-2" id="rppds-tab" data-bs-toggle="pill" href="#rppds" role="tab"
                                 aria-controls="rppds" aria-selected="false">Riwayat PPDS</a>

                             <a class="nav-link mb-2" id="rpdokter-tab" data-bs-toggle="pill" href="#rpdokter"
                                 role="tab" aria-controls="rpdokter" aria-selected="false">Pendidikan
                                 Kedokteran</a>

                             <a class="nav-link" id="rnonformal-tab" data-bs-toggle="pill" href="#rnonformal" role="tab"
                                 aria-controls="rnonformal" aria-selected="false">Pendidikan Non
                                 Formal</a>

                             <a class="nav-link" id="organisasi-tab" data-bs-toggle="pill" href="#organisasi" role="tab"
                                 aria-controls="organisasi" aria-selected="false">Organisasi</a>

                             <a class="nav-link" id="karyatulis-tab" data-bs-toggle="pill" href="#karyatulis" role="tab"
                                 aria-controls="karyatulis" aria-selected="false">Karya Tulis</a>

                             <a class="nav-link" id="prestasi-tab" data-bs-toggle="pill" href="#prestasi" role="tab"
                                 aria-controls="prestasi" aria-selected="false">Prestasi dan
                                 Penghargaan</a>

                             <a class="nav-link" id="rpekerjaan-tab" data-bs-toggle="pill" href="#rpekerjaan" role="tab"
                                 aria-controls="rpekerjaan" aria-selected="false">Pengalaman
                                 kerja</a>

                             <a class="nav-link" id="referensi-tab" data-bs-toggle="pill" href="#referensi" role="tab"
                                 aria-controls="referensi" aria-selected="false">Referensi</a>

                             <a class="nav-link" id="deskripsi_diri-tab" data-bs-toggle="pill" href="#deskripsi_diri"
                                 role="tab" aria-controls="deskripsi_diri" aria-selected="false">Deskripsi Diri</a>


                         </div>


                     </div>
                     <div class="col-9">
                         <div class="tab-content">
                             <div class="tab-pane active" id="datadiri" role="tabpanel">
                                 <div class="row">
                                     <form class="form-horizontal" method="post" id="form_datadiri"
                                         enctype='multipart/form-data' action="#">
                                         <div name="timeLimit"> </div>
                                         <span class="help-block text-danger"></span>

                                         <div class="col-12 alert alert-secondary">
                                             <h6 class="p-0 mb-0">Data Diri</h6>
                                         </div>

                                         <div class="col-12">

                                             <input type="hidden" name="id" id="id" value="" aria-hidden />

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label" for="text-input">Nama</label>
                                                 <div class="col-md-9">
                                                     <input class="form-control" id="fullname" type="text"
                                                         name="fullname" />
                                                     <span class="help-block text-danger"></span>
                                                 </div>
                                             </div>

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label" for="text-input">Jenis
                                                     Kelamin</label>
                                                 <div class="col-md-9">
                                                     <select class="form-control" id="gender" name="gender">
                                                         <option value="">-pilih-</option>
                                                         <option value="laki-laki">Laki-laki</option>
                                                         <option value="perempuan">Perempuan</option>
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
                                                     <textarea class="form-control" id="alamat" type="text"
                                                         name="alamat"> </textarea>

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
                                                     <select class="form-control" id="pendidikan_akhir" type="text"
                                                         name="pendidikan_akhir">
                                                         <option value="">--pilih--</option>
                                                         <option value="S1">Strata 1</option>
                                                         <option value="S2">Strata 2</option>
                                                         <option value="S3">Strata 3</option>
                                                     </select>

                                                     <span class="help-block text-danger"></span>
                                                 </div>
                                             </div>

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label"
                                                     for="text-input">Universitas</label>
                                                 <div class="col-md-9">
                                                     <input class="form-control" id="universitas" type="text"
                                                         name="universitas" />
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
                                                         <option value="belum_kawin">Belum Kawin</option>
                                                         <option value="kawin">Kawin</option>
                                                         <option value="cerai_hidup">Cerai Hidup</option>
                                                         <option value="cerai_mati">Cerai Mati</option>

                                                     </select>
                                                     <span class="help-block text-danger"></span>
                                                 </div>
                                             </div>

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label" for="text-input">Program
                                                     Dokter
                                                     Spesialis yang dipilih</label>
                                                 <div class="col-md-9">
                                                     <input class="form-control" id="program_pilihan" type="text"
                                                         name="program_pilihan" />
                                                     <span class="help-block text-danger"></span>
                                                 </div>
                                             </div>

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label" for="text-input">Alasan</label>
                                                 <div class="col-md-9">
                                                     <textarea class="form-control" id="alasan" type="text"
                                                         name="alasan"> </textarea>

                                                     <span class="help-block text-danger"></span>
                                                 </div>
                                             </div>

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label" for="text-input">Foto
                                                     Terbaru</label>
                                                 <div class="col-md-9">
                                                     <input class="form-control" id="foto" type="file" name="foto" />
                                                     <input class="form-control" id="foto_path" type="hidden"
                                                         name="foto_path" />
                                                     <span class="help-block text-danger"></span>
                                                     <span>*File Foto harus ber-ekstensi .jpg dan tidak lebih
                                                         dari 1
                                                         MB,
                                                         dengan resolusi maksimum 2500 px x 1600 px</span>
                                                 </div>

                                             </div>

                                             <div class="form-group mb-3 row">
                                                 <label class="col-md-3 col-form-label" for="text-input">Bukti
                                                     Pembayaran</label>
                                                 <div class="col-md-9">
                                                     <input class="form-control" id="bukti_bayar" type="file"
                                                         name="bukti_bayar" />
                                                     <input class="form-control" id="bukti_bayar_path" type="hidden"
                                                         name="bukti_bayar_path" />
                                                     <span class="help-block text-danger"></span> <br>
                                                     <span>*File bukti pembayaran harus ber-ekstensi .jpg dan
                                                         tidak
                                                         lebih dari 1 MB, dengan resolusi maksimum 2500 px x
                                                         1600
                                                         px</span>

                                                     <div class="text-center">
                                                         <img src="<?php echo base_url('pesertaDoc/no_foto.jpg'); ?>"
                                                             class="rounded py-2 " style="height:15rem;width:auto"
                                                             id="imgBukti" alt="">
                                                     </div>

                                                 </div>

                                             </div>

                                     </form>
                                     <div class="alert-info ">
                                         <div class="form-group row">
                                             <div class="col-md-12  col-form-label">
                                                 <div class=" mb-3">

                                                     <label class="form-check-label" for="valid_agreement"> Saya
                                                         bersedia menjamin bahwa semua yang saya tulis di
                                                         Formulir
                                                         Data
                                                         Diri beserta dokumen pendukung ini adalah benar. Saya
                                                         memahami
                                                         bahwa adanya informasi yang tidak benar didalam
                                                         formulir
                                                         ataupun dokumen pendukungnya, merupakan bukti yang
                                                         memadai
                                                         untuk pembatalan keikutsertaan dalam kegiatan
                                                         psikotes</label>
                                                     <div class="mb-3">
                                                         <input class="" type="radio" name="valid_agreement"
                                                             id="valid_agreement1" value="1"> Ya
                                                         <input class="" type="radio" name="valid_agreement"
                                                             id="valid_agreement0" value="0"> Tidak
                                                         <span id="inform" class="help-block"></span>
                                                     </div>
                                                     <span
                                                         class="help-block text-danger col-11  font-weight-bold"></span>
                                                 </div>
                                             </div>

                                         </div>
                                     </div>

                                     <div class="row alert-info ">
                                         <div class="form-group row">
                                             <label class="col-md-11 col-form-label">Saya mengizinkan data-data
                                                 yang
                                                 saya berikan dalam tes psikologi ini digunakan lebih lanjut
                                                 untuk
                                                 keperluan penelitian
                                                 <div class="mb-3">
                                                     <input class="" type="radio" name="inform_concern"
                                                         id="inform_concern1" value="1"> Ya
                                                     <input class="" type="radio" name="inform_concern"
                                                         id="inform_concern0" value="0"> Tidak
                                                     <span id="inform" class="help-block"></span>
                                                 </div>
                                             </label>
                                         </div>
                                     </div>

                                     <div class="row">
                                         <div class="col-12 py-4">
                                             <button type="button" id="btnSave"
                                                 class="SaveBtn btn btn-primary float-right" data-label="datadiri"
                                                 data-tipe="forms">Simpan</button>
                                         </div>
                                     </div>

                                 </div>
                             </div> <!-- ./tab-pane row -->
                         </div> <!-- ./tab-pane datadiri -->


                         <div class="tab-pane " id="rppds" role="tabpanel">
                             <div class="col-12 alert alert-secondary">
                                 <h6 class="p-0 mb-0">Riwayat PPDS</h6>
                             </div>
                             <div class="row">
                                 <div class="form-group col-12 ">
                                     <label class="form-label" for="text-input">Sudah pernahkah Anda mengikuti
                                         kegiatan
                                         seleksi PPDS? </label>
                                     <div class="col">
                                         <select class="form-control" id="pernah_ppds" type="text" name="pernah_ppds">
                                             <option value="">-pilih-</option>
                                             <option value="pernah">Pernah</option>
                                             <option value="tidak-pernah">Tidak Pernah</option>
                                         </select>

                                         <span class="help-block text-danger"></span>
                                     </div>
                                 </div>
                                 <div class="col-12">

                                     <p>Jika Pernah, isi tabel dibawah ini </p>
                                     <div id="tppds" class="" style="overflow-x: auto; margin: 5px;">
                                         <div class="py-2">
                                             <?= ui_table_head_btns('Data PPDS', [
                          'buttons' => ['reload','add'],
                          'excel'   => ['import'=>false,'export'=>false],
                          'scope'   => 'dataPPDS',
                          'data'    => [
                              'table'        => 'table_data_ppds',
                              'delete-url'   =>'',
                              'delete-one-url' => '',
                              

                          ],
                        ]); ?>
                                         </div>
                                         <table id="tabel_data_ppds"
                                             class="table tableData table-striped table-bordered" cellspacing="0"
                                             width="100%" data-source="table_data_ppds" data-label="data_ppds">
                                             <thead>
                                                 <tr>
                                                     <th style="width: 5%">No.</th>
                                                     <th style="width: 25%">Program Spesialis</th>
                                                     <th style="width: 30%">Perguruan Tinggi</th>
                                                     <th style="width: 10%">Bulan</th>
                                                     <th style="width: 10%">Tahun</th>
                                                     <th style="width: 15%">Aksi</th>
                                                 </tr>
                                             </thead>
                                             <tbody>
                                             </tbody>
                                         </table>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <div class="tab-pane " id="rpdokter" role="tabpanel">
                             <div class="row">
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Pendidikan Kedokteran</h6>
                                 </div>
                                 <div class="col-12">

                                     <div id="trpdokter" class="" style="overflow-x: auto; margin: 5px;">
                                         <div class="py-2">
                                             <?= ui_table_head_btns('Data Kedokteran', [
                                                'buttons' => ['reload','add'],
                                                'excel'   => ['import'=>false,'export'=>false],
                                                'scope'   => 'dataKedokteran',
                                                'data'    => [
                                                    'table'        => 'table_data_kedokteran',
                                                    'delete-url'   =>'',
                                                    'delete-one-url' => '',
                                                    

                                                ],
                                              ]); ?>
                                         </div>
                                         <table id="tabel_data_kedokteran"
                                             class="table tableData table-striped table-bordered" cellspacing="0"
                                             width="100%" data-source="table_data_kedokteran"
                                             data-label="data_kedokteran">
                                             <thead>
                                                 <tr>
                                                     <th style="width: 5%">No.</th>
                                                     <th style="width: 25%">Jenjang</th>
                                                     <th style="width: 10%">Masuk</th>
                                                     <th style="width: 10%">Keluar</th>
                                                     <th style="width: 30%">Perguruan Tinggi</th>
                                                     <th style="width: 10%">IPK</th>
                                                     <th style="width: 10%">Upload</th>
                                                     <th>Aksi</th>
                                                 </tr>
                                             </thead>
                                             <tbody>
                                             </tbody>
                                         </table>
                                         <p class="font-weight-bold">Keterangan : Upload Ijazah S1 Kedokteran
                                             dan
                                             Ijazah
                                             Profesi Dokter.</p>
                                     </div>
                                 </div>

                             </div>
                         </div>

                         <div class="tab-pane " id="rnonformal" role="tabpanel">
                             <div class="row">
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Pendidikan Non Formal</h6>
                                     <p>Kursus/ Pelatihan /Workshop (upload sertifikat/Lisensi) </p>
                                 </div>
                                 <div class="col-12">


                                     <div id="trpnonformal" class="" style="overflow-x: auto; margin: 5px;">
                                         <div class="py-2">
                                             <?= ui_table_head_btns('Data nonformal', [
                                              'buttons' => ['reload','add'],
                                              'excel'   => ['import'=>false,'export'=>false],
                                              'scope'   => 'dataNonformal',
                                              'data'    => [
                                                  'table'        => 'table_data_nonformal',
                                                  'delete-url'   =>'',
                                                  'delete-one-url' => '',
                                                  

                                              ],
                                            ]); ?>
                                         </div>
                                         <table id="tabel_data_nonformal"
                                             class="table tableData table-striped table-bordered" cellspacing="0"
                                             width="100%" data-source="table_data_nonformal"
                                             data-label="data_nonformal">
                                             <thead>
                                                 <tr>
                                                     <th style="width: 5%">No.</th>
                                                     <th style="">Kursus/Pelatihan/ Workshop</th>
                                                     <th style="">Penyelenggara</th>
                                                     <th style="">Kota</th>
                                                     <th style="">Waktu Pelaksanaan</th>
                                                     <th style=""> Sertifikat/Lisensi</th>
                                                     <th>Aksi</th>
                                                 </tr>
                                             </thead>
                                             <tbody>
                                             </tbody>
                                         </table>

                                     </div>
                                     <p class="font-weight-bold">Keterangan : Tidak termasuk segala bentuk
                                         kegiatan
                                         Seminar, Simposium, dan Pertemuan Ilmiah.</p>
                                 </div>

                             </div>
                         </div>

                         <div class="tab-pane " id="organisasi" role="tabpanel">
                             <div class="row">
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Aktivitas Pengalaman Organisasi</h6>
                                     <p class="p-0 mb-0"> (sejak perguruan tinggi sampai saat ini)</p>
                                 </div>

                                 <div class="col-12">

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
                                                     <th style="">Tingkat</th>
                                                     <th style="">Masa Kegiatan</th>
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

                         <div class="tab-pane " id="karyatulis" role="tabpanel">
                             <div class="row">
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Hasil Karya Tulis/Publikasi</h6>
                                     <p class="p-0 mb-0"> (Artikel, buku, jurnal, dll), upload bukti cover dan
                                         halaman
                                         pertama</p>
                                 </div>
                                 <div class="col-12">


                                     <div id="tkaryatulis" class="" style="overflow-x: auto; margin: 5px;">
                                         <div class="py-2">
                                             <?= ui_table_head_btns('Data karya tulis', [
                                              'buttons' => ['reload','add'],
                                              'excel'   => ['import'=>false,'export'=>false],
                                              'scope'   => 'dataKaryaTulis',
                                              'data'    => [
                                                  'table'        => 'table_data_karya_tulis',
                                                  'delete-url'   =>'',
                                                  'delete-one-url' => '',
                                                  

                                              ],
                                            ]); ?>
                                         </div>
                                         <table id="table_data_karya_tulis"
                                             class="table tableData table-striped table-bordered" cellspacing="0"
                                             width="100%" data-source="table_data_karya_tulis"
                                             data-label="data_karya_tulis">
                                             <thead>
                                                 <tr>
                                                     <th style="width: 5%">No.</th>
                                                     <th style="">Judul</th>
                                                     <th style="">Penerbit</th>
                                                     <th style="">Upload cover</th>
                                                     <th style="">Upload Hal. Pertama</th>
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
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Prestasi dan Penghargaan</h6>
                                     <p class="p-0 mb-0"> Sebutkan prestasi dan penghargaan yang pernah Anda
                                         peroleh
                                         sejak perguruan tinggi sampai saat ini. (unggah Bukti) </p>
                                 </div>
                                 <div class="col-12">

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
                                             width="100%" data-source="table_data_prestasi" data-label="data_prestasi">
                                             <thead>
                                                 <tr>
                                                     <th style="width: 5%">No.</th>
                                                     <th style="">Bidang/ Kegiatan</th>
                                                     <th style="">Sifat Kegiatan</th>
                                                     <th style="">Capaian</th>
                                                     <th style="">Upload sertifikat</th>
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
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Pengalaman Kerja</h6>
                                     <p class="p-0 mb-0"> Sebutkan Pengalaman kerja Anda </p>
                                 </div>
                                 <div class="col-12">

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
                                                     <th style="">Penugasan / Jabatan</th>
                                                     <th style="">Uraian Tugas</th>
                                                     <th style="">Masa Kerja</th>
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

                         <div class="tab-pane " id="referensi" role="tabpanel">
                             <div class="row">
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Referensi</h6>
                                     <p class="p-0 mb-0"> Sebutkan referensi yang dapat dihubungi </p>
                                 </div>
                                 <div class="col-12">
                                     <div id="treferensi" class="" style="overflow-x: auto; margin: 5px;">
                                         <div class="py-2">
                                             <?= ui_table_head_btns('Data Referensi', [
                                                'buttons' => ['reload','add'],
                                                'excel'   => ['import'=>false,'export'=>false],
                                                'scope'   => 'dataReferensi',
                                                'data'    => [
                                                    'table'        => 'table_data_referensi',
                                                    'delete-url'   =>'',
                                                    'delete-one-url' => '',
                                                    

                                                ],
                                              ]); ?>
                                         </div>
                                         <table id="tabel_data_referensi"
                                             class="table tableData table-striped table-bordered" cellspacing="0"
                                             width="100%" data-source="table_data_referensi"
                                             data-label="data_referensi">
                                             <thead>
                                                 <tr>
                                                     <th style="width: 5%">No.</th>
                                                     <th style="">Nama</th>
                                                     <th style="">Hubungan</th>
                                                     <th style="">Alamat</th>
                                                     <th style="">No. HP</th>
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

                         <div class="tab-pane " id="deskripsi_diri" role="tabpanel">
                             <div class="row">
                                 <div class="col-12 mb-3 alert alert-secondary">
                                     <h6 class="p-0 mb-0"> Deskripsi Diri</h6>
                                     <p class="p-0 mb-0"> Jelaskan tentang diri Anda.</p>
                                 </div>
                                 <div class="col-12 mb-3">
                                     <form class="form-horizontal" method="post" id="form_deskripsi_diri"
                                         enctype='multipart/form-data' action="#">
                                         <div name="timeLimit"> </div>
                                         <span class="help-block"></span>
                                         <input type="hidden" name="id" id="id" value="" aria-hidden />
                                         <input type="hidden" name="item_id" id="id" value="" />

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">1. Bagaimana Anda
                                                 mencari
                                                 solusi ketika dituntut untuk menyelesaikan masalah secara cepat
                                                 dan
                                                 tepat. </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 masalah yang Anda hadapi</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="1a" type="text"
                                                     name="1a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Bagaimana
                                                 langkah-langkah solusi dalam mengatasi masalah tersebut</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="1b" type="text"
                                                     name="1b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">2. Bagaimana Anda
                                                 mencari
                                                 solusi ketika dihadapkan pada situasi dilematis. </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 dilema yang Anda hadapi</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="2a" type="text"
                                                     name="2a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Bagaimana
                                                 langkah-langkah solusi dalam mengatasi dilema tersebut</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="2b" type="text"
                                                     name="2b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">3. Pernahkan Anda
                                                 mengambil
                                                 tindakan melebihi apa yang diharapkan orang lain dalam
                                                 menyelesaikan
                                                 suatu pekerjaan. </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jika
                                                 pernah, jelaskan situasinya!</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="3a" type="text"
                                                     name="3a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan dalam situasi tersebut!</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="3b" type="text"
                                                     name="3b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">4. Ceritakan
                                                 kendala/kesulitan
                                                 yang dihadapi selama menyelesaikan pendidikan di Perguruan
                                                 Tinggi.
                                             </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Apa
                                                 kendala/kesulitan yang dihadapi? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="4a" type="text"
                                                     name="4a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Bagaimana
                                                 cara Anda mengatasinya!</label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="4b" type="text"
                                                     name="4b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">5. Ceritakan
                                                 pengalaman
                                                 Anda
                                                 ketika sedang menyelesaikan tugas kuliah/pekerjaan yang di
                                                 nilai
                                                 sulit
                                             </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 situasinya! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="5a" type="text"
                                                     name="5a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan dalam situasi tersebut? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="5b" type="text"
                                                     name="5b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">c.Bagaimana
                                                 dampaknya terhadap kinerja Anda? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="5c" type="text"
                                                     name="5c"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">6. Ceritakan
                                                 situasi
                                                 atau
                                                 pengalaman yang dinilai paling berat atau terburuk yang pernah
                                                 dialami
                                                 dalam hidup Anda </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 situasinya! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="6a" type="text"
                                                     name="6a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan dalam situasi tersebut? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="6b" type="text"
                                                     name="6b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">c.Bagaimana
                                                 dampaknya terhadap kinerja Anda? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="6c" type="text"
                                                     name="6c"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">7. Ceritakan
                                                 pengalaman
                                                 Anda
                                                 terkait dengan belajar / bekerja dalam situasi yang tidak
                                                 nyaman
                                                 dan
                                                 menekan! </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 situasinya! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="7a" type="text"
                                                     name="7a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan dalam situasi tersebut? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="7b" type="text"
                                                     name="7b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">c.Bagaimana
                                                 dampaknya terhadap kinerja Anda? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="7c" type="text"
                                                     name="7c"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">8. Ceritakan apa
                                                 yang
                                                 Anda
                                                 lakukan dalam menyelesaikan tugas-tugas yang sukar dalam proses
                                                 belajar
                                                 atau di pekerjaan! </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 tugas yang sukar tersebut! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="8a" type="text"
                                                     name="8a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="8b" type="text"
                                                     name="8b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">9. Ceritakan
                                                 pengalaman
                                                 Anda
                                                 saat berada dalam situasi tertentu yang melibatkan banyak orang
                                                 dengan
                                                 berbagai karakter! </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 situasinya! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="9a" type="text"
                                                     name="9a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="9b" type="text"
                                                     name="9b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">10. Ceritakan
                                                 kebiasaan
                                                 Anda
                                                 ketika berada dalam suatu kelompok kerja yang sedang menghadapi
                                                 tenggat
                                                 waktu penyelesaian tugas. </p>
                                         </div>

                                         <div class="form-group">

                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="10a" type="text"
                                                     name="10a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">11. Ada kalanya,
                                                 dalam
                                                 hidup
                                                 seseorang menghadapi suatu situasi yang tidak diharapkan. </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 pengalaman terkait dengan situasi yang tidak Anda harapkan
                                             </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="11a" type="text"
                                                     name="11a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda rasakan dan bagaimana mengatasinya </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="11b" type="text"
                                                     name="11b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">12. Ceritakan
                                                 bagaimana
                                                 cara
                                                 Anda menghadapi suatu situasi yang mengharuskan untuk bertindak
                                                 sesuai
                                                 dengan tuntutan lingkungan, sementara Anda sedang memiliki
                                                 suatu
                                                 masalah. </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a. Jelaskan
                                                 tuntutan lingkungan dan masalah yang Anda hadapi </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="12a" type="text"
                                                     name="12a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda rasakan dan lakukan </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="12b" type="text"
                                                     name="12b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12">
                                             <p class="alert alert-primary font-weight-bold">13. Ceritakan
                                                 pengalaman
                                                 Anda
                                                 ketika berhadapan dalam suatu masalah yang menuntut Anda untuk
                                                 berpikir
                                                 dan merasakan apa yang dialami orang lain </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a.Apa
                                                 masalah yang Anda hadapi? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="13a" type="text"
                                                     name="13a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Tindakan
                                                 apa yang Anda lakukan? </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="13b" type="text"
                                                     name="13b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12">
                                             <p class="alert alert-primary font-weight-bold">14. Pernahkan Anda
                                                 dihadapkan
                                                 dalam situasi banyaknya tugas yang harus diselesaikan, dan pada
                                                 saat
                                                 bersamaan ada orang lain yang membutuhkan keterlibatan Anda.
                                             </p>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">a.Jika
                                                 pernah, jelaskan situasi yang Anda hadapi tersebut! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="14a" type="text"
                                                     name="14a"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="form-group">
                                             <label class="col-11  col-form-label" for="text-input">b. Apa yang
                                                 Anda lakukan! </label>
                                             <div class="col-11 ">
                                                 <textarea class="form-control summernote" required id="14b" type="text"
                                                     name="14b"> </textarea>
                                                 <span class="help-block"></span>
                                             </div>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">15. Sebutkan 5
                                                 sifat
                                                 positif
                                                 yang ada pada diri Anda! </p>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="fs-5">1</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="15a" id="15a">
                                             <span class="help-block  col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">2</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="15b" id="15b">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">3</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="15c" id="15c">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">4</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="15d" id="15d">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">5</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="15e" id="15e">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="col-12 my-3">
                                             <p class="alert alert-primary font-weight-bold">16. Sebutkan 5
                                                 sifat
                                                 negatif
                                                 yang ada pada diri Anda! </p>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">1</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="16a" id="16a">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">2</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="16b" id="16b">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">3</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="16c" id="16c">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">4</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="16d" id="16d">
                                             <span class="help-block col-12"></span>
                                         </div>

                                         <div class="input-group mb-2 col-11 ">
                                             <div class="input-group-prepend">
                                                 <span class="input-group-text">
                                                     <i class="">5</i>
                                                 </span>
                                             </div>
                                             <input class="form-control" required type="text" name="16e" id="16e">
                                             <span class="help-block col-12"></span>
                                         </div>

                                     </form>


                                 </div> <!-- col.12 -->
                                 <div class="col-12 float-right">
                                     <button type="button" id="btnSaveDeskripsi" class="SaveBtn btn btn-primary mb-5"
                                         data-label="deskripsi_diri" data-tipe="collections">Simpan</button>

                                 </div>

                             </div> <!-- row -->
                         </div> <!-- tab-pane deskripsi_diri -->

                     </div> <!-- tab-content -->
                 </div>
                 <!--./col-9 -->
             </div>
             <!--./tabs row -->
         </div>

     </div>
 </div>





 <!-- Modal PPDS -->
 <div class="modal fade " id="modal_data_ppds" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">

             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data PPDS</h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>

             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_ppds" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label" for="text-input">Program Spesialis</label>
                         <div class="col-md-9">
                             <input class="form-control" id="program_spesialis" type="text" name="program_spesialis"
                                 value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Perguruan
                             Tinggi</label>
                         <div class="col-md-9">
                             <input class="form-control" id="perguruan_tinggi" type="text" name="perguruan_tinggi"
                                 value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label" for="text-input">Bulan</label>
                         <div class="col-md-3">
                             <input class="form-control" id="bulan" type="number" min="1" max="12" name="bulan" />
                             <span class="help-block text-danger"></span>
                         </div>
                         <label class="col-md-2 col-form-label" for="text-input">Tahun</label>
                         <div class="col-md-4">
                             <input class="form-control" id="tahun" type="number" min="1990" max="2020" name="tahun" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="riwayat_ppds"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>

 <!-- Modal Pendidikan Kedoteran -->
 <div class="modal fade " id="modal_data_kedokteran" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Pendidikan Kedokteran
                 </h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>

             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_kedokteran" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label" for="text-input">Jenjang </label>
                         <div class="col-md-9">
                             <select class="form-control" name="jenjang" id="jenjang" required>
                                 <option value="">--pilih--</option>
                                 <option value="S1">S1 Dokter </option>
                                 <option value="Profesi">Profesi Dokter</option>
                             </select>

                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Perguruan
                             Tinggi</label>
                         <div class="col-md-9">
                             <input class="form-control" id="perguruan_tinggi" type="text" name="perguruan_tinggi"
                                 value="" required />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label" for="text-input">Tahun Masuk</label>
                         <div class="col-md-3">
                             <input class="form-control" id="tahun_masuk" type="number" name="tahun_masuk" min="1990"
                                 max="2020" required />
                             <span class="help-block text-danger"></span>
                         </div>
                         <label class="col-md-2 col-form-label" for="text-input">Tahun Keluar</label>
                         <div class="col-md-4">
                             <input class="form-control" id="tahun_keluar" type="number" min="1990" max="2020"
                                 name="tahun_keluar" required />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">IPK</label>
                         <div class="col-md-5">
                             <input class="form-control" id="ipk" type="text" name="ipk" value="" required />
                             <span class="help-block text-danger"></span>
                             <p class="form-control-warning">Gunakan tanda titik sebagai pemisah (cth; 2.75)
                             </p>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Ijazah
                             (upload)</label>
                         <div class="col-md-5">
                             <input class="form-control" id="ijazah" type="file" name="ijazah" value="" />
                             <span class="help-block text-danger"></span>
                             <p class="form-control-warning"> file harus ber-ekstensi .jpg dan tidak lebih dari
                                 1
                                 MB,
                                 dengan resolusi maksimum 2500 px x 1600 px </p>
                         </div>
                     </div>
                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="pendidikan_dokter"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>

 <!-- Modal pendidikan nonformal -->
 <div class="modal fade " id="modal_data_nonformal" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">

             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Pendidikan Non-formal
                 </h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>


             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_nonformal" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Kursus/Pelatihan/
                             Workshop</label>
                         <div class="col-md-9">
                             <input class="form-control" id="kursus" type="text" name="kursus" value="" required />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Penyelenggara</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="penyelenggara" type="text" name="penyelenggara"
                                 value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Kota</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="kota" type="text" name="kota" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Waktu
                             Pelaksanaan</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="waktu_pelaksanaan" type="date"
                                 name="waktu_pelaksanaan" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Sertifikat/Lisensi</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="sertifikat" type="file" name="sertifikat"
                                 value="" />

                             <span class="help-block text-danger"></span>
                             <span>*File harus ber-ekstensi .jpg dan tidak lebih dari 1 MB, dengan resolusi
                                 maksimum
                                 2500 px x 1600 px</span>
                         </div>
                     </div>


                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="pendidikan_nonformal"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>

 <!-- Modal Pengalaman Organisasi -->
 <div class="modal fade " id="modal_data_organisasi" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Pengalaman Organisasi
                 </h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>
             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_organisasi" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Nama
                             Organisasi</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="nama_organisasi" type="text"
                                 name="nama_organisasi" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Bidang</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="bidang" type="text" name="bidang" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Jabatan</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="jabatan" type="text" name="jabatan" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Tingkat</label>
                         <div class="col-md-9">
                             <select required class="form-control" name="tingkat" id="tingkat">
                                 <option value="">--pilih--</option>
                                 <option value="lokal">Lokal</option>
                                 <option value="regional">Regional</option>
                                 <option value="nasional">Nasional</option>
                                 <option value="internasional">Internasional</option>
                             </select>

                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-4 col-form-label" for="text-input">Masa Kegiatan (cth: 2 Tahun 3
                             Bulan)</label>
                         <label class="col-md-2 col-form-label" for="text-input">Tahun</label>
                         <div class="col-md-2">
                             <input required class="form-control" id="tahun" type="number" max="99" min="0"
                                 name="tahun" />
                             <span class="help-block text-danger"></span>
                         </div>
                         <label class="col-md-2 col-form-label" for="text-input">Bulan</label>
                         <div class="col-md-2">
                             <input required class="form-control" id="bulan" type="number" min="0" max="11"
                                 name="bulan" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>


                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="organisasi"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>

 <!-- Modal Karya Tulis -->
 <div class="modal fade " id="modal_data_karyatulis" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Karya Tulis</h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>
             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_karyatulis" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Judul</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="judul" type="text" name="judul" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Penerbit</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="penerbit" type="text" name="penerbit" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb3  row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Cover
                             (upload)</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="cover" type="file" name="cover" value="" />
                             <span class="help-block text-danger"></span>
                             <span>*File harus ber-ekstensi .jpg dan tidak lebih dari 1 MB, dengan resolusi
                                 maksimum
                                 2500 px x 1600 px</span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Halaman Pertama
                             (upload)</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="hal_pertama" type="file" name="hal_pertama"
                                 value="" />
                             <span class="help-block text-danger"></span>
                             <span>*File harus ber-ekstensi .jpg dan tidak lebih dari 1 MB, dengan resolusi
                                 maksimum
                                 2500 px x 1600 px</span>
                         </div>
                     </div>

                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="karya_tulis"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>

 <!-- Modal Prestasi -->
 <div class="modal fade " id="modal_data_prestasi" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Prestasi</h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>
             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_prestasi" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Bidang</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="bidang" type="text" name="bidang" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Tingkat</label>
                         <div class="col-md-9">
                             <select required class="form-control" name="tingkat" id="tingkat">
                                 <option value="">--pilih--</option>
                                 <option value="lokal">Lokal</option>
                                 <option value="regional">Regional</option>
                                 <option value="nasional">Nasional</option>
                                 <option value="internasional">Internasional</option>
                             </select>

                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Tahun</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="tahun" type="text" name="tahun" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Capaian
                             Prestasi</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="capaian" type="text" name="capaian" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Sertifikat
                             (upload)</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="sertifikat" type="file" name="sertifikat"
                                 value="" />
                             <span class="help-block text-danger"></span>
                             <span>*File harus ber-ekstensi .jpg dan tidak lebih dari 1 MB, dengan resolusi
                                 maksimum
                                 2500 px x 1600 px</span>
                         </div>
                     </div>

                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="prestasi"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>


 <!-- Modal Pengalaman Kerja -->
 <div class="modal fade " id="modal_data_pekerjaan" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Pengalaman Kerja</h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>
             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_pekerjaan" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Nama
                             Instansi</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="instansi" type="text" name="instansi" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Penugasan /
                             Jabatan</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="jabatan" type="text" name="jabatan" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Uraian Tugas (secara
                             singkat)</label>
                         <div class="col-md-9">
                             <textarea class="form-control" id="uraian_tugas" type="text"
                                 name="uraian_tugas"></textarea>

                             <span class="help-block text-danger"></span>
                         </div>
                     </div>


                     <div class="form-group mb-3 row">
                         <label class="col-md-2 col-form-label" for="text-input"> Masa Kerja :</label>
                         <label class="col-md-2 col-form-label" for="text-input">Masuk</label>
                         <div class="col-md-3">
                             <input required class="form-control" id="tgl_masuk" type="date" name="tgl_masuk" />
                             <span class="help-block text-danger"></span>
                         </div>
                         <label class="col-md-2 col-form-label" for="text-input">Keluar</label>
                         <div class="col-md-3">
                             <input class="form-control" id="tgl_keluar" type="date" name="tgl_keluar" />
                             <span class="help-block text-danger"></span>
                             <span> Kosongkan jika masih bekerja pada instansi ini </span>
                         </div>
                     </div>


                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="pengalaman_kerja"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>


 <!-- Modal Referensi -->
 <div class="modal fade " id="modal_data_referensi" tabindex="-1" role="dialog" aria-labelledby="modalForm"
     aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modal-title" name="modal-title">Form Data Referensi</h5>
                 <button type="button" class="btn-close btn-close-danger-bold" data-bs-dismiss="modal"
                     aria-label="Close"></button>
             </div>
             <div class="modal-body" id="modalBody">
                 <form class="form-horizontal" method="post" id="form_data_referensi" enctype='multipart/form-data'
                     action="#">
                     <div name="timeLimit"> </div>
                     <span class="help-block text-danger"></span>
                     <input type="hidden" name="id" id="id" value="" aria-hidden />
                     <input type="hidden" name="item_id" id="item_id" value="" aria-hidden />

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Nama </label>
                         <div class="col-md-9">
                             <input required class="form-control" id="nama" type="text" name="nama" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Hubungan</label>
                         <div class="col-md-9">
                             <input required class="form-control" id="hubungan" type="text" name="hubungan" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">Alamat </label>
                         <div class="col-md-9">
                             <input required class="form-control" id="alamat" type="text" name="alamat" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>

                     <div class="form-group mb-3 row">
                         <label class="col-md-3 col-form-label pull-right" for="text-input">No.HP </label>
                         <div class="col-md-9">
                             <input class="form-control" id="no_hp" type="text" name="no_hp" value="" />
                             <span class="help-block text-danger"></span>
                         </div>
                     </div>
                 </form>
             </div>
             <div class="modal-footer">
                 <button type="button" class="CancelBtn btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                 <button type="button" id="btnSave" class="SaveBtn btn btn-primary" data-label="referensi"
                     data-tipe="collections">Simpan</button>
             </div>
         </div>
     </div>
 </div>


 <?php $this->endSection() ?>