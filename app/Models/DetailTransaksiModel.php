<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table            = 'detail_transaksi';
    protected $primaryKey       = 'no_struk'; // PK gabungan (no_struk + kode_produk)
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['no_struk', 'kode_produk', 'qty', 'subtotal_item'];
}
