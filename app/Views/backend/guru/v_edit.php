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
              <?php echo form_open_multipart('admin/guru/updatedata/' . $guru['id_guru']) ?>

              <div class="row">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Nama guru</label>
                    <input name="nama_guru" value="<?= $guru['nama_guru'] ?>" placeholder="Nama Guru" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('nama_guru') ? $validation->getError('nama_guru') : '' ?></p>
                  </div>                        
                  </div>
                  <div class="col-sm-4">
                  <div class="form-group">
                    <label>NIP</label>
                    <input name="nip" value="<?= $guru['nip'] ?>" placeholder="NIP" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('nip') ? $validation->getError('nip') : '' ?></p>
                  </div>
                  </div>
                  <div class="col-sm-4">
                  <div class="form-group">
                    <label>Email</label>
                    <input name="email" value="<?= $guru['email'] ?>" placeholder="Email" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('email') ? $validation->getError('email') : '' ?></p>
                  </div>
               </div>
              </div>
               <div class="row">
                  <div class="col-sm-6">
                  <div class="form-group">
                    <label>jenis kelamin</label>
                    <input name="jenis_kelamin" value="<?= $guru['jenis_kelamin'] ?>" placeholder="jenis_kelamin" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('jenis_kelamin') ? $validation->getError('jenis_kelamin') : '' ?></p>
                  </div>                        
                  </div>

                  <div class="col-sm-6">
                  <div class="form-group">
                    <label>no hp</label>
                    <input name="no_hp" value="<?= $guru['no_hp'] ?>" placeholder="no_hp" class="form-control">
                    <p class="text-danger"><?= $validation->hasError('no_hp') ? $validation->getError('no_hp') : '' ?></p>
                  </div>                        
                  </div>
                </div> 
                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group">
                    <label>alamat</label>
                    <textarea name="alamat" placeholder="alamat" class="form-control"><?= $guru['alamat'] ?></textarea>
                    <p class="text-danger"><?= $validation->hasError('alamat') ? $validation->getError('alamat') : '' ?></p>
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-3">
                    <div class="col-sm-12 text-center mb-4">
                    <img src="<?= base_url('uploads/guru/' . $guru['foto']) ?>" 
                         width="200px" class="img-thumbnail">
                    </div>
                </div>
                  <div class="col-sm-3">
                    <div class="form-group">
                      <input name="foto" type="file" accept="image/*" class="form-control <?= isset(session('errors')['foto']) ? 'is-invalid' : '' ?>" placeholder="masukan foto">
                      <div class="invalid-feedback">
                          <?= session('errors')['foto'] ?? '' ?>
                      </div>
                    </div>
                  </div>
                </div>  
                  
            <button class="btn btn-primary btn-flat" type="submit">Simpan</button>
            <a href="<?= base_url('admin/guru') ?>"class="btn btn-success btn-flat">Kembali</a>

              <?php echo form_close() ?>

        </div>
    </div>
</div>