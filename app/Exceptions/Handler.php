<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Jika token CSRF di halaman login/logout kadaluwarsa (mis. tab lama / habis sesi),
        // tolak request & arahkan kembali ke login dengan token segar tanpa dead-end 419.
        $this->renderable(function (TokenMismatchException $e, Request $request) {
            if ($request->is('login') || ($request->is('logout') && !auth()->check())) {
                return redirect()->route('login')
                    ->withInput($request->except('password', '_token'))
                    ->with('status', 'Sesi halaman login telah diperbarui. Silakan coba login kembali.');
            }
        });
    }

    /**
     * Pastikan endpoint polling JSON selalu merespons JSON (401) saat unauthenticated,
     * bukan 302 redirect ke /login yang mencemari session url.intended.
     */
    protected function shouldReturnJson($request, Throwable $e): bool
    {
        if ($request->is('notifikasi/unread-count', 'notifikasi/latest', 'laporan/statistik')) {
            return true;
        }

        return parent::shouldReturnJson($request, $e);
    }
}
