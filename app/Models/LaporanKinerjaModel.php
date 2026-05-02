<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanKinerjaModel extends Model
{
    protected $table            = 'laporan_kinerja';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'user_id',
        'tanggal',
        'deskripsi_kegiatan',
        'foto_dukung',
        'status_paraf',
        'catatan_verifikator'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
