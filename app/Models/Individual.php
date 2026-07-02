<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Individual extends Model
{
    use HasFactory, ApiQueryScopes;
    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'codigo',
    ];

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'individuals_rooms');
    }

    public $allowIncluded = ['rooms'];
    public $allowFilter = ['id', 'nombre', 'direccion', 'telefono', 'codigo'];
    public $allowSort = ['id', 'nombre', 'direccion', 'telefono', 'codigo'];
    public $allowcount = ['rooms'];
}
