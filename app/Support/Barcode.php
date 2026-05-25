<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

/**
 * Códigos almacenados como texto (simbología CODE128 en etiqueta física).
 * No se valida checksum EAN-13: longitud variable y caracteres alfanuméricos.
 */
final class Barcode
{
    public const MAX_LENGTH = 100;

    /** Caracteres típicos en códigos internos (CODE128 subset B). */
    private const PATTERN = '/^[A-Za-z0-9\'\-\.\/\s]+$/';

    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    public static function isValid(?string $value): bool
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return true;
        }

        if (strlen($normalized) > self::MAX_LENGTH) {
            return false;
        }

        return (bool) preg_match(self::PATTERN, $normalized);
    }

    /**
     * @throws ValidationException
     */
    public static function assertValid(?string $value, string $attribute = 'barcode'): void
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return;
        }

        if (strlen($normalized) > self::MAX_LENGTH) {
            throw ValidationException::withMessages([
                $attribute => 'El código no puede superar '.self::MAX_LENGTH.' caracteres.',
            ]);
        }

        if (! preg_match(self::PATTERN, $normalized)) {
            throw ValidationException::withMessages([
                $attribute => 'El código solo puede incluir letras, números, espacios y los caracteres \' - / .',
            ]);
        }
    }
}
