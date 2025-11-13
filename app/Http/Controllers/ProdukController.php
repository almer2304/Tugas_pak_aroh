<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $idproduk = $request->get('id_produk');
        
        $query = Produk::query();
        
        if ($idproduk) {
            $query->where('idproduk', $idproduk);
        }
        
        $produks = $query->orderBy('idproduk', 'DESC')->get();
        
        return response()->json(['result' => $produks]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idproduk' => 'required',
            'namaproduk' => 'required',
            'jumlah' => 'required|integer',
            'harga' => 'required|numeric',
            'barcode' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Decode base64 barcode image
            $imageData = base64_decode($request->barcode);
            $fileName = $request->idproduk . 'produk.jpg';
            $filePath = 'public/uploadproduk/' . $fileName;

            // Save barcode image to storage
            Storage::put($filePath, $imageData);

            // Create produk record
            $produk = Produk::create([
                'idproduk' => $request->idproduk,
                'namaproduk' => $request->namaproduk,
                'jumlah' => $request->jumlah,
                'harga' => $request->harga,
                'barcode' => $fileName,
            ]);

            return response()->json(['message' => 'Berhasil menyimpan data produk']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menyimpan data produk: ' . $e->getMessage()], 500);
        }
    }
}