<?php

namespace App\Models;

use CodeIgniter\Model;

class SekolahModel extends Model
{
    protected $table = 'sekolah';

    protected $primaryKey = 'id';

    protected $allowedFields = [

        'nama_sekolah',
        'npsn',
        'jenjang',
        'status',
        'kecamatan',
        'kelurahan',
        'alamat',
        'latitude',
        'longitude',
        'telepon',
        'email',
        'website',
        'akreditasi',
        'foto'

    ];
}