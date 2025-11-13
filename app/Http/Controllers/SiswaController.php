<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        $base_url = url('storage/upload/');

        $result = $siswas->map(function ($siswa) use ($base_url) {
            $foto_url = !empty($siswa->foto) 
                ? $base_url . '/' . $siswa->foto 
                : $base_url . '/default.jpg';

            return [
                'nis' => $siswa->nis,
                'namasiswa' => $siswa->namasiswa,
                'jk' => $siswa->jk,
                'alamat' => $siswa->alamat,
                'tanggallahir' => $siswa->tanggallahir,
                'foto' => $foto_url
            ];
        });

        return response()->json(['result' => $result]);
    }

    public function show($nis)
    {
        $siswa = Siswa::find($nis);

        if (!$siswa) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        // Jika foto berupa file
        if (!empty($siswa->foto) && Storage::exists('public/upload/' . $siswa->foto)) {
            $fotoPath = storage_path('app/public/upload/' . $siswa->foto);
            $fotoBase64 = base64_encode(file_get_contents($fotoPath));
        } else {
            $fotoBase64 = $siswa->foto; // Jika sudah base64
        }

        $response = [
            'nis' => $siswa->nis,
            'namasiswa' => $siswa->namasiswa,
            'jk' => $siswa->jk,
            'alamat' => $siswa->alamat,
            'tgllahir' => $siswa->tanggallahir,
            'foto' => $fotoBase64
        ];

        return response()->json($response);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nis' => 'required',
            'namasiswa' => 'required',
            'jk' => 'required',
            'alamat' => 'required',
            'tanggallahir' => 'required',
            'foto' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Decode base64 image
            $imageData = base64_decode($request->foto);
            $fileName = $request->nis . '_siswa.jpg';
            $filePath = 'public/upload/' . $fileName;

            // Save image to storage
            Storage::put($filePath, $imageData);

            // Create siswa record
            $siswa = Siswa::create([
                'nis' => $request->nis,
                'namasiswa' => $request->namasiswa,
                'jk' => $request->jk,
                'alamat' => $request->alamat,
                'tanggallahir' => $request->tanggallahir,
                'foto' => $fileName,
            ]);

            return response()->json(['message' => 'Berhasil menyimpan data']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menyimpan data: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nis' => 'required',
            'namasiswa' => 'required',
            'jk' => 'required',
            'alamat' => 'required',
            'tanggallahir' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $siswa = Siswa::find($request->nis);

            if (!$siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan'], 404);
            }

            $updateData = [
                'namasiswa' => $request->namasiswa,
                'jk' => $request->jk,
                'alamat' => $request->alamat,
                'tanggallahir' => $request->tanggallahir,
            ];

            // Update foto jika ada
            if ($request->has('foto') && !empty($request->foto)) {
                $imageData = base64_decode($request->foto);
                $fileName = $request->nis . '_siswa.jpg';
                $filePath = 'public/upload/' . $fileName;

                Storage::put($filePath, $imageData);
                $updateData['foto'] = $fileName;
            }

            $siswa->update($updateData);

            return response()->json(['message' => 'Data berhasil diubah']);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Data gagal diubah: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nis' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Parameter nis tidak valid'], 422);
        }

        $siswa = Siswa::find($request->nis);

        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Hapus file foto jika ada
        if (!empty($siswa->foto) && Storage::exists('public/upload/' . $siswa->foto)) {
            Storage::delete('public/upload/' . $siswa->foto);
        }

        $siswa->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}