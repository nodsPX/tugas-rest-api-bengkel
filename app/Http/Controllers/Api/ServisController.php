<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Http\Resources\ServisResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServisController extends Controller
{
    public function index()
    {
        $servis = Servis::with('kendaraan.pelanggan')
            ->latest()
            ->paginate(10);

        return ServisResource::collection($servis);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'tanggal_servis' => 'required|date',
            'jenis_servis' => 'required|string|max:255',
            'keluhan' => 'nullable|string',
            'biaya' => 'required|numeric|min:0',
            'status' => ['sometimes', Rule::in(['menunggu', 'proses', 'selesai'])],
        ]);

        $servis = Servis::create($validated);
        $servis->load('kendaraan.pelanggan');

        return (new ServisResource($servis))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Servis $servis)
    {
        $servis->load('kendaraan.pelanggan');

        return new ServisResource($servis);
    }

    public function update(Request $request, Servis $servis)
    {
        $validated = $request->validate([
            'kendaraan_id' => 'sometimes|required|exists:kendaraans,id',
            'tanggal_servis' => 'sometimes|required|date',
            'jenis_servis' => 'sometimes|required|string|max:255',
            'keluhan' => 'sometimes|nullable|string',
            'biaya' => 'sometimes|required|numeric|min:0',
            'status' => ['sometimes', Rule::in(['menunggu', 'proses', 'selesai'])],
        ]);

        $servis->update($validated);
        $servis->load('kendaraan.pelanggan');

        return new ServisResource($servis);
    }

  public function destroy(Servis $servis)
{
    $servis->delete();

    return response()->noContent();
}
}
