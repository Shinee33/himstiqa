<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => StoreSetting::allAsMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:80'],
            'store_tagline' => ['nullable', 'string', 'max:120'],
            'announcement_text' => ['nullable', 'string', 'max:240'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_cta_text' => ['required', 'string', 'max:60'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_address' => ['nullable', 'string', 'max:300'],
            'social_instagram' => ['nullable', 'string', 'max:100'],
            'social_tiktok' => ['nullable', 'string', 'max:100'],
            'social_youtube' => ['nullable', 'string', 'max:100'],
            'social_facebook' => ['nullable', 'string', 'max:100'],
            'shipping_flat_rate' => ['required', 'integer', 'min:0'],
            'bank_account_info' => ['nullable', 'string', 'max:1000'],
            'bank_accounts' => ['nullable', 'array'],
            'bank_accounts.*.bank_name' => ['nullable', 'string', 'max:60'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:60'],
            'bank_accounts.*.account_holder' => ['nullable', 'string', 'max:100'],
            'footer_note' => ['nullable', 'string', 'max:240'],
        ]);

        if ($request->has('bank_accounts')) {
            $cleaned = [];
            foreach ($request->input('bank_accounts', []) as $acc) {
                if (!empty($acc['bank_name']) || !empty($acc['account_number'])) {
                    $cleaned[] = [
                        'bank_name' => trim($acc['bank_name'] ?? ''),
                        'account_number' => trim($acc['account_number'] ?? ''),
                        'account_holder' => trim($acc['account_holder'] ?? ''),
                    ];
                }
            }
            $validated['bank_accounts_json'] = json_encode($cleaned);

            // Buat rangkuman teks baris per baris untuk kompatibilitas
            $lines = array_map(function ($a) {
                $parts = array_filter([$a['bank_name'], $a['account_number']]);
                $holder = !empty($a['account_holder']) ? "a.n. {$a['account_holder']}" : '';
                return implode(' ', array_filter([implode(' ', $parts), $holder]));
            }, $cleaned);
            $validated['bank_account_info'] = implode("\n", $lines);
        }
        unset($validated['bank_accounts']);

        StoreSetting::setMany($validated);

        return back()->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
