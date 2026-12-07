<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KendaraanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pelanggan_id' => $this->pelanggan_id,
            'merk' => $this->merk,
            'tipe' => $this->tipe,
            'nomor_polisi' => $this->nomor_polisi,
            'tahun' => $this->tahun,
            'pelanggan' => new PelangganResource(
                $this->whenLoaded('pelanggan')
            ),
            'servis' => ServisResource::collection(
                $this->whenLoaded('servis')
            ),
        ];
    }
}