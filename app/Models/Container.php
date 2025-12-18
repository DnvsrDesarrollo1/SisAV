<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Container extends Model
{
    //
    protected $fillable = [
        'area',
        'name',
        'description',
        'color',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}
