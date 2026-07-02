<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Room extends Model
{
    use HasFactory, ApiQueryScopes;
    protected $fillable = [
        'tipo',
        'codigo',
        'fecha_inicio',
        'fecha_fin',
        'hotel_id',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function agencies()
    {
        return $this->belongsToMany(Agency::class, 'agencies_rooms');
    }

    public function individuals()
    {
        return $this->belongsToMany(Individual::class, 'individuals_rooms');
    }

    public $allowIncluded = ['hotel', 'agencies', 'individuals'];
    public $allowFilter = ['id', 'tipo', 'codigo', 'fecha_inicio', 'fecha_fin', 'hotel_id'];
    public $allowSort = ['id', 'tipo', 'codigo', 'fecha_inicio', 'fecha_fin', 'hotel_id'];
    public $allowcount = ['hotel', 'agencies', 'individuals'];
}
