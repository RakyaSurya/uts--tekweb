<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Foundation\Exceptions\RegisterErrorViewPaths;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        confirmDelete('Hapus Data', 'Apakah anda yakin ingin menghapus data ini?');
        return view('product.index',compact('products'));
    }
    public function store(Request $request)
    {
        $id = $request->id;
        $product = Product::find($id);
        $request->validate([
            'nama_product'  =>'required|unique:products,nama_produk,' .$id,
            'harga_jual'    =>'required|numeric|min:0',
            'harga_beli_pokok'  =>'required|numeric|min:0',
            'kategori_id'   =>'required|exists:kategoris,id',
            'stock'         =>'required|numeric|min:0',
            'stock_minimal' =>'required|numeric|min:0',
        ],[
            'nama_product.required' => 'Nama Produk harus Diisi' ,
            'nama_product.unique'   => 'Nama Produk sudah ada',
            'harga_jual.required'   => 'Harga jual harus Diisi',
            'harga_jual.numeric'    => 'Harga jual harus berupa angka',
            'harga_jual.min'        => 'harga jual minimal 0',
            'harga_beli_pokok.required' => 'Harga beli pokok harus diisi',
            'harga_beli_pokok.numeric'  => 'Harga beli pokok harus berupa angka',
            'harga_beli_pokok.min'      => 'Harga beli pokok minimal 0',
            'kategori_id.required'      => 'Kategori harus diisi',
            'kategori_id.exists'        => 'Kategori tidak valid',
            'stock.required'            => 'Stock harus diisi',
            'stock.numeric'             => 'Stock harus berupa angka',           
        ]);

        $newRequest = [
                'id' => $id,
                'nama_produk' => $request->nama_product,
                'harga_jual'    => $request->harga_jual,
                'harga_beli_pokok' => $request->harga_beli_pokok,
                'kategori_id'   => $request->kategori_id,
                'stock'     => $request->stock,
                'stock_minimal'   => $request->stock_minimal,
                'is_active' => $request->is_active ? true : false,
        
        ];
        if (!$id || empty($product->sku)) {
            $newRequest['sku'] = Product::nomorSku();           
        }
            Product::updateOrCreate(
            ["id" => $id],
            $newRequest
        );
        toast()->success('Data Berhasil di Simpan');
        return redirect()->route('master-data.product.index');

    }
    public function destroy(string $id) {
        $product = Product::find($id);
        $product->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.product.index');      
    }
}