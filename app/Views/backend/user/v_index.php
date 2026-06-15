<div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with default features</h3>
                <a href="<?= base_url('admin/user/input') ?>" class="btn btn-sm btn-success float-right">Tambah Data</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Nama User</th>
                    <th>Username</th>
                  </tr>
                  </thead>
                  <tbody>
                  
                    <?php foreach ($users as $u) : ?>
                      <tr>
                      <td><?= $u['nama_user'] ?></td>
                      <td><?= $u['username'] ?></td>
                      <td>
                        <a href="<?= base_url('admin/user/edit/' . $u['id_user']) ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="<?= base_url('admin/user/delete/' . $u['id_user']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">Delete</a>
                      </td>
                      </tr>
                    <?php endforeach; ?> 
                  
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->