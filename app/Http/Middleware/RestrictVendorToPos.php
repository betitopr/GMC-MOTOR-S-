<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictVendorToPos
{
    /** @var list<string> */
    private const VENDOR_ALLOWED_ROUTE_NAMES = [
        'pos.index',
        'pos.quick-dispatch',
        'pos.sales.store',
        'invoices.pdf',
        'api.products.barcode',
        'logout',
        'logout.filament.get',
        'filament.admin.auth.logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isVendor()) {
            return $next($request);
        }

        $name = $request->route()?->getName();

        if ($name !== null && in_array($name, self::VENDOR_ALLOWED_ROUTE_NAMES, true)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'No tiene permiso para realizar esta acción.',
            ], 403);
        }

        return redirect()->route('pos.index');
    }
}
