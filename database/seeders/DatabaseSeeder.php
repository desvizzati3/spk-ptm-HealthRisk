<?php

namespace Database\Seeders;

use App\Models\Bobot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Passwords come from .env (SEED_SUPERADMIN_PASSWORD, SEED_ADMIN_PASSWORD).
        // If they are not set, a random password is generated and shown once in the console.
        $superadminPassword = $this->seedPassword('SEED_SUPERADMIN_PASSWORD', 'superadmin@spk-ptm.test');
        $adminPassword      = $this->seedPassword('SEED_ADMIN_PASSWORD', 'admin@spk-ptm.test');

        // ── Akun superadmin default ────────────────────────────────
        User::firstOrCreate(
            ['email' => 'superadmin@spk-ptm.test'],
            [
                'name'     => 'Super Administrator',
                'password' => Hash::make($superadminPassword),
                'role'     => 'superadmin',
            ]
        );

        // ── Akun admin default ─────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@spk-ptm.test'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make($adminPassword),
                'role'     => 'admin',
            ]
        );

        // ── Bobot Fuzzy AHP (hasil validasi vs Excel Buckley 1985) ──────────
        // Disimpan sebagai persen (0-100) dengan 4 desimal. Total per penyakit = 100.0000.
        $bobots = [
    // Diabetes: PM=0.585253, AF=0.263345, M=0.097975, A=0.053427
    ['penyakit' => 'diabetes', 'kriteria' => 'pola_makan',      'bobot' => 58.5253],
    ['penyakit' => 'diabetes', 'kriteria' => 'aktivitas_fisik',  'bobot' => 26.3345],
    ['penyakit' => 'diabetes', 'kriteria' => 'merokok',          'bobot' =>  9.7975],
    ['penyakit' => 'diabetes', 'kriteria' => 'alkohol',          'bobot' =>  5.3427],

    // Hipertensi: PM=0.582271, AF=0.132580, M=0.078824, A=0.206325
    ['penyakit' => 'hipertensi', 'kriteria' => 'pola_makan',      'bobot' => 58.2271],
    ['penyakit' => 'hipertensi', 'kriteria' => 'aktivitas_fisik',  'bobot' => 13.2580],
    ['penyakit' => 'hipertensi', 'kriteria' => 'merokok',          'bobot' =>  7.8824],
    ['penyakit' => 'hipertensi', 'kriteria' => 'alkohol',          'bobot' => 20.6325],

    // Jantung: PM=0.249842, AF=0.109450, M=0.592249, A=0.048459
    ['penyakit' => 'jantung', 'kriteria' => 'pola_makan',      'bobot' => 24.9842],
    ['penyakit' => 'jantung', 'kriteria' => 'aktivitas_fisik',  'bobot' => 10.9450],
    ['penyakit' => 'jantung', 'kriteria' => 'merokok',          'bobot' => 59.2249],
    ['penyakit' => 'jantung', 'kriteria' => 'alkohol',          'bobot' =>  4.8459],

    // Stroke: PM=0.344465, AF=0.119180, M=0.475869, A=0.060486
    ['penyakit' => 'stroke', 'kriteria' => 'pola_makan',      'bobot' => 34.4465],
    ['penyakit' => 'stroke', 'kriteria' => 'aktivitas_fisik',  'bobot' => 11.9180],
    ['penyakit' => 'stroke', 'kriteria' => 'merokok',          'bobot' => 47.5869],
    ['penyakit' => 'stroke', 'kriteria' => 'alkohol',          'bobot' =>  6.0486],
];

foreach ($bobots as $row) {
    Bobot::updateOrCreate(
        ['penyakit' => $row['penyakit'], 'kriteria' => $row['kriteria']],
        ['bobot' => $row['bobot']]
    );
}


    }

    private function seedPassword(string $envKey, string $email): string
    {
        $password = env($envKey);
        if (! $password) {
            $password = Str::password(16);
            $this->command?->warn("No {$envKey} set. Generated password for {$email} (applied only if the account is new): {$password}");
        }

        return $password;
    }
}
