<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiQueryScopes;

class Category extends Model
{
    use HasFactory, ApiQueryScopes;
    protected $fillable = [
        'iva',
        'descripcion',
        'codigo',
    ];

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public $allowIncluded = ['hotels'];
    public $allowFilter = ['id', 'iva', 'descripcion', 'codigo'];
    public $allowSort = ['id', 'iva', 'descripcion', 'codigo'];
    public $allowcount = ['hotels'];

    
}
