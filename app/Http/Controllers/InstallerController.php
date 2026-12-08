<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Setting;

class InstallerController extends Controller
{
    protected $steps = [
        'requirements' => 'Requisiti',
        'license' => 'Licenza',
        'database' => 'Database',
        'admin' => 'Amministratore',
        'install' => 'Installazione',
    ];

    // Step 1: Requirements dinamici
    protected function getRequirements()
    {
        return [
            'php' => [
                'label' => 'PHP Version >= 8.1',
                'icon' => 'fa-code',
                'ok' => version_compare(PHP_VERSION, '8.1.0', '>=')
            ],
            'mysql' => [
                'label' => 'MySQL / MariaDB',
                'icon' => 'fa-database',
                'ok' => extension_loaded('pdo_mysql')
            ],
            'extensions' => [
                'label' => 'Estensioni PHP richieste',
                'icon' => 'fa-folder',
                'ok' => collect(['openssl', 'mbstring', 'tokenizer', 'xml', 'ctype', 'json'])
                    ->every(fn($ext) => extension_loaded($ext))
            ],
            'upload' => [
                'label' => 'Upload File Size >= 10MB',
                'icon' => 'fa-upload',
                'ok' => (int) ini_get('upload_max_filesize') >= 10
            ],
            'openssl' => [
                'label' => 'OpenSSL PHP Extension',
                'icon' => 'fa-key',
                'ok' => extension_loaded('openssl')
            ],
        ];
    }

