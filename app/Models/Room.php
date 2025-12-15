<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Semua kolom boleh diisi kecuali ID

    // Relasi: Kamar punya banyak kontrak
    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    // Relasi: Kamar punya banyak barang inventaris
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    // Helper: Cek apakah kamar ada penghuni aktif sekarang
    public function activeContract()
    {
        return $this->hasOne(Contract::class)->where('status', 'active');
    }
}