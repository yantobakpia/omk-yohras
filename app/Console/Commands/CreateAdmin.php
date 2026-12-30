<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'omk:admin
        {name : Nama lengkap pengelola}
        {email : Alamat email untuk login}
        {--password= : Kata sandi (minimal 8 karakter). Diminta interaktif bila kosong}
        {--reset : Setel ulang kata sandi bila email sudah terdaftar}';

    protected $description = 'Membuat akun pengelola panel admin OMK atau menyetel ulang kata sandinya';

    public function handle(): int
    {
        $name = (string) $this->argument('name');
        $email = (string) $this->argument('email');

        $validator = Validator::make(compact('name', 'email'), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Kata sandi (minimal 8 karakter)');

        if (! is_string($password) || strlen($password) < 8) {
            $this->error('Kata sandi minimal 8 karakter.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user && ! $this->option('reset')) {
            $this->error("Email {$email} sudah terdaftar. Gunakan --reset untuk menyetel ulang kata sandi.");

            return self::FAILURE;
        }

        if ($user) {
            $user->forceFill([
                'name' => $name,
                'password' => Hash::make($password),
                'is_active' => true,
            ])->save();

            $this->info("Kata sandi {$email} diperbarui.");

            return self::SUCCESS;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $this->info("Akun pengelola {$email} dibuat. Silakan masuk melalui /admin.");

        return self::SUCCESS;
    }
}
