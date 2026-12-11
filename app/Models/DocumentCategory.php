<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Jenis dokumen PPID. Jenis tanpa induk tampil langsung di submenu Dokumen; jenis yang punya
 * anak (mis. Perencanaan) menjadi grup dropdown berisi anak-anaknya (Renstra, Renja).
 */
class DocumentCategory extends Model
{
    /**
     * Jenis regulasi yang dibuat admin. Jenis ini tidak dirinci di submenu Dokumen pada navbar;
     * pengunjung memilihnya lewat tombol dan filter "Jenis dokumen" di halaman Dokumen PPID.
     *
     * @var list<string>
     */
    public const NAVBAR_HIDDEN_SLUGS = [
        'undang-undang',
        'peraturan-pemerintah',
        'peraturan-presiden',
        'peraturan-menteri',
        'peraturan-mentri',
        'peraturan-daerah',
        'peraturan-walikota',
        'peraturan-wali-kota',
        'surat-keputusan',
        'surat-edaran',
        'instruksi',
        'intruksi',
        'lampiran',
        'lampiran-lampiran',
    ];

    /** @return HasMany<Document, $this> */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'document_category_id');
    }

    /** @return BelongsTo<DocumentCategory, $this> */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** @return HasMany<DocumentCategory, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('id');
    }

    public function scopeTopLevel(Builder $query): void
    {
        $query->whereNull('parent_id');
    }

    /**
     * ID jenis ini beserta anak-anaknya: halaman grup (mis. Perencanaan) menampilkan dokumen semua anaknya.
     *
     * @return list<int>
     */
    public function idsWithChildren(): array
    {
        return [$this->id, ...$this->children()->pluck('id')->all()];
    }
}
