<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Regulation extends Model implements HasMedia
{
    use InteractsWithMedia;

    /**
     * Jenis regulasi: slug (kolom `category` dan alamat /regulasi/{slug}) => label menu.
     * Urutan = urutan di menu Regulasi.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'undang-undang' => 'Undang-Undang',
        'peraturan-pemerintah' => 'Peraturan Pemerintah',
        'peraturan-presiden' => 'Peraturan Presiden',
        'peraturan-menteri' => 'Peraturan Menteri',
        'peraturan-daerah' => 'Peraturan Daerah',
        'peraturan-walikota' => 'Peraturan Wali Kota',
        'surat-keputusan' => 'Surat Keputusan',
        'surat-edaran' => 'Surat Edaran',
        'instruksi' => 'Instruksi',
        'lampiran' => 'Lampiran-Lampiran',
    ];

    /** Koleksi media tempat file regulasi (PDF) diunggah. */
    public const FILE_COLLECTION = 'regulation-files';

    protected $fillable = [
        'category',
        'number',
        'year',
        'title',
        'description',
        'published_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'year' => 'integer',
        'published_at' => 'date',
    ];

    /** Regulasi yang tanggal terbitnya sudah tiba; tanpa tanggal berarti draf. */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at')->whereDate('published_at', '<=', today());
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    /** Contoh: "Nomor 2 Tahun 2021", atau "Tahun 2021" bila tanpa nomor. */
    public function numberLabel(): string
    {
        return filled($this->number)
            ? "Nomor {$this->number} Tahun {$this->year}"
            : "Tahun {$this->year}";
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection(self::FILE_COLLECTION)
            ->useDisk('public')
            ->singleFile();
    }
}
