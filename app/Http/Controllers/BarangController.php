<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Barang;
use Image;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
 
        return $barang->toJson();
    }
 
    public function store(Request $request)
    {
        $this->validate($request,[
          'nm_brg' => 'required',
          'jns_brg' => 'required',
          'harga' => 'required',
          'stok' => 'required',
          'deskripsi' => 'required',
          'foto' => 'required',
        ]);

        if($request->foto) {
            $name = time().'.' . explode('/', explode(':', substr($request->foto, 0, strpos($request->foto, ';')))[1])[1];
            Image::make($request->foto)->save(public_path('fotobarang/').$name);
            $request->merge(['foto' => $name]);
        }

        Barang::create($request->all());

        $msg = [
            'success' => true,
            'message' => 'Data Barang Berhasil Disimpan!'
        ];
 
        return response()->json($msg);
    }
 
    public function getBarang($id) // for edit and show
    {
        $barang = Barang::find($id);
 
        return $barang->toJson();
    }
 
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);

        $this->validate($request,[
          'nm_brg' => 'required',
          'jns_brg' => 'required',
          'harga' => 'required',
          'stok' => 'required',
          'deskripsi' => 'required',
          'foto' => 'required',
        ]);

        $currentFoto = $barang->foto;

        if($request->foto != $currentFoto) {
            $name = time().'.' . explode('/', explode(':', substr($request->foto, 0, strpos($request->foto, ';')))[1])[1];
            Image::make($request->foto)->save(public_path('fotobarang/').$name);
            $request->merge(['foto' => $name]);

            $userFoto = public_path('fotobarang/').$currentFoto;

            if(file_exists($userFoto)){
                @unlink($userFoto);
            }
        }

        $barang->update($request->all());

        $msg = [
            'success' => true,
            'message' => 'Data Barang Berhasil Diubah!'
        ];
 
        return response()->json($msg);
    }
 
    public function delete($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        
        $currentFoto = $barang->foto;
        $userFoto = public_path('fotobarang/').$currentFoto;

        if(file_exists($userFoto)) {
            @unlink($userFoto);
        }

        $msg = [
            'success' => true,
            'message' => 'Data Barang Berhasil Dihapus!'
        ];
 
        return response()->json($msg);
    }
}
