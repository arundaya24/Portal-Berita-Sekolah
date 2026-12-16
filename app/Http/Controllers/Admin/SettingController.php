<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = [
            'site_name' => Setting::getValue('site_name', 'BM3 Newsroom'),
            'site_tagline' => Setting::getValue('site_tagline', 'Portal Berita & Informasi Resmi SMK Bina Mandiri Multimedia'),
            'site_description' => Setting::getValue('site_description', ''),
            'school_address' => Setting::getValue('school_address', ''),
            'twitter_url' => Setting::getValue('twitter_url', ''),
            'facebook_url' => Setting::getValue('facebook_url', ''),
            'instagram_url' => Setting::getValue('instagram_url', ''),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:200'],
            'site_description' => ['required', 'string', 'max:500'],
            'school_address' => ['required', 'string', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
        ], [
            'twitter_url.url' => 'Tautan Twitter harus berupa URL valid (diawali https://).',
            'facebook_url.url' => 'Tautan Facebook harus berupa URL valid (diawali https://).',
            'instagram_url.url' => 'Tautan Instagram harus berupa URL valid (diawali https://).',
        ]);

        Setting::setValue('site_name', $validated['site_name'], 'general');
        Setting::setValue('site_tagline', $validated['site_tagline'], 'general');
        Setting::setValue('site_description', $validated['site_description'], 'general');
        Setting::setValue('school_address', $validated['school_address'], 'general');

        Setting::setValue('twitter_url', $validated['twitter_url'] ?: '#', 'social');
        Setting::setValue('facebook_url', $validated['facebook_url'] ?: '#', 'social');
        Setting::setValue('instagram_url', $validated['instagram_url'] ?: '#', 'social');

        ActivityLog::record('update_settings', 'Memperbarui pengaturan identitas portal & tautan media sosial.');

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan website dan media sosial berhasil disimpan.');
    }
}
