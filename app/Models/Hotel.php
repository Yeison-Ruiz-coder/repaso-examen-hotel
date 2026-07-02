<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Hotel extends Model
{
    use HasFactory, ApiQueryScopes;
    public $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'año',
        'category_id',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public $allowIncluded = ['rooms', 'category'];
    public $allowFilter = ['id', 'nombre', 'direccion', 'telefono', 'año', 'category_id'];
    public $allowSort = ['id', 'nombre', 'direccion', 'telefono', 'año', 'category_id'];
    public $allowcount = ['rooms', 'category'];
}
