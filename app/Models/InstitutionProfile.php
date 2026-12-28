<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionProfile extends Model
{
    protected $table = 'institution_profiles';

    protected $fillable = [
        'name', 'tagline', 'about', 'address', 'phone', 'email',
        'operating_hours', 'website',
    ];

    /** Profil bersifat single-row; ambil baris pertama (atau null bila belum ada). */
    public static function current(): ?static
    {
        return static::query()->first();
    }
}
