<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelUser;

class User extends BaseController
{
    protected $ModelUser;

    public function __construct() {
        $this->ModelUser = new ModelUser    ();
        helper(['form', 'url']);
    }
    public function index()
    {
        $data = [
            'judul' => 'User',
            'menu' => 'user',
            'page' => 'backend/user/v_index',
            'users' => $this->ModelUser->findAll(),
        ];
        return view('backend/v_template', $data);
    }

    public function input () {
        $data = [
            'judul' => 'Input User',
            'menu' => 'input_user',
            'page' => 'backend/user/v_input',
            'users' => $this->ModelUser ->findAll(),
        ];
        return view('backend/v_template', $data);
    }

    public function insert()
    {
        $validation = \Config\Services::validation();

        
        // DATA ke model
        $data = [
            'nama_user'    => $this->request->getPost('nama_user'),
            'username'         => $this->request->getPost('username'),
            'password'      => $this->request->getPost('password'),
        ];

        // SIMPAN KE DATABASE 
        if (!$this->ModelUser->insert($data)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->ModelUser->errors());
        }


        return redirect()->to('/admin/user')->with('success', 'Data user berhasil disimpan.');
    }

     public function edit ($id_user) {
        $data = [
            'judul' => 'Edit User',
            'menu' => 'edit_user',
            'page' => 'backend/user/v_edit',
            'users' => $this->ModelUser->find($id_user ),
        ];
        return view('backend/v_template' ,$data);
    }

    public function update($id_user)
    {
        $validation = \Config\Services::validation();

        // Ambil data lama
        $user = $this->ModelUser->find($id_user);
        if (!$user) {
            throw  new \CodeIgniter\Exceptions\PageNotFoundException('Data user tidak ditemukan');
        }

        // Data utama
        $data = [
            'nama_user'    => $this->request->getPost('nama_user'),
            'username'         => $this->request->getPost('username'),
            'password'      => $this->request->getPost('password'),
        ];

        // PASSWORD opsional
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }


        // Update database
        if (!$this->ModelUser->update($id_user, $data)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->ModelUser->errors());
        }


         return redirect()->to('/admin/user')->with('success', 'Data user berhasil disimpan.');
    }

    public function delete($id_user)
    {
        // Ambil data user
        $user = $this->ModelUser->find($id_user);

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data user tidak ditemukan');
        }

        // Hapus foto jika ada
        if (!empty($user['foto'])) {
            $pathFoto = 'uploads/admin/' . $user['foto'];

            if (file_exists($pathFoto)) {
                unlink($pathFoto); // hapus file foto
            }
        }

        // Hapus data user dari database
        $this->ModelUser->delete($id_user);

        session()->setFlashdata('success', 'Data user berhasil dihapus.');
        return redirect()->to('/admin/user');
    }

    public function DetailData($id_user) {
        $data = [
            'judul' => 'Detail User',
            'menu' => 'detail_user',
            'page' => 'dashboard_user/v_detail',
            'users' => $this->ModelUser->find($id_user),
        ];
        return view('v_template_admin' ,$data); 
    }

}
