<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Image;

class AuthController extends Controller
{
    public function index()
    {
        $pelanggan = User::all();
 
        return $pelanggan->toJson();
    }

    public function register(Request $request)
    {
    	$request->validate([
    		'name' => ['required'],
    		'email' => ['required', 'email', 'unique:users'],
    		'password' => ['required', 'min:3', 'confirmed'],
    	]);

    	User::create([
    		'name' => $request->name,
    		'email' => $request->email,
    		'password' => Hash::make($request->password),
            'nohp' => $request->nohp,
            'alamat' => $request->alamat,
            'role' => 'user',
            'foto' => $request->foto,
    	]);

    	$msg = [
            'success' => true,
            'message' => 'Register successfully!'
        ];
 
        return response()->json($msg);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return response()->json(Auth::user(), 200);
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.']
        ]);

        $msg = [
            'success' => true,
            'message' => 'Login successfully!'
        ];
 
        return response()->json($msg);
    }

    public function logout()
    {
        Auth::logout();

        $msg = [
            'success' => true,
            'message' => 'Logout successfully!'
        ];
 
        return response()->json($msg);
    }

    public function getPelanggan($id) // for edit and show
    {
        $pelanggan = User::find($id);
 
        return $pelanggan->toJson();
    }
 
    public function update(Request $request, $id)
    {
        $pelanggan = User::find($id);

        $this->validate($request,[
          'name' => 'required',
          'nohp' => 'required',
          'alamat' => 'required',
          'foto' => 'required',
        ]);

        $currentFoto = $pelanggan->foto;

        if($request->foto != $currentFoto) {
            $name = time().'.' . explode('/', explode(':', substr($request->foto, 0, strpos($request->foto, ';')))[1])[1];
            Image::make($request->foto)->save(public_path('fotopelanggan/').$name);
            $request->merge(['foto' => $name]);

            $userFoto = public_path('fotopelanggan/').$currentFoto;

            if(file_exists($userFoto)){
                @unlink($userFoto);
            }
        }

        $pelanggan->name = $request->name;
        $pelanggan->nohp = $request->nohp;
        $pelanggan->alamat = $request->alamat;
        $pelanggan->foto = $request->foto;
        $pelanggan->save();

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
