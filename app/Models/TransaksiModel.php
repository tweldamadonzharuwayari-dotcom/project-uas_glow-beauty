<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'no_struk';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['no_struk', 'kode_toko', 'tanggal', 'waktu', 'kasir', 'id_user', 'diskon', 'tunai'];
}
