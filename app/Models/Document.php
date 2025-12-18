<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'cud',
        'user_id',
        'container_id',
        'type_id',
    ];

    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }
}
