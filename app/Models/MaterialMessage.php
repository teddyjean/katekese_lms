<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialMessage extends Model
{
    protected $fillable = ['material_id', 'user_id', 'body'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
