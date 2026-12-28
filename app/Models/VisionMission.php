<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisionMission extends Model
{
    protected $table = 'vision_missions';

    protected $fillable = ['vision', 'missions'];

    protected function casts(): array
    {
        return [
            'vision' => 'string',
            'missions' => 'array',
        ];
    }

    public static function current(): ?static
    {
        return static::query()->first();
    }
}
