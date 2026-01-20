<?php

namespace App\Livewire;

use PDO;
use PDOException;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;

class SetupWizard extends Component
{
    // Wizard Steps
    public int $currentStep = 1;
    public int $totalSteps = 7;

    // Database Configuration
    public string $dbHost = '127.0.0.1';
    public string $dbPort = '3306';
    public string $dbName = '';
    public string $dbUsername = 'root';
    public string $dbPassword = '';
    public bool $createDatabase = true;

    // Application Configuration
    public string $appName = 'FUDI POS';
    public string $appUrl = '';
    public string $appEnv = 'production';

    // Admin Account
    public string $adminName = '';
    public string $adminEmail = '';
    public string $adminPassword = '';
    public string $adminPasswordConfirmation = '';

    // Process Control
    public bool $isProcessing = false;
    public int $progress = 0;
    public string $currentProcess = '';
    public array $processLogs = [];
    public bool $setupComplete = false;
    public bool $hasErrors = false;

    // Requirements Check
    public array $requirements = [];
    public bool $requirementsMet = false;

    // public function mount()
    // {
    //     // Verificar si ya está instalado
    //     if ($this->isAlreadyInstalled()) {
    //         $this->setupComplete = true;
    //         $this->currentStep = 7;
    //     }

    //     // Auto-detectar configuración
    //     $this->appUrl = request()->getSchemeAndHttpHost();
    //     $this->checkRequirements();
    // }



    /**
     * Verificar si ya está instalado (para seguridad adicional)
     */
    public function mount()
    {
        // Verificar si ya está instalado
        if ($this->isAlreadyInstalled()) {
            return redirect()->route('login');
        }

        // Auto-detectar configuración
        $this->appUrl = request()->getSchemeAndHttpHost();
        $this->checkRequirements();
    }




    public function checkRequirements()
    {
        $this->requirements = [
            [
                'name' => 'PHP Version >= 8.1',
                'met' => version_compare(PHP_VERSION, '8.1.0', '>='),
                'current' => PHP_VERSION
            ],
            [
                'name' => 'PDO Extension',
                'met' => extension_loaded('pdo'),
                'current' => extension_loaded('pdo') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'PDO MySQL Extension',
                'met' => extension_loaded('pdo_mysql'),
                'current' => extension_loaded('pdo_mysql') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'OpenSSL Extension',
                'met' => extension_loaded('openssl'),
                'current' => extension_loaded('openssl') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'Mbstring Extension',
                'met' => extension_loaded('mbstring'),
                'current' => extension_loaded('mbstring') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'Tokenizer Extension',
                'met' => extension_loaded('tokenizer'),
                'current' => extension_loaded('tokenizer') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'XML Extension',
                'met' => extension_loaded('xml'),
                'current' => extension_loaded('xml') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'Ctype Extension',
                'met' => extension_loaded('ctype'),
                'current' => extension_loaded('ctype') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => 'JSON Extension',
                'met' => extension_loaded('json'),
                'current' => extension_loaded('json') ? 'Enabled' : 'Disabled'
            ],
            [
                'name' => '.env File Writable',
                'met' => is_writable(base_path('.env')),
                'current' => is_writable(base_path('.env')) ? 'Writable' : 'Not Writable'
            ],
            [
                'name' => 'Storage Directory Writable',
                'met' => is_writable(storage_path()),
                'current' => is_writable(storage_path()) ? 'Writable' : 'Not Writable'
            ],
        ];

        $this->requirementsMet = collect($this->requirements)->every(fn($req) => $req['met']);
    }



