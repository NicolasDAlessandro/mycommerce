<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserSetting;

class SettingsController extends Controller
{
    /**
     * Muestra la configuración del usuario autenticado.
     */
    public function show()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $settings = $user->settings;

        if (!$settings) {
            // Crear configuración por defecto si no existe
            $settings = UserSetting::create([
                'user_id' => $user->id,
                'language' => 'es',
                'currency' => 'ARS',
                'theme' => 'light',
                'custom_columns' => ['nombre', 'precio', 'stock'],
            ]);
        }

        return response()->json($settings);
    }

    /**
     * Actualiza la configuración del usuario.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $validated = $request->validate([
            'language' => 'sometimes|string',
            'currency' => 'sometimes|string',
            'theme' => 'sometimes|string|in:light,dark',
            'custom_columns' => 'sometimes|array',
        ]);

        $settings = $user->settings;

        if (!$settings) {
            $settings = new UserSetting();
            $settings->user_id = $user->id;
        }

        $settings->fill($validated);
        $settings->save();

        return response()->json([
            'message' => 'Configuración actualizada correctamente',
            'data' => $settings
        ]);
    }
}
