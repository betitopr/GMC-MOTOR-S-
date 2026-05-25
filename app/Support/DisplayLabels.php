<?php

namespace App\Support;

use App\Models\User;

final class DisplayLabels
{
    public static function userRole(?string $value): ?string
    {
        return match ($value) {
            User::ROLE_ADMIN => 'Administrador',
            User::ROLE_VENDOR => 'Vendedor (POS)',
            default => $value,
        };
    }

    /** @return array<string, string> */
    public static function userRoles(): array
    {
        return [
            User::ROLE_ADMIN => 'Administrador',
            User::ROLE_VENDOR => 'Vendedor (POS)',
        ];
    }

    public static function unitType(?string $value): ?string
    {
        return match ($value) {
            'UNIT' => 'Unidad',
            'PAIR' => 'Par',
            'KIT' => 'Kit',
            'SET' => 'Set',
            default => $value,
        };
    }

    /** @return array<string, string> */
    public static function unitTypes(): array
    {
        return [
            'UNIT' => 'Unidad',
            'PAIR' => 'Par',
            'KIT' => 'Kit',
            'SET' => 'Set',
        ];
    }

    public static function saleType(?string $value): ?string
    {
        return match ($value) {
            'BOLETA' => 'Boleta',
            'FACTURA' => 'Factura',
            'QUICK' => 'Despacho rápido',
            default => $value,
        };
    }

    /** @return array<string, string> */
    public static function saleTypes(): array
    {
        return [
            'BOLETA' => 'Boleta',
            'FACTURA' => 'Factura',
            'QUICK' => 'Despacho rápido',
        ];
    }

    public static function paymentMethod(?string $value): ?string
    {
        return match ($value) {
            'CASH' => 'Efectivo',
            'YAPE' => 'Yape',
            'TRANSFER' => 'Transferencia',
            default => $value,
        };
    }

    /** @return array<string, string> */
    public static function paymentMethods(): array
    {
        return [
            'CASH' => 'Efectivo',
            'YAPE' => 'Yape',
            'TRANSFER' => 'Transferencia',
        ];
    }

    public static function stockMovementType(?string $value): ?string
    {
        return match ($value) {
            'IN' => 'Entrada',
            'OUT' => 'Salida',
            default => $value,
        };
    }

    public static function stockReferenceType(?string $value): ?string
    {
        return match ($value) {
            'RECEPTION' => 'Recepción',
            'SALE' => 'Venta',
            'ADJUSTMENT' => 'Ajuste',
            'QUICK_DISPATCH' => 'Despacho rápido',
            'SCANNER_ADJUST' => 'Ajuste por lector',
            'MANUAL_ADJUST' => 'Ajuste manual',
            default => $value,
        };
    }

    /** @return array<string, string> */
    public static function stockReferenceTypes(): array
    {
        return [
            'RECEPTION' => 'Recepción',
            'SALE' => 'Venta',
            'ADJUSTMENT' => 'Ajuste',
            'QUICK_DISPATCH' => 'Despacho rápido',
            'SCANNER_ADJUST' => 'Ajuste por lector',
            'MANUAL_ADJUST' => 'Ajuste manual',
        ];
    }
}
