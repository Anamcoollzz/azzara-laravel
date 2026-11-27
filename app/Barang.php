<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = "barang";
    protected $primaryKey ="id";
    protected $fillable = ['nm_brg', 'jns_brg', 'harga', 'stok', 'deskripsi', 'foto'];
    public $timestamps = false;
}
