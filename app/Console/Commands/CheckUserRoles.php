<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Diagnosa role akun. Secara bawaan HANYA MEMBACA data.
 * Dengan --fix, hanya kolom `role` dua akun bawaan yang dikoreksi; username, email, password, dan data lain tidak disentuh.
 */
class CheckUserRoles extends Command
{
    protected $signature = 'users:check-roles {--fix : Koreksi kolom role akun bawaan yang tertukar}';

    protected $description = 'Periksa (dan opsional perbaiki) role Admin/Editor pada akun bawaan';

    /** username bawaan => role yang seharusnya (lihat UserSeeder). */
    private const EXPECTED = ['adminsimping1903' => 'admin', 'editorsimping1903' => 'editor'];

    /** Dijalankan lewat: php artisan users:check-roles */
    public function handle(): int
    {
        $rows = [];
        $problems = [];

        foreach (User::orderBy('id')->get() as $user) {
            $expected = self::EXPECTED[$user->username] ?? null;
            $valid = in_array($user->role, ['admin', 'editor'], true);
            
            if (! $valid) {
                $status = 'ROLE TIDAK DIKENAL';
            } elseif ($expected && $expected !== $user->role) {
                $status = 'TERTUKAR (seharusnya '.$expected.')';
            } else {
                $status = 'OK';
            }

            if ($status !== 'OK') {
                $problems[] = [$user, $expected];
            }
            $rows[] = [$user->id, $user->username, $user->email, '"'.$user->role.'"', $status];
        }

        $this->table(['ID', 'Username', 'Email', 'Role di database', 'Status'], $rows);

        if (! $problems) {
            $this->info('Semua role akun sudah sesuai.');

            return self::SUCCESS;
        }

        if (! $this->option('fix')) {
            $this->warn('Ada role yang tidak sesuai. Jalankan "php artisan users:check-roles --fix" untuk mengoreksi kolom role akun bawaan.');

            return self::FAILURE;
        }

        foreach ($problems as [$user, $expected]) {
            if ($expected === null) {
                $this->line("Dilewati: {$user->username} (bukan akun bawaan, perbaiki lewat Editor → Manajemen User).");
                continue;
            }
            $user->forceFill(['role' => $expected])->save();
            $this->info("Role {$user->username} dikoreksi menjadi {$expected}.");
        }

        return self::SUCCESS;
    }
}
