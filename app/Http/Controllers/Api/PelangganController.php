<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Http\Resources\PelangganResource;
use Illuminate\Http\Request;    

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::with('kendaraans')
            ->latest()
            ->paginate(10);

        return PelangganResource::collection($pelanggans);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pelanggan = Pelanggan::create($validated);

        return (new PelangganResource($pelanggan))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('kendaraans');

        return new PelangganResource($pelanggan);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'no_hp' => 'sometimes|required|string|max:20',
            'alamat' => 'sometimes|required|string',
        ]);

        $pelanggan->update($validated);

        return new PelangganResource($pelanggan);
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return response()->noContent();
    }
}