    public function nextStep()
    {
        // Solo validar si hay reglas para este paso
        $rules = $this->getValidationRules();

        if (!empty($rules)) {
            $this->validate($rules);
        }

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }


    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function testDatabaseConnection()
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->dbHost};port={$this->dbPort}",
                $this->dbUsername,
                $this->dbPassword,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            $this->addLog('success', '✅ Conexión exitosa al servidor MySQL');

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ Conexión establecida correctamente'
            ]);

            return true;
        } catch (PDOException $e) {
            $this->addLog('error', '❌ Error de conexión: ' . $e->getMessage());

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => '❌ Error: ' . $e->getMessage()
            ]);

            return false;
        }
    }

    public function startSetup()
    {
        if (!$this->testDatabaseConnection()) {
            return;
        }

        $this->isProcessing = true;
        $this->progress = 0;
        $this->processLogs = [];
        $this->hasErrors = false;

        try {
            // Paso 1: Crear/Verificar Base de Datos (15%)
            $this->updateProgress(5, 'Verificando base de datos...');
            $this->handleDatabase();

            // Paso 2: Actualizar .env (30%)
            $this->updateProgress(20, 'Actualizando configuración...');
            $this->updateEnvFile();

            // Paso 3: Ejecutar Migraciones (50%)
            $this->updateProgress(35, 'Ejecutando migraciones...');
            $this->runMigrations();

            // Paso 4: Ejecutar Seeders (70%)
            $this->updateProgress(55, 'Insertando datos de prueba...');
            $this->runSeeders();

            // Paso 5: Crear Usuario Admin (85%)
            $this->updateProgress(75, 'Creando usuario administrador...');
            $this->createAdminUser();

            // Paso 6: Generar APP_KEY si no existe (90%)
            $this->updateProgress(88, 'Generando clave de aplicación...');
            $this->generateAppKey();

            // Paso 7: Crear archivo de instalación (95%)
            $this->updateProgress(93, 'Finalizando instalación...');
            $this->createInstalledFile();

            // Completado (100%)
            $this->updateProgress(100, '✅ Instalación completada exitosamente');

            $this->setupComplete = true;
            $this->currentStep = 7;

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '🎉 ¡Instalación completada! Redirigiendo...'
            ]);

            // Redireccionar después de 3 segundos
            $this->dispatch('setupComplete');
        } catch (\Exception $e) {
            $this->hasErrors = true;
            $this->addLog('error', '❌ Error crítico: ' . $e->getMessage());

            Log::error('Setup Wizard Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => '❌ Error: ' . $e->getMessage()
            ]);
        } finally {
            $this->isProcessing = false;
        }
    }

    private function handleDatabase()
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->dbHost};port={$this->dbPort}",
                $this->dbUsername,
                $this->dbPassword,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            if ($this->createDatabase) {
                // Verificar si la base de datos existe
                $stmt = $pdo->query("SHOW DATABASES LIKE '{$this->dbName}'");
                $exists = $stmt->rowCount() > 0;

                if ($exists) {
                    $this->addLog('info', "ℹ️ La base de datos '{$this->dbName}' ya existe");
                } else {
                    // Crear la base de datos
                    $pdo->exec("CREATE DATABASE `{$this->dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $this->addLog('success', "✅ Base de datos '{$this->dbName}' creada exitosamente");
                }
            } else {
                // Verificar que la base de datos existe
                $stmt = $pdo->query("SHOW DATABASES LIKE '{$this->dbName}'");
                if ($stmt->rowCount() === 0) {
                    throw new \Exception("La base de datos '{$this->dbName}' no existe");
                }
                $this->addLog('success', "✅ Base de datos '{$this->dbName}' verificada");
            }

            // Actualizar configuración en tiempo real
            Config::set('database.connections.mysql.host', $this->dbHost);
            Config::set('database.connections.mysql.port', $this->dbPort);
            Config::set('database.connections.mysql.database', $this->dbName);
            Config::set('database.connections.mysql.username', $this->dbUsername);
            Config::set('database.connections.mysql.password', $this->dbPassword);

            // Reconectar
            DB::purge('mysql');
            DB::reconnect('mysql');
        } catch (PDOException $e) {
            throw new \Exception('Error de base de datos: ' . $e->getMessage());
        }
    }

    private function updateEnvFile()
    {
        try {
            $envPath = base_path('.env');

            if (!File::exists($envPath)) {
                File::copy(base_path('.env.example'), $envPath);
                $this->addLog('info', 'ℹ️ Archivo .env creado desde .env.example');
            }

            $env = File::get($envPath);

            // Actualizar valores
            $replacements = [
                'APP_NAME' => $this->appName,
                'APP_ENV' => $this->appEnv,
                'APP_URL' => $this->appUrl,
                'DB_HOST' => $this->dbHost,
                'DB_PORT' => $this->dbPort,
                'DB_DATABASE' => $this->dbName,
                'DB_USERNAME' => $this->dbUsername,
                'DB_PASSWORD' => $this->dbPassword,
            ];

            foreach ($replacements as $key => $value) {
                $env = preg_replace(
                    "/^{$key}=.*/m",
                    "{$key}=\"{$value}\"",
                    $env
                );
            }

            File::put($envPath, $env);
            $this->addLog('success', '✅ Archivo .env actualizado correctamente');
        } catch (\Exception $e) {
            throw new \Exception('Error actualizando .env: ' . $e->getMessage());
        }
    }

    private function runMigrations()
    {
        try {
            Artisan::call('migrate:fresh', ['--force' => true]);
            $this->addLog('success', '✅ Migraciones ejecutadas correctamente');
        } catch (\Exception $e) {
            throw new \Exception('Error en migraciones: ' . $e->getMessage());
        }
    }

    private function runSeeders()
    {
        try {
            Artisan::call('db:seed', ['--force' => true]);
            $this->addLog('success', '✅ Datos de prueba insertados correctamente');
        } catch (\Exception $e) {
            // Si no hay seeders, no es error crítico
            $this->addLog('warning', '⚠️ Seeders no ejecutados o no disponibles');
        }
    }

    private function createAdminUser()
    {
        try {
            DB::table('users')->updateOrInsert(
                ['email' => $this->adminEmail],
                [
                    'name' => $this->adminName,
                    'email' => $this->adminEmail,
                    'password' => Hash::make($this->adminPassword),
                    'profile' => 'Admin',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $this->addLog('success', "✅ Usuario administrador '{$this->adminName}' creado");
        } catch (\Exception $e) {
            throw new \Exception('Error creando usuario admin: ' . $e->getMessage());
        }
    }

    private function generateAppKey()
    {
        try {
            if (empty(config('app.key'))) {
                Artisan::call('key:generate', ['--force' => true]);
                $this->addLog('success', '✅ Clave de aplicación generada');
            } else {
                $this->addLog('info', 'ℹ️ Clave de aplicación ya existe');
            }
        } catch (\Exception $e) {
            $this->addLog('warning', '⚠️ No se pudo generar APP_KEY: ' . $e->getMessage());
        }
    }

    private function createInstalledFile()
    {
        try {
            $installedPath = storage_path('installed');
            File::put($installedPath, json_encode([
                'installed_at' => now()->toDateTimeString(),
                'version' => '2.0',
                'database' => $this->dbName,
                'admin_email' => $this->adminEmail,
            ]));

            $this->addLog('success', '✅ Archivo de instalación creado');
        } catch (\Exception $e) {
            $this->addLog('warning', '⚠️ No se pudo crear archivo installed');
        }
    }

    private function isAlreadyInstalled(): bool
    {
        return File::exists(storage_path('installed'));
    }

    private function updateProgress(int $progress, string $process)
    {
        $this->progress = $progress;
        $this->currentProcess = $process;

        $this->dispatch('progressUpdate', [
            'progress' => $progress,
            'process' => $process
        ]);
    }

    private function addLog(string $type, string $message)
    {
        $this->processLogs[] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => now()->format('H:i:s')
        ];
    }

    private function getValidationRules(): array
    {
        return match ($this->currentStep) {
            2 => [
                'dbHost' => 'required|string',
                'dbPort' => 'required|numeric',
                'dbName' => 'required|string|max:64',
                'dbUsername' => 'required|string',
                'appName' => 'required|string|max:255',
                'appUrl' => 'required|url',
            ],
            6 => [
                'adminName' => 'required|string|min:3|max:255',
                'adminEmail' => 'required|email|max:255',
                'adminPassword' => 'required|string|min:8|confirmed',
            ],
            default => []
        };
    }

    #[Layout('layouts.appw')]
    public function render()
    {
        return view('livewire.setup-wizard');
    }
}
