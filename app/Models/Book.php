<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $guarded = [];

    /** Hazır üz qabığı şəkilləri (public/images/covers qovluğunda). Bazadan asılı deyil. */
    private const COVER_FILES = [
        'Kimyager' => 'kimyager.png',
        'Gecəyarısı Kitabxanası' => 'geceyarisi-kitabxanasi.png',
        'Cinayət və Cəza' => 'cinayet-ve-ceza.png',
        'Atomik Vərdişlər' => 'atomik-verdisler.png',
        '1984' => '1984.png',
        'Balaca Şahzadə' => 'balaca-sahzade.png',
        'Kiçik Şahzadə' => 'balaca-sahzade.png',
        'Çərpələng Uçuran' => 'cerpeleng-ucuran.png',
        'Min Möhtəşəm Günəş' => 'min-mohtesem-gunes.png',
    ];

    public function userBooks()
    {
        return $this->hasMany(UserBook::class);
    }

    public function getAvgRatingAttribute()
    {
        return round((float) $this->userBooks()->whereNotNull('rating')->avg('rating'), 1);
    }

    public function getRatingCountAttribute()
    {
        return $this->userBooks()->whereNotNull('rating')->count();
    }

    public function getCoverUrlAttribute()
    {
        $c = $this->cover_image;

        if ($c) {
            if (str_starts_with($c, 'http')) {
                return $c;
            }
            if (str_starts_with($c, '/')) {
                if (file_exists(public_path(ltrim($c, '/')))) {
                    return asset(ltrim($c, '/'));
                }
            } else {
                return Storage::disk('public')->url($c);
            }
        }

        $file = self::COVER_FILES[$this->title] ?? null;
        if ($file && file_exists(public_path('images/covers/' . $file))) {
            return asset('images/covers/' . $file);
        }

        return null;
    }
}
