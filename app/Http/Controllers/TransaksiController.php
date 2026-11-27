<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Transaksi;
use App\Barang;
use App\User;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::join('barang', 'barang.id' ,'=', 'transaksi.id_brg')
        			 ->join('users', 'users.id', '=', 'transaksi.id_pelanggan')->get();
 
        return $transaksi->toJson();
    }
 
    public function store(Request $request)
    {
        $this->validate($request,[
          'id_brg' => 'required',
          'id_pelanggan' => 'required',
          'jml_beli' => 'required',
        ]);

        Transaksi::create($request->all());

        $barang = Barang::findOrFail($request->id_brg);
        $barang->stok -= $request->jml_beli;
        $barang->save();

        $msg = [
            'success' => true,
            'message' => 'Data Transaksi Berhasil Disimpan!'
        ];
 
        return response()->json($msg);
    }
}
