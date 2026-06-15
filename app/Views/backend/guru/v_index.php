<div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with default features</h3>
                <a href="<?= base_url('admin/guru/input') ?>" class="btn btn-sm btn-success float-right">Tambah Data</a>
                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalImport">
                Import Data
              </button>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Alamat</th>
                    <th>No hp</th>
                    <th>Email</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                  
                    <?php foreach ($guru as $g) : ?>
                      <tr>
                      <td><?= $g['nama_guru'] ?></td>
                      <td><?= $g['nip'] ?></td>
                      <td><?= $g['alamat'] ?></td>
                      <td><?= $g['no_hp'] ?></td>
                      <td><?= $g['email'] ?></td>
                      <td>
                        <a href="<?= base_url('admin/guru/edit/' . $g['id_guru']) ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="<?= base_url('admin/guru/delete/' . $g['id_guru']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus guru ini?')">Delete</a>
                        <a href="<?= base_url('admin/guru/detail/' . $g['id_guru']) ?>" class="btn btn-sm btn-info">Detail</a>
                      </td>
                      </tr>
                    <?php endforeach; ?> 
                  
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->

<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalImportLabel">Import Data Guru</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/guru/import') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="fileexcel">File Excel (.xls / .xlsx)</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="fileexcel" name="fileexcel" accept=".xls,.xlsx" required>
                                    <label class="custom-file-label" for="fileexcel">Pilih file</label>
                                </div>
                            </div>
                            <small class="text-muted">Pastikan format kolom: A=Nama, B=NIS, C=Kelas</small>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Import Sekarang</button>
                    </div>
                </form>
    </div>
  </div>
</div>



            