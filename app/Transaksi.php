<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = "transaksi";
    protected $primaryKey ="id";
    protected $fillable = ['id_brg', 'id_pelanggan', 'jml_beli'];
    public $timestamps = false;
}