    // Index: primo accesso all'installer
    public function index()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return redirect()->route('installer.step', ['step' => 'requirements']);
    }

    // Mostra uno step specifico
    public function step(Request $request, string $step)
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        if (!array_key_exists($step, $this->steps)) {
            return redirect()->route('installer.step', ['step' => 'requirements']);
        }

        $data = $request->session()->get('installer_data', []);

        $extra = [];
        if ($step === 'requirements') {
            $extra['requirements'] = $this->getRequirements();
        }

        return view('install.index', array_merge([
            'steps' => $this->steps,
            'currentStep' => $step,
            'stepData' => $data
        ], $extra));
    }

    // Salva i dati di uno step
    public function postStep(Request $request)
    {
        $step = $request->get('step');

        if (!$step || !array_key_exists($step, $this->steps)) {
            return redirect()->route('installer.step', ['step' => 'requirements']);
        }

        $this->validateStep($request, $step);

        $data = $request->session()->get('installer_data', []);
        $data[$step] = $request->except(['_token', 'step']);
        $request->session()->put('installer_data', $data);

        // Vai al prossimo step
        $stepKeys = array_keys($this->steps);
        $currentIndex = array_search($step, $stepKeys);

        if ($currentIndex !== false && $currentIndex < count($stepKeys) - 1) {
            $nextStep = $stepKeys[$currentIndex + 1];
            return redirect()->route('installer.step', ['step' => $nextStep]);
        }

        return redirect()->route('installer.step', ['step' => 'install']);
    }

    protected function validateStep(Request $request, string $step): void
    {
        if ($step === 'database') {
            $request->validate([
                'host' => ['required', 'string', 'max:255'],
                'port' => ['required', 'integer', 'between:1,65535'],
                'database' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255'],
                'password' => ['nullable', 'string'],
            ]);
        }

        if ($step === 'admin') {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8'],
            ]);
        }
    }

    // Test della connessione al database
    public function testDatabase(Request $request)
    {
        $host = $request->get('host');
        $port = $request->get('port', 3306);
        $database = $request->get('database');
        $username = $request->get('username');
        $password = $request->get('password');

        try {
            config([
                'database.connections.temp_mysql' => [
                    'driver' => 'mysql',
                    'host' => $host,
                    'port' => $port,
                    'database' => $database,
                    'username' => $username,
                    'password' => $password,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                ]
            ]);

            DB::connection('temp_mysql')->getPdo();

            return response()->json([
                'success' => true,
                'message' => 'Connessione al database riuscita!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore di connessione: ' . $e->getMessage()
            ]);
        }
    }

    // Esegue l'installazione
    public function install(Request $request)
    {
        if ($this->isInstalled()) {
            return response()->json([
                'success' => false,
                'message' => 'Il sito è già installato'
            ]);
        }

        $data = $request->session()->get('installer_data', []);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Dati di installazione mancanti'
            ]);
        }

        try {
            $db = $data['database'] ?? [];
            config([
                'database.connections.mysql' => [
                    'driver' => 'mysql',
                    'host' => $db['host'] ?? '127.0.0.1',
                    'port' => $db['port'] ?? 3306,
                    'database' => $db['database'] ?? 'netflix',
                    'username' => $db['username'] ?? 'root',
                    'password' => $db['password'] ?? '',
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                ]
            ]);

            // Change default connection to mysql
            config(['database.default' => 'mysql']);
            
            DB::purge('mysql');
            DB::reconnect('mysql');
            DB::connection('mysql')->getPdo();

            // Drop existing tables
            $tables = DB::connection('mysql')->select('SHOW TABLES');
            $key = 'Tables_in_' . ($db['database'] ?? 'netflix');
            foreach ($tables as $table) {
                DB::connection('mysql')->statement("DROP TABLE IF EXISTS `{$table->$key}`");
            }

            // Run migrations with mysql connection
            Artisan::call('migrate', ['--force' => true, '--database' => 'mysql']);

            $this->seedDatabase($data);

            $this->markAsInstalled($data);

            $request->session()->forget('installer_data');

            return response()->json([
                'success' => true,
                'message' => 'Installazione completata con successo!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore durante l\'installazione: ' . $e->getMessage()
            ]);
        }
    }

    protected function seedDatabase($data)
    {
        $adminData = $data['admin'] ?? [];

        // Use mysql connection explicitly
        Schema::connection('mysql')->disableForeignKeyConstraints();
        DB::connection('mysql')->table('users')->truncate();
        DB::connection('mysql')->table('settings')->truncate();
        DB::connection('mysql')->table('categories')->truncate();
        DB::connection('mysql')->table('movies')->truncate();
        Schema::connection('mysql')->enableForeignKeyConstraints();

        // Create admin user
        User::create([
            'name' => $adminData['name'] ?? 'Admin',
            'email' => $adminData['email'] ?? 'admin@example.com',
            'password' => Hash::make($adminData['password'] ?? 'password'),
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        // Create settings
        $settings = [
            'site_name' => 'Netflix Clone',
            'app_installed' => 'true',
            'app_installed_at' => now()->toDateTimeString(),
        ];

        foreach ($settings as $key => $value) {
            Setting::create([
                'key' => $key,
                'value' => $value,
            ]);
        }

        // Seed categories and movies
        $categories = ['Originali Netflix', 'Film di tendenza', 'Commedie', 'Azione', 'Documentari'];
        
        foreach ($categories as $catName) {
            $category = \App\Models\Category::create([
                'name' => $catName,
                'slug' => \Illuminate\Support\Str::slug($catName),
            ]);

            for ($i = 1; $i <= 6; $i++) {
                \App\Models\Movie::create([
                    'title' => "$catName Movie $i",
                    'description' => "Questa è una descrizione epica per $catName Movie $i. Un'esperienza cinematografica indimenticabile su Netflix Clone.",
                    'thumbnail' => "https://picsum.photos/seed/" . rand(1, 1000) . "/400/225",
                    'video_url' => "https://sample-videos.com/video321/mp4/720/big_buck_bunny_720p_1mb.mp4",
                    'slug' => \Illuminate\Support\Str::slug("$catName Movie $i"),
                    'category_id' => $category->id,
                    'is_featured' => ($i == 1 && $catName == 'Originali Netflix'),
                ]);
            }
        }
    }

    protected function markAsInstalled($data)
    {
        $envPath = base_path('.env');

        if (!file_exists($envPath)) {
            return;
        }

        $envContent = File::get($envPath);
        
        // Add INSTALLED if not exists
        if (!preg_match('/^INSTALLED=/m', $envContent)) {
            $envContent .= "\nINSTALLED=true";
        }

        File::put($envPath, $envContent);
    }

    public function complete()
    {
        if (!$this->isInstalled()) {
            return redirect()->route('installer.step', ['step' => 'requirements']);
        }

        $adminEmail = Setting::where('key', 'admin_email')->value('value') ?? 'admin@example.com';

        return view('install.success', ['adminEmail' => $adminEmail]);
    }

    public function isInstalled()
    {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            if (preg_match('/^INSTALLED=true/m', $envContent)) {
                return true;
            }
        }

        try {
            if (DB::connection('mysql')->getPdo()) {
                if (Schema::connection('mysql')->hasTable('settings')) {
                    $setting = Setting::where('key', 'app_installed')->first();
                    if ($setting && $setting->value === 'true') {
                        return true;
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return false;
    }

    public function status()
    {
        return response()->json([
            'installed' => $this->isInstalled()
        ]);
    }
}
