<div class="card">
  <div class="card-header">
    <h3 class="card-title">Data Kelas</h3>
    <button type="button" class="btn btn-sm btn-success float-right" data-toggle="modal" data-target="#modalTambah">
      Tambah Data
    </button>
  </div>
  <div class="card-body">
    <table id="example1" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nama Kelas</th>
          <th>Tingkat</th>
          <th>Wali Kelas</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kelas as $k) : ?>
          <tr>
            <td><?= $k['kelas'] ?></td>
            <td><?= $k['tingkat'] ?></td>
            <td>
              <?= isset($k['nama_guru']) ? $k['nama_guru'] : 'Belum Set' ?>
            </td>
            <td>

              <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalEdit<?= $k['id_kelas'] ?>">
                Edit
              </button>
              <a href="<?= base_url('admin/kelas/delete/' . $k['id_kelas']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?> 
      </tbody>
    </table>
  </div>
  </div>

  <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Data Kelas</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/kelas/insert') ?>" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" required placeholder="Contoh: X IPA 1">
          </div>
          <div class="form-group">
            <label>Tingkat</label>
            <select name="tingkat" class="form-control" required>
              <option value="">-- Pilih Tingkat --</option>
              <option value="10">10</option>
              <option value="11">11</option>
              <option value="12">12</option>
            </select>
          </div>
          <div class="form-group">
            <label>Wali Kelas</label>
            <select name="id_guru" class="form-control" required>
              <option value="">-- Pilih Wali Kelas --</option>
              <?php foreach ($guru as $g) : ?>
                <option value="<?= $g['id_guru'] ?>"><?= $g['nama_guru'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($kelas as $k) : ?>
<div class="modal fade" id="modalEdit<?= $k['id_kelas'] ?>" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel<?= $k['id_kelas'] ?>" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditLabel<?= $k['id_kelas'] ?>">Edit Data Kelas</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?= base_url('admin/kelas/update/' . $k['id_kelas']) ?>" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" name="kelas" class="form-control" value="<?= $k['kelas'] ?>" required>
          </div>
          <div class="form-group">
            <label>Tingkat</label>
            <select name="tingkat" class="form-control" required>
              <option value="10" <?= ($k['tingkat'] == '10') ? 'selected' : '' ?>>10</option>
              <option value="11" <?= ($k['tingkat'] == '11') ? 'selected' : '' ?>>11</option>
              <option value="12" <?= ($k['tingkat'] == '12') ? 'selected' : '' ?>>12</option>
            </select>
          </div>
          <div class="form-group">
            <label>Wali Kelas</label>
            <select name="id_guru" class="form-control" required>
              <option value="">-- Pilih Wali Kelas --</option>
              <?php foreach ($guru as $g) : ?>
                <option value="<?= $g['id_guru'] ?>" <?= ($k['id_guru'] == $g['id_guru']) ? 'selected' : '' ?>><?= $g['nama_guru'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>