<?php

namespace App\Http\Middleware;

use App\Models\Sekolah;
use App\Models\spmb;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin unit hanya boleh mengelola data unit sekolahnya sendiri.
 *
 * Parameter route {sekolah}, {uuid} atau {profile} bisa berisi UUID sekolah
 * maupun UUID siswa SPMB; keduanya ditelusuri ke unit sekolahnya lalu
 * dicocokkan dengan unit akun admin. Superadmin bebas mengakses semua unit.
 * UUID yang tidak ditemukan dibiarkan lewat agar controller menjawab 404.
 */
class AksesUnitSekolah
{
    private const PARAMETER = ['sekolah', 'uuid', 'profile'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->access !== 'superadmin') {
            foreach (self::PARAMETER as $parameter) {
                $id = $request->route($parameter);
                if (!is_string($id) || $id === '') {
                    continue;
                }

                $idSekolah = Sekolah::whereKey($id)->value('uuid')
                    ?? spmb::whereKey($id)->value('id_sekolah');

                abort_if(
                    $idSekolah !== null && (empty($user->tingkat) || $idSekolah !== $user->tingkat),
                    403,
                    'Anda hanya dapat mengelola data unit sekolah Anda sendiri.'
                );
            }
        }

        return $next($request);
    }
}
