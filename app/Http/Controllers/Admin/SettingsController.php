<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class SettingsController extends Controller
{
    // Default settings
    protected $defaults = [
        'site_name' => 'Netflix Clone',
        'site_description' => 'La tua piattaforma di streaming preferita',
        'site_keywords' => 'streaming, film, serie tv, netflix, entertainment',
        'site_author' => 'Netflix Clone',
        'contact_email' => 'admin@netflix-clone.local',
        'mail_mailer' => 'smtp',
        'mail_host' => 'smtp.mailgun.org',
        'mail_port' => '587',
        'mail_username' => '',
        'mail_password' => '',
        'mail_from_address' => 'noreply@netflix-clone.local',
        'mail_from_name' => 'Netflix Clone',
        'facebook_url' => '',
        'twitter_url' => '',
        'instagram_url' => '',
        'youtube_url' => '',
        'primary_color' => '#E50914',
        'secondary_color' => '#141414',
        'logo_url' => '',
        'favicon_url' => '',
    ];

    protected function getSettings()
    {
        $settings = $this->defaults;
        $dbSettings = Setting::all()->pluck('value', 'key')->toArray();
        return array_merge($settings, $dbSettings);
    }

    public function index()
    {
        $settings = $this->getSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function email()
    {
        $settings = $this->getSettings();
        return view('admin.settings.email', compact('settings'));
    }

    public function seo()
    {
        $settings = $this->getSettings();
        return view('admin.settings.seo', compact('settings'));
    }

    public function social()
    {
        $settings = $this->getSettings();
        return view('admin.settings.social', compact('settings'));
    }

    public function design()
    {
        $settings = $this->getSettings();
        return view('admin.settings.design', compact('settings'));
    }

    public function updateDesign(Request $request)
    {
        $request->validate([
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico,svg,webp|max:1024',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = 'logo.' . $logo->getClientOriginalExtension();
            $logo->move(storage_path('app/public/img'), $logoName);
            Setting::updateOrCreate(['key' => 'logo_url'], ['value' => 'img/' . $logoName]);
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
            $faviconName = 'favicon.' . $favicon->getClientOriginalExtension();
            $favicon->move(storage_path('app/public/img'), $faviconName);
            Setting::updateOrCreate(['key' => 'favicon_url'], ['value' => 'img/' . $faviconName]);
        }

        // Handle color fields
        $colorFields = ['primary_color', 'secondary_color'];
        foreach ($colorFields as $field) {
            if ($request->has($field)) {
                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $request->$field]
                );
            }
        }

        return redirect()->route('admin.settings.design')->with('success', 'Impostazioni design salvate con successo!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string',
            'site_keywords' => 'nullable|string',
            'site_author' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
        ]);

        $settingsData = $request->except('_token', '_method');

        foreach ($settingsData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Update .env file for app settings
        if ($request->has('site_name')) {
            $envPath = base_path('.env');
            $envContent = File::get($envPath);
            $envContent = preg_replace('/APP_NAME=.*/', 'APP_NAME="' . $request->site_name . '"', $envContent);
            File::put($envPath, $envContent);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Impostazioni salvate con successo!');
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|string',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        $settingsData = $request->except('_token', '_method');

        foreach ($settingsData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Update .env file
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        $envMappings = [
            'mail_mailer' => 'MAIL_MAILER',
            'mail_host' => 'MAIL_HOST',
            'mail_port' => 'MAIL_PORT',
            'mail_username' => 'MAIL_USERNAME',
            'mail_password' => 'MAIL_PASSWORD',
            'mail_from_address' => 'MAIL_FROM_ADDRESS',
            'mail_from_name' => 'MAIL_FROM_NAME',
        ];

        foreach ($envMappings as $key => $envKey) {
            if ($request->has($key)) {
                $envContent = preg_replace("/{$envKey}=.*/", "{$envKey}=" . $request->$key, $envContent);
            }
        }

        File::put($envPath, $envContent);

        return redirect()->route('admin.settings.email')->with('success', 'Impostazioni email salvate con successo!');
    }

    public function updateSeo(Request $request)
    {
        $request->validate([
            'site_description' => 'nullable|string',
            'site_keywords' => 'nullable|string',
            'site_author' => 'nullable|string|max:255',
        ]);

        $settingsData = $request->except('_token', '_method');

        foreach ($settingsData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.seo')->with('success', 'Impostazioni SEO salvate con successo!');
    }

    public function updateSocial(Request $request)
    {
        $request->validate([
            'facebook_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
        ]);

        $settingsData = $request->except('_token', '_method');

        foreach ($settingsData as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.social')->with('success', 'Impostazioni social salvate con successo!');
    }

    // Test email configuration
    public function testEmail(Request $request)
    {
        try {
            $settings = $this->getSettings();

            \Illuminate\Support\Facades\Mail::raw('Test email from Netflix Clone', function ($message) use ($settings, $request) {
                $message->from($settings['mail_from_address'], $settings['mail_from_name'])
                    ->to($request->test_email)
                    ->subject('Test Email - Netflix Clone');
            });

            return back()->with('success', 'Email di test inviata con successo!');
        } catch (\Exception $e) {
            return back()->with('error', 'Errore nell\'invio dell\'email: ' . $e->getMessage());
        }
    }
}
