<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('pengurus:buat')]
#[Description('Buat akun pengurus untuk masuk ke panel pengelolaan donasi')]
class BuatPengurus extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $nama = text('Nama pengurus', required: true);

        $email = Str::lower(text(
            'Email',
            required: true,
            validate: fn (string $nilai) => Validator::make(['email' => $nilai], ['email' => ['email', 'unique:users,email']])
                ->errors()->first('email') ?: null,
        ));

        $kataSandi = password(
            'Kata sandi (minimal 8 karakter)',
            required: true,
            validate: fn (string $nilai) => Validator::make(['password' => $nilai], ['password' => [Password::defaults()]])
                ->errors()->first('password') ?: null,
        );

        User::query()->create([
            'name' => $nama,
            'email' => $email,
            'password' => $kataSandi,
        ])->forceFill(['email_verified_at' => now()])->save();

        $this->components->info("Akun pengurus {$email} berhasil dibuat. Masuk lewat ".route('login'));

        return self::SUCCESS;
    }
}
