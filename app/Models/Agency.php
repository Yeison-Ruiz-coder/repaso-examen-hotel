<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Agency extends Model
{
    use HasFactory , ApiQueryScopes;
    protected $fillable = [
        'nombre_persona',
        'codigo',
        'direccion',
        'nombre',
    ];

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'agencies_rooms');
    }

    public $allowIncluded = ['rooms'];
    public $allowFilter = ['id', 'nombre_persona','codigo','direccion','nombre'];
    public $allowSort = ['id', 'nombre_persona','codigo','direccion','nombre'];
    public $allowcount = ['rooms'];

}
