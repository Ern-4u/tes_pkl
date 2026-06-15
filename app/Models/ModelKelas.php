<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelKelas extends Model
{
    protected $table            = 'tbl_kelas';
    protected $primaryKey       = 'id_kelas';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kelas',
        'tingkat',
        'id_guru',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'kelas' => 'required',
        'tingkat' => 'required',
        'id_guru' => 'required|numeric',
    ];
    protected $validationMessages   = [
        'kelas' => [
            'required' => 'Nama kelas harus diisi.'
        ],
        'tingkat' => [
            'required' => 'Tingkat kelas harus diisi.'
        ],
        'id_guru' => [
            'required' => 'Guru wali harus dipilih.',
            'numeric' => 'Guru wali harus berupa angka.'
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    // Relasi ke tabel kelas
    public function getKelasWithGuru()
    {
        return $this->select('tbl_kelas.*, tbl_guru.nama_guru')
                    ->join('tbl_guru', 'tbl_guru.id_guru = tbl_kelas.id_guru')
                    ->findAll();
    }

    // Relasi satu data
    public function getDetailguru($id_guru)
    {
        return $this->select('tbl_kelas.*, tbl_guru.nama_guru')
                    ->join('tbl_guru', 'tbl_guru.id_guru = tbl_kelas.id_guru')
                    ->where('tbl_guru.id_guru', $id_guru)
                    ->first();
    }

}
