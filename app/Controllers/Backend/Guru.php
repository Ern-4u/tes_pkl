<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelGuru;

class Guru extends BaseController
{
    protected $modelGuru;

    

    public function __construct()
    {
        $this->modelGuru = new ModelGuru();
        helper('form');
    }

    public function index()
    {
        $data = [
            'judul' => 'Data Guru',
            'menu' => 'guru',
            'page' => 'backend/guru/v_index',
            'guru' => $this->modelGuru->findAll()
        ];
        return view('backend/v_template', $data);
    }

    public function input()
    {
        $data = [
            'judul' => 'Tambah Data Guru',
            'menu' => 'guru',
            'page' => 'backend/guru/v_input',
            'guru' => $this->modelGuru->findAll()
        ];
        return view('backend/v_template', $data);
    }

    public function insert()
    {
        // Ambil file foto dari form
        $file = $this->request->getFile('foto');
        $newName = $file->getRandomName();
    // Siapkan data untuk disimpan
        $data = [
            'nama_guru' => $this->request->getPost('nama_guru'),
            'nip' => $this->request->getPost('nip'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'email' => $this->request->getPost('email'),
            'foto' => $newName
        ];

        // Validasi data
        if (!$this->modelGuru->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $this->modelGuru->errors());
        }
        

       // SIMPAN KE DATABASE (TANPA MOVE FOTO)
        if (!$this->modelGuru->insert($data)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->modelGuru->errors());
        }
        // Move file setelah data berhasil disimpan
        $file->move('uploads/guru/', $newName);

        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil disimpan.');
    }

    public function edit($id_guru)
    {
        $data = [
            'judul' => 'Edit Data Guru',
            'menu' => 'guru',
            'page' => 'backend/guru/v_edit',
            'guru' => $this->modelGuru->find($id_guru)
        ];
        return view('backend/v_template', $data);
    }

    public function update($id_guru)
    {
        // Ambil data lama
        $guru = $this->modelGuru->find($id_guru);
        if (!$guru) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data admin tidak ditemukan');
        }

        // Ambil file foto
        $file = $this->request->getFile('foto');

        $data = [
            'nama_guru' => $this->request->getPost('nama_guru'),
            'nip' => $this->request->getPost('nip'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'email' => $this->request->getPost('email'),
        ];

        // Validasi data
        if (!$this->modelGuru->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $this->modelGuru->errors());
        }

        $fotoBaru = null;

        if ($file->getError() != 4) { 
            // Upload foto baru
            $fotoBaru = $file->getRandomName();
            $data['foto'] = $fotoBaru; // update foto di DB
        } else {
            // Tidak pilih foto baru → tetap pakai foto lama
            $data['foto'] = $guru['foto'];
        }

        // Update database
        if (!$this->modelGuru->update($id_guru, $data)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->modelGuru->errors());
        }

        // Jika ada foto baru → hapus lama → upload baru
        if ($fotoBaru) {

            // Hapus foto lama
            if (!empty($guru['foto']) && file_exists('uploads/guru/' . $guru['foto'])) {
                unlink('uploads/guru/' . $guru['foto']);
            }

            // Upload foto baru
            $file->move('uploads/guru/', $fotoBaru);
        }
        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function delete($id_guru): ResponseInterface
    {
            // Ambil data guru
            $guru = $this->modelGuru->find($id_guru);
            if (!$guru) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Data guru tidak ditemukan');
            }
            // Hapus foto dari folder uploads
            if (!empty($guru['foto']) && file_exists('uploads/guru/' . $guru['foto'])) {
                unlink('uploads/guru/' . $guru['foto']);
            }   
        $this->modelGuru->delete($id_guru);
        return redirect()->to('/admin/guru')->with('success', 'Data guru berhasil dihapus.');
    }

    public function detail($id_guru)
    {
        $data = [
            'judul' => 'Detail Data Guru',
            'menu' => 'guru',
            'page' => 'backend/guru/v_detail',
            'guru' => $this->modelGuru->find($id_guru)
        ];
        return view('backend/v_template', $data);
    }

    public function import()
    {
        $validation = \Config\Services::validation();
        $valid = $this->validate([
            'fileexcel' => [
                'rules' => 'uploaded[fileexcel]|ext_in[fileexcel,xls,xlsx]',
                'errors' => [
                    'uploaded' => 'Pilih file Excel terlebih dahulu.',
                    'ext_in' => 'Ekstensi file harus .xls atau .xlsx'
                ]
            ]
        ]);

        if (!$valid) {
            // Jika validasi gagal, kembali ke halaman sebelumnya dengan pesan error
            session()->setFlashdata('error', $validation->getError('fileexcel'));
            return redirect()->to('/siswa');
        }

        $file = $this->request->getFile('fileexcel');
        $ext = $file->getClientExtension();

        // Tentukan format reader berdasarkan ekstensi
        if ($ext == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        $spreadsheet = $reader->load($file);
        // Ambil data dari sheet aktif dan ubah menjadi array
        $data = $spreadsheet->getActiveSheet()->toArray();

        $ModelGuru = new ModelGuru();
        $jumlahData = 0;

        // Looping data mulai dari baris ke-2 (index 1) karena baris 1 biasanya adalah Header
        foreach ($data as $key => $row) {
            if ($key == 0) {
                continue; // Skip header
            }

            // Pastikan baris tidak kosong
            if (!empty($row[0])) {
                $ModelGuru->insert([
                    'nama'  => $row[0], // Kolom A di Excel
                    'nip'   => $row[1], // Kolom B di Excel
                    'no_hp' => $row[2], // Kolom C di Excel
                    'alamat' => $row[3], // Kolom D di Excel
                    'jenis_kelamin' => $row[4], // Kolom E di Excel
                    'email' => $row[5], // Kolom F di Excel
                    'foto' => 'default.jpg', // Set foto default jika tidak ada kolom untuk foto

                ]);
                $jumlahData++;
            }
        }

        session()->setFlashdata('success', "$jumlahData Data berhasil diimport!");
        return redirect()->to('/admin/guru');
    }
}

