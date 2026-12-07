<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kendaraan_id' => $this->kendaraan_id,
            'tanggal_servis' => $this->tanggal_servis?->format('Y-m-d'),
            'jenis_servis' => $this->jenis_servis,
            'keluhan' => $this->keluhan,
            'biaya' => $this->biaya,
            'status' => $this->status,
            'kendaraan' => new KendaraanResource(
                $this->whenLoaded('kendaraan')
            ),
        ];
    }
}