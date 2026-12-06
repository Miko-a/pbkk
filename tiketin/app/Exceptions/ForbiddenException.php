<?php

namespace App\Exceptions;

use CodeIgniter\Exceptions\HTTPExceptionInterface;
use CodeIgniter\Exceptions\RuntimeException;

/**
 * 403 Forbidden. CodeIgniter 4.7 tidak menyediakan PageForbiddenException,
 * jadi dibuat sendiri; kode 403 dipakai handler error sebagai status HTTP.
 */
class ForbiddenException extends RuntimeException implements HTTPExceptionInterface
{
    protected $code = 403;

    public static function forPageForbidden(?string $message = null): static
    {
        return new static($message ?: 'Anda tidak memiliki akses ke halaman ini.', 403);
    }
}
