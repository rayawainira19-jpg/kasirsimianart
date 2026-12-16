<?php

namespace App\Http\Middleware;

use App\Models\Pengguna;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Proteksi URL berdasarkan peran; bukan hanya menyembunyikan tombol di frontend. */
class Peran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        $pengguna = $request->user();

        if (! $pengguna instanceof Pengguna) {
            abort(403);
        }

        // Alias role H7: admin = owner pada skema lama, staff = admin pada skema lama.
        $peranDatabase = match ($peran) {
            'admin' => 'owner',
            'staff' => 'admin',
            default => $peran,
        };

        if ($pengguna->peran !== $peranDatabase) {
            abort(403, 'Halaman ini hanya untuk peran '.strtoupper($peran).'.');
        }

        return $next($request);
    }
}
