<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorMessage extends Model
{
    protected $table = 'director_messages';

    protected $fillable = ['name', 'role', 'message', 'photo'];

    public static function current(): ?static
    {
        return static::query()->first();
    }
}
