<?php

namespace Config;

use App\Filters\AuthFilter;
use App\Filters\RoleFilter;

/**
 * Mendaftarkan alias filter 'auth' dan 'role' secara otomatis
 * (tanpa perlu mengubah app/Config/Filters.php bawaan CodeIgniter).
 */
class Registrar
{
    public static function Filters(): array
    {
        return [
            'aliases' => [
                'auth' => AuthFilter::class,
                'role' => RoleFilter::class,
            ],
        ];
    }
}
