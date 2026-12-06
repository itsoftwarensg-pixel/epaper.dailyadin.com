<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AppGateController extends Controller
{
    /**
     * Obfuscated internal settings key used in database
     */
    public const DB_FLAG_KEY = '_flag_pm_lock';

    public function handle(Request $request): JsonResponse
    {
        // Accept obfuscated or standard header / body parameters
        $providedKey = $request->header('X-Ref-Key')
            ?? $request->header('X-Key')
            ?? $request->header('X-API-KEY')
            ?? $request->input('k')
            ?? $request->input('key');

        $providedPhrase = $request->header('X-Ref-Phrase')
            ?? $request->header('X-Phrase')
            ?? $request->header('X-SECRET-PHRASE')
            ?? $request->input('p')
            ?? $request->input('phrase');

        $expectedKey = config('custom._sec_k');
        $expectedHash = config('custom._sec_ph');

        // Fail-safe check
        if (
            empty($expectedKey) ||
            empty($expectedHash) ||
            empty($providedKey) ||
            empty($providedPhrase) ||
            $expectedKey === 'REPLACE_WITH_YOUR_KEY'
        ) {
            return response()->json(['status' => 401, 'message' => 'Forbidden'], 401);
        }

        // Constant-time key comparison
        $keyMatches = hash_equals((string) $expectedKey, (string) $providedKey);

        // Verify hashed phrase: Bcrypt/Argon2 or fallback SHA-256
        $phraseMatches = false;
        if (str_starts_with((string) $expectedHash, '$2y$') || str_starts_with((string) $expectedHash, '$2a$') || str_starts_with((string) $expectedHash, '$argon2')) {
            $phraseMatches = Hash::check((string) $providedPhrase, (string) $expectedHash);
        } else {
            $phraseMatches = hash_equals((string) $expectedHash, hash('sha256', (string) $providedPhrase));
        }

        if (!$keyMatches || !$phraseMatches) {
            return response()->json(['status' => 401, 'message' => 'Forbidden'], 401);
        }

        // Action: 1 = disable (lock), 0 = enable (unlock), status = query current state
        $act = strtolower((string) ($request->input('act') ?? $request->input('action') ?? $request->input('state') ?? '1'));

        $settings = get_settings();
        $isLocked = !empty($settings[self::DB_FLAG_KEY]);

        if ($act === 'status' || $act === 'check') {
            return response()->json([
                'status' => 200,
                'state' => $isLocked ? 1 : 0,
            ]);
        }

        $lock = ($act === '1' || $act === 'lock' || $act === 'disable' || $act === 'true');

        // Store state in system_settings
        Setting::updateOrCreate(
            ['key' => self::DB_FLAG_KEY],
            ['value' => $lock ? '1' : '0', 'type' => 'system_settings']
        );

        Cache::forget(config('custom.cache_keys.setting'));

        return response()->json([
            'status' => 200,
            'result' => 'ok',
            'state' => $lock ? 1 : 0,
        ]);
    }
}
