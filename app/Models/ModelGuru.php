<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelGuru extends Model
{
    protected $table            = 'tbl_guru';
    protected $primaryKey       = 'id_guru';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_guru',
        'nip',
        'jenis_kelamin',
        'alamat',
        'no_telp',
        'email',
        'foto'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    // Validation
    protected $validationRules      = [
        'nama_guru' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required|numeric|min_length[10]|max_length[15]',
        'foto' => 'uploaded[foto]',
        'email' => 'valid_email'
    ];
    protected $validationMessages   = [
        'nama_guru' => [
            'required' => 'Nama guru harus diisi.'
        ],
        'jenis_kelamin' => [
            'required' => 'Jenis kelamin harus dipilih.'
        ],
        'alamat' => [
            'required' => 'Alamat harus diisi.'
        ],
        'no_hp' => [
            'required' => 'Nomor HP harus diisi.',
            'numeric' => 'Nomor HP harus berupa angka.',
            'min_length' => 'Nomor HP minimal 10 digit.',
            'max_length' => 'Nomor HP maksimal 15 digit.'
        ],
        'foto' => [
            'uploaded' => 'Foto harus diunggah.',
        ],
        'email' => [
            'valid_email' => 'Email tidak valid.'
        ]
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
}
