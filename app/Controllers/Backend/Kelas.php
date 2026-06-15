<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelKelas;
use App\Models\ModelGuru;

class Kelas extends BaseController

{
    protected $ModelKelas;
    protected $ModelGuru;

    public function __construct() {
        $this->ModelKelas = new ModelKelas();
        $this->ModelGuru = new ModelGuru();
        helper(['form', 'url']);
    }
    public function index()
    {
       $data = [
        'judul' => 'Kelas',
        'menu' => 'kelas',
        'page' => 'backend/v_kelas',
        'kelas' => $this->ModelKelas->findAll() ,
        'detail_wali_kelas' => $this->ModelKelas->getKelasWithGuru(),
        'guru' => $this->ModelGuru->findAll(),
        ];

        return view('backend/v_template', $data);
    }

   

    public function insert()
    {
        $data = [
            'kelas'  => $this->request->getPost('kelas'),
            'tingkat'  => $this->request->getPost('tingkat'),
            'id_guru'  => $this->request->getPost('id_guru'),
        ];

        if (!$this->ModelKelas->insert($data)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->ModelKelas->errors());
        }

        session()->setFlashdata('success', 'Data kelas berhasil disimpan.');
        return redirect()->to('/admin/kelas');
    }

    public function update($id_kelas)
    {
        $data = [
            'id_kelas' => $id_kelas,
            'kelas'  => $this->request->getPost('kelas'),
            'id_guru'  => $this->request->getPost('id_guru'),
            'tingkat'  => $this->request->getPost('tingkat'),
        ];

        if (!$this->ModelKelas->update($id_kelas, $data)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->ModelKelas->errors());
        }

        session()->setFlashdata('success', 'Data kelas berhasil Edit.');
        return redirect()->to('/admin/kelas');
    }

     public function delete($id_kelas)
    {
        $kelas = $this->ModelKelas->getKelasWithTingkat();
        $data = [
            'id_kelas' => $id_kelas,
        ];

        if (!$this->ModelKelas->delete($data )) {
            return redirect()->back()->withInput()
                ->with('errors', $this->ModelKelas->errors());
        }

        session()->setFlashdata('success', 'Data kelas berhasil disimpan.');
        return redirect()->to('/admin/kelas');
    }
}
