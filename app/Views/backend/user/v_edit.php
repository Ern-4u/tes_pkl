<div class="col-md-12">
    <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><?= $judul ?></h3>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body">
              <?php 
              session();
              $validation = \Config\Services::validation();
              ?>
              <?php echo form_open_multipart('admin/user/update/' . $users['id_user']) ?>

              <div class="row">
                  <div class="col-sm-3">
                  <div class="form-group">
                    <label>Nama User</label>
                    <input name="nama_user" value="<?= $users['nama_user'] ?>" placeholder="Nama User" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('nama_user') ? $validation->getError('nama_user') : '' ?></p>
                  </div>
                  </div>
                  <div class="col-sm-3">
                  <div class="form-group">
                    <label>Username</label>
                    <input name="username" value="<?= $users['username'] ?>" placeholder="Username" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('username') ? $validation->getError('username') : '' ?></p>
                  </div>
                  </div>
                  <div class="col-sm-3">
                  <div class="form-group">
                    <label>Password</label>
                    <input name="password" value="<?= old('password') ?>" placeholder="Password" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('password') ? $validation->getError('password') : '' ?></p>
                  </div>                        
                  </div>
                  </div>
                  
            <button class="btn btn-primary btn-flat" type="submit">Simpan</button>
            <a href="<?= base_url('admin/user') ?>"class="btn btn-success btn-flat">Kembali</a>

              <?php echo form_close() ?>

        </div>
    </div>
</div>