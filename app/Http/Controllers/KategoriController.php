<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use function Laravel\Prompts\confirm;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin mengahpus data ini');
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,'.$id,
            'deskripsi' => 'required|max:100|min:10'          
        ],[
            'nama_kategori.required'  => 'Nama Kategori Harus Diisi',
            'nama_kategori.unique' => 'Nama Kategori Sudah ada',
            'deskripsi.required' => 'Deskripsi harus Diisi',
            'deskripsi.max' => 'Deskripsi maximal 100 karakter',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter',
        ]);
       Kategori::updateOrCreate(
        ['id' => $id],
        [
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori),
            'deskripsi' => $request->deskripsi,
        ]
        );

        toast()->success('data berhasil disimpan');
        return redirect()-> route('master-data.kategori.index');
    }

    public function destroy(string $id){
      $kategori = Kategori::findOrfail($id);
      $kategori->delete();
      toast()->success('data berhasil dihapus');
      return redirect()-> route('master-data.kategori.index');
    }
}
