<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CheckInstallation
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('install*') || $request->is('api*') || $request->is('login') || $request->is('register') || $request->is('logout')) {
            return $next($request);
        }

        try {
            if (Schema::hasTable('settings')) {
                $installed = DB::table('settings')
                    ->where('key', 'app_installed')
                    ->exists();

                if (!$installed) {
                    return redirect()->route('installer.index');
                }
            } else {
                return redirect()->route('installer.index');
            }
        } catch (\Exception $e) {
            return redirect()->route('installer.index');
        }

        return $next($request);
    }
}
