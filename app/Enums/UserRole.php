<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Developer = 'developer';
    case Editor = 'editor';

    /**
     * Determine whether the role may alter site structure (pages, layouts, region slots).
     */
    public function canManageStructure(): bool
    {
        return match ($this) {
            self::Developer => true,
            self::Editor => false,
        };
    }

    /**
     * Determine whether the role may edit content, globals, and media.
     */
    public function canEditContent(): bool
    {
        return match ($this) {
            self::Developer, self::Editor => true,
        };
    }
}
