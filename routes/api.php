<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::middleware('auth.token')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json($request->user()->only('id', 'name', 'email'));
    });

    Route::get('/sites', function (Request $request) {
        return response()->json(
            $request->user()->sites()->orderBy('domain')->get([
                'id', 'name', 'domain', 'color', 'type', 'php_version', 'status', 'deployed_at',
            ])
        );
    });

    Route::post('/login-tokens', function (Request $request) {
        $request->validate(['site_id' => 'required|integer']);

        $site = $request->user()->sites()->findOrFail($request->integer('site_id'));

        $token = Str::random(40);

        Cache::put("hub_login:{$token}", [
            'site_id' => $site->id,
            'user_id' => $request->user()->id,
        ], now()->addMinutes(5));

        return response()->json([
            'token' => $token,
            'url' => "https://{$site->domain}",
        ]);
    });
});
