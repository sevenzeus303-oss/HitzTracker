<?php

namespace App\Enums;

enum WorkType: string
{
    case ArtikelBerita = 'artikel_berita';
    case KontenBerita = 'konten_berita';
    case DesainPoster = 'desain_poster';
    case Dokumentasi = 'dokumentasi';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::ArtikelBerita => 'Artikel Berita',
            self::KontenBerita => 'Konten Berita',
            self::DesainPoster => 'Desain / Poster',
            self::Dokumentasi => 'Dokumentasi',
            self::Lainnya => 'Lainnya',
        };
    }
}
