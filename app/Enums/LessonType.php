<?php

namespace App\Enums;

enum LessonType: string
{
    case Video = 'video';
    case Text = 'text';
    case Resource = 'resource';

    public function label(): string
    {
        return match ($this) {
            self::Video => 'Video',
            self::Text => 'Teks',
            self::Resource => 'Resource',
        };
    }
}
