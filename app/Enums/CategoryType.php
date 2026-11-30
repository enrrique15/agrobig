<?php

namespace App\Enums;

enum CategoryType: string
{
    case PRODUCT = 'product';
    case BLOG = 'blog';

    /**
     * Get the human-readable label for the category type.
     */
    public function label(): string
    {
        return match ($this) {
            self::PRODUCT => 'Productos',
            self::BLOG => 'Blog',
        };
    }

    /**
     * Get the badge color for Filament / UI components.
     */
    public function color(): string
    {
        return match ($this) {
            self::PRODUCT => 'success',
            self::BLOG => 'info',
        };
    }

    /**
     * Get all type values as an array.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all options as key-value pairs for selects.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
