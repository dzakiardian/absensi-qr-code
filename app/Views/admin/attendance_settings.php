<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>
<div class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12 col-md-12">
            <div class="card">
               <div class="card-header card-header-primary">
                  <h4 class="card-title"><b>Form Edit Petugas</b></h4>
                  <p class="card-category">Atur waktu untuk presensi masuk dan pulang</p>
               </div>
                    
                </div>
                <div class="card-body">
                    <?php if (session()->has('success')) : ?>
                        <div class="alert alert-success">
                            <?= session('success') ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->has('errors')) : ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach (session('errors') as $error) : ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= base_url('admin/attendance-settings/update') ?>" method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="mb-0">Waktu Presensi Masuk</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="masuk_start">Jam Mulai</label>
                                            <input type="time" class="form-control" id="masuk_start" name="masuk_start" value="<?= $settings['masuk_start'] ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="masuk_end">Jam Selesai</label>
                                            <input type="time" class="form-control" id="masuk_end" name="masuk_end" value="<?= $settings['masuk_end'] ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-warning text-white">
                                        <h5 class="mb-0">Waktu Presensi Pulang</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="pulang_start">Jam Mulai</label>
                                            <input type="time" class="form-control" id="pulang_start" name="pulang_start" value="<?= $settings['pulang_start'] ?>">
                                        </div>
                                        <div class="form-group">
                                            <label for="pulang_end">Jam Selesai</label>
                                            <input type="time" class="form-control" id="pulang_end" name="pulang_end" value="<?= $settings['pulang_end'] ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>