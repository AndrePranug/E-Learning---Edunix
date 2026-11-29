<?php

namespace App\Enums;

enum ProductType: string
{
    case Ebook = 'ebook';
    case Pdf = 'pdf';
    case Template = 'template';
    case Worksheet = 'worksheet';
    case Spreadsheet = 'spreadsheet';
    case Bundle = 'bundle';
    case Asset = 'asset';

    public function label(): string
    {
        return match ($this) {
            self::Ebook => 'Ebook',
            self::Pdf => 'PDF',
            self::Template => 'Template',
            self::Worksheet => 'Worksheet',
            self::Spreadsheet => 'Spreadsheet',
            self::Bundle => 'Bundle',
            self::Asset => 'Aset Digital',
        };
    }
}
