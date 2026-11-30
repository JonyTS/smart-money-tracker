<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Trade;
use App\Models\RiskSetting;
use App\Models\AuditLog;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear Usuarios de Prueba (Roles RBAC)
        $admin = User::create([
            'name' => 'J. Teran',
            'email' => 'admin@smartmoney.com',
            'password' => Hash::make('12345678'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
            'max_lot' => 50.00,
            'balance' => 15400.00,
        ]);

        User::create([
            'name' => 'A. Lara',
            'email' => 'lara@smartmoney.com',
            'password' => Hash::make('12345678'),
            'role' => 'FUNDED',
            'status' => 'ACTIVE',
            'max_lot' => 10.00,
            'balance' => 1250.00,
        ]);

        User::create([
            'name' => 'P. Garcia',
            'email' => 'garcia@smartmoney.com',
            'password' => Hash::make('12345678'),
            'role' => 'EVAL',
            'status' => 'LOCKED',
            'max_lot' => 2.00,
            'balance' => -110.00,
        ]);

        // 2. Crear Historial de Trading (Bitácora)
        Trade::insert([
            ['user_id' => $admin->id, 'trade_date' => '2026-11-01', 'pair' => 'GBPJPY', 'setup' => 'SMC', 'lot' => 1.00, 'result' => 230.10, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $admin->id, 'trade_date' => '2026-11-03', 'pair' => 'EURUSD', 'setup' => 'BRK', 'lot' => 0.50, 'result' => -110.00, 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $admin->id, 'trade_date' => '2026-11-05', 'pair' => 'USDGBCPY', 'setup' => 'FVG', 'lot' => 1.20, 'result' => 155.20, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Crear Configuración Global de Riesgo
        RiskSetting::create([
            'loss_limit' => -75.00,
            'profit_limit' => 50.21,
            'firewall_active' => true,
        ]);

        // 4. Crear Logs de Auditoría
        AuditLog::insert([
            ['time_label' => '10:42', 'headline' => 'Firewall SecurityGuard activo en servidor SQL...', 'subtitle' => 'Protección CSRF + Validación Eloquent', 'ip_address' => '127.0.0.1', 'created_at' => now(), 'updated_at' => now()],
            ['time_label' => '09:15', 'headline' => 'Límite de Drawdown sincronizado a -75.00 USD...', 'subtitle' => 'Ejecutado por: Admin #1 (J. Teran)', 'ip_address' => '127.0.0.1', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}