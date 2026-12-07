<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Http\Resources\KendaraanResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::with(['pelanggan', 'servis'])
            ->latest()
            ->paginate(10);

        return KendaraanResource::collection($kendaraans);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'merk' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'nomor_polisi' => 'required|string|max:20|unique:kendaraans,nomor_polisi',
            'tahun' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        $kendaraan = Kendaraan::create($validated);
        $kendaraan->load('pelanggan');

        return (new KendaraanResource($kendaraan))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load(['pelanggan', 'servis']);

        return new KendaraanResource($kendaraan);
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'sometimes|required|exists:pelanggans,id',
            'merk' => 'sometimes|required|string|max:100',
            'tipe' => 'sometimes|required|string|max:100',
            'nomor_polisi' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('kendaraans', 'nomor_polisi')->ignore($kendaraan->id),
            ],
            'tahun' => 'sometimes|nullable|integer|min:1900|max:' . (date('Y') + 1),
        ]);

        $kendaraan->update($validated);
        $kendaraan->load('pelanggan');

        return new KendaraanResource($kendaraan);
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return response()->noContent();
    }
}
