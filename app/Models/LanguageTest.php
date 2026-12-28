<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LanguageTest extends Model
{
    protected $table = 'language_tests';

    protected $fillable = [
        'name', 'language', 'test_type', 'description', 'test_date',
        'start_time', 'location', 'fee', 'quota', 'registration_deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'test_date' => 'date',
            'registration_deadline' => 'date',
            'start_time' => 'string',
            'fee' => 'decimal:2',
            'quota' => 'integer',
        ];
    }

    public const TYPES = [
        'TOEFL Prediction',
        'IELTS Preparation Test',
        'TOEIC Prediction',
        'Tes Kemampuan Bahasa Inggris',
    ];

    public const STATUSES = ['Tersedia', 'Kuota Terbatas', 'Penuh', 'Ditutup'];

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('test_date', '>=', now()->toDateString())
            ->orderBy('test_date')
            ->orderBy('start_time');
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $inner) use ($keyword) {
            $inner->where('name', 'like', "%{$keyword}%")
                ->orWhere('location', 'like', "%{$keyword}%")
                ->orWhere('test_type', 'like', "%{$keyword}%");
        });
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return in_array($type, self::TYPES, true)
            ? $query->where('test_type', $type)
            : $query;
    }

    public function scopeOfStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, self::STATUSES, true)
            ? $query->where('status', $status)
            : $query;
    }

    /** Tarif dalam format rupiah, contoh: Rp 150.000 */
    public function getFeeFormattedAttribute(): string
    {
        return 'Rp '.number_format((float) $this->fee, 0, ',', '.');
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->test_date?->translatedFormat('d F Y') ?? '-';
    }

    public function getFormattedTimeAttribute(): string
    {
        return substr((string) $this->start_time, 0, 5).' WIB';
    }
}
