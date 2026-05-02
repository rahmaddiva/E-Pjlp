<?php

namespace App\Models;

use CodeIgniter\Model;

class PermohonanDispensasiModel extends Model
{
    protected $table            = 'permohonan_dispensasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'user_id',
        'bulan_tahun',
        'alasan',
        'status',
        'batas_waktu_buka'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
