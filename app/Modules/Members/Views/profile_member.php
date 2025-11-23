<?= $this->extend('layouts/main_member_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets Loaded -->
<?= vite_asset(['js/appDashboard.js', 'js/profileMember.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<?php


?>

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18"></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= site_url('member/dashboard'); ?>">Dashboards</a></li>
                    <li class="breadcrumb-item active">Beranda</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<div class="alert alert-info">
    <span>Silakan lengkapi data berikut untuk memperbarui profil Anda.</span>
    <p>Jika Email / Whatsapp anda belum di verifikasi, silakan klik tombol <b>Kirim OTP</b>
        . Email / Whatsapp anda akan dikirimkan OTP untuk verifikasi
    </p>
</div>

<div class="card mb-3 mt-3">
    <div class="card-header">
        <div class="card-title">
            <h4 class=""> Profile Member</h4>
        </div>

    </div>

    <div class="card-body">
        <div class="row">
            <form class="form-horizontal" method="post" id="form_profile" enctype='multipart/form-data' action="#">
                <div name="timeLimit"> </div>
                <span class="help-block text-danger"></span>
                <div class="col-12 alert alert-secondary">
                    <h6 class="p-0 mb-0">Data Akun</h6>

                </div>

                <div class="form-group mb-3 row">
                    <label class="col-md-3 col-form-label " for="text-input">Email</label>
                    <div class="col-md-4">
                        <input class="form-control <?= $emailClass ?>" id="email" type="email" name="email"
                            value="<?= $email ?>" readonly />
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class=" col-md-4" id="email_otp_container" <?= $emailVerified ? 'style="display: none;"' : '' ?>>
                        <button type="button" class="btn btn-primary" id="btn_send_otp_email">Kirim OTP</button>
                        <span id="otp_timer_email" class="text-muted ms-2"></span>
                    </div>
                </div>
                <div class="form-group mb-3 row">
                    <label class="col-md-3 col-form-label " for="text-input">No. Whatsapp</label>
                    <div class="col-md-4">
                        <input class="form-control <?= $waClass ?>" id="no_whatsapp" type="text" name="no_whatsapp"
                            value="<?= $whatsapp ?>" data-original-value="<?= $whatsapp ?>" data-verified="<?= $WAverified ? 'true' : 'false' ?>" />
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class=" col-md-4">
                        <button type="button" class="btn btn-primary" id="btn_send_otp_whatsapp">Kirim OTP</button>
                        <span id="otp_timer_whatsapp" class="text-muted ms-2"></span>
                    </div>
                </div>
                <div class="form-group mb-3 row">
                    <label class="col-md-3 col-form-label" for="text-input">Password </label>
                    <div class="col-md-4">
                        <input class="form-control" id="password" type="password" name="password" />
                        <span class="help-block text-danger fw-bold">Kosongkan password jika tidak ingin diubah</span>
                    </div>
                </div>

                <div class="form-group mb-3 row" id="otp_email_div" <?= $emailVerified ? 'style="display: none;"' : '' ?>>
                    <label class="col-md-3 col-form-label" for="text-input">OTP Email</label>
                    <div class="col-md-3">
                        <input class="form-control" id="otp_email" type="text" name="otp_email"
                            placeholder="Kode OTP yang anda terima [6 digit]" />
                        <span class="help-block text-danger"></span>
                        <span class="d-block mt-2 otp_email_status"></span>
                    </div>

                    <div class=" col-md-4">
                        <button type="button" class="btn btn-primary" id="btn_verify_otp_email">Verifikasi</button>
                    </div>
                </div>

                <div class="form-group mb-3 row" id="otp_whatsapp_div" <?= $WAverified ? 'style="display: none;"' : '' ?>>
                    <label class="col-md-3 col-form-label" for="text-input">OTP Whatsapp</label>
                    <div class="col-md-3">
                        <input class="form-control" id="otp_whatsapp" type="text" name="otp_whatsapp"
                            placeholder="Kode OTP yang anda terima [6 digit]" />
                        <span class="help-block text-danger"></span>
                        <span class="d-block mt-2 otp_whatsapp_status"></span>
                    </div>
                    <div class=" col-md-4">
                        <button type="button" class="btn btn-primary" id="btn_verify_otp_whatsapp">Verifikasi</button>
                    </div>
                </div>







                <div class="col-12 alert alert-secondary mt-3">
                    <h6 class="p-0 mb-0">Data Diri</h6>
                </div>

                <div class="col-12">

                    <input type="hidden" name="id" id="id" value="" aria-hidden />

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Nama</label>
                        <div class="col-md-9">
                            <input class="form-control" id="fullname" type="text" name="fullname"
                                value="<?= $fullname ?>" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Gelar Depan</label>
                        <div class="col-md-9">
                            <input class="form-control" id="gelar_depan" type="text" name="gelar_depan"
                                value="" placeholder="gelar depan" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Gelar Belakang</label>
                        <div class="col-md-9">
                            <input class="form-control" id="gelar_belakang" type="text" name="gelar_belakang"
                                value="" placeholder="gelar belakang" />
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
                        <label class="col-md-3 col-form-label" for="text-input">NIK</label>
                        <div class="col-md-9">
                            <input class="form-control" id="nik" type="text" name="nik" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">No. Passport</label>
                        <div class="col-md-9">
                            <input class="form-control" id="no_passport" type="text" name="no_passport" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Alamat
                            KTP</label>
                        <div class="col-md-9">
                            <textarea class="form-control" id="alamat_ktp" type="text" name="alamat_ktp"> </textarea>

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
                                <option value="kepercayaan">kepercayaan/lainnya</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>
                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Kewarganegaraan
                        </label>
                        <div class="col-md-9">
                            <input class="form-control" id="kewarganegaraan" type="text" name="kewarganegaraan" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Suku
                            Bangsa</label>
                        <div class="col-md-9">
                            <input class="form-control" id="suku_bangsa" type="text" name="suku_bangsa" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Bahasa Ibu
                        </label>
                        <div class="col-md-9">
                            <input class="form-control" id="bahasa_ibu" type="text" name="bahasa_ibu" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Pendidikan
                            Terakhir</label>
                        <div class="col-md-9">
                            <select class="form-control" id="pendidikan_akhir" type="text" name="pendidikan_akhir">
                                <option value="">--pilih--</option>
                                <option value="SD">SD/Sederajat</option>
                                <option value="SLP">SMP/Sederajat</option>
                                <option value="SLA">SMA/Sederajat</option>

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
                            <select class="form-control" id="marital" type="text" name="marital">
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
                        <label class="col-md-3 col-form-label" for="text-input">Jumlah Anak
                        </label>
                        <div class="col-md-9">
                            <input class="form-control" id="jumlah_anak" type="text" name="jumlah_anak" />
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>



                    <div class="form-group mb-3 row">
                        <label class="col-md-3 col-form-label" for="text-input">Foto
                            Terbaru</label>
                        <div class="col-md-9">
                            <input class="form-control" id="photo" type="file" name="photo" />
                            <input class="form-control" id="photo_path" type="hidden" name="photo_path" />
                            <span class="help-block text-danger"></span>
                            <span>*File Foto harus ber-ekstensi .jpg atau .png dan tidak lebih
                                dari 1
                                MB,
                                dengan resolusi maksimum 2500 px x 1600 px</span>
                        </div>

                        <div class="text-center">
                            <img src="<?php echo base_url('assets/images/no_foto.png'); ?>" class="rounded py-2 "
                                style="height:10rem;width:auto" id="imgFoto" alt="">
                        </div>

                    </div>
                </div>



            </form>
        </div>
    </div>
    <div class="card-footer mt-2 ">
        <button type="button" class="btn btn-primary float-end" id="btn_simpan">Simpan</button>
    </div>
</div>
<!-- end page title -->
<?= $this->endSection() ?>