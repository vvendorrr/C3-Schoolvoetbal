<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Game;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Testaccounts uit het testplan (hoofdstuk 5.2).
     *
     * De rol- en schoolkoppeling volgt zodra de users-tabel de kolommen
     * role_id en school_id heeft (zie het ERD). Tot die tijd staat de rol
     * alleen in de naam.
     *
     * @var array<int, array{name: string, email: string}>
     */
    private const TESTACCOUNTS = [
        ['name' => 'School A', 'email' => 'school-a@example.test'],
        ['name' => 'School B', 'email' => 'school-b@example.test'],
        ['name' => 'Scheidsrechter 1 (school C)', 'email' => 'ref1@example.test'],
        ['name' => 'Scheidsrechter 2 (school A)', 'email' => 'ref2@example.test'],
        ['name' => 'Organisatie', 'email' => 'organisatie@example.test'],
        ['name' => 'Beheerder', 'email' => 'beheerder@example.test'],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Testaccounts mogen nooit op productie komen.
        if (! app()->environment('local', 'testing')) {
            return;
        }

        // Het wachtwoord wordt apart afgesproken en staat niet in de code.
        // Zet TESTACCOUNT_WACHTWOORD in je eigen .env.
        $wachtwoord = env('TESTACCOUNT_WACHTWOORD', 'password');

        foreach (self::TESTACCOUNTS as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($wachtwoord),
                    'email_verified_at' => now(),
                ],
            );
        }

        $games = [
            ['09:00', 'Veld 1', 'School A 1 - School C 1', 'Poule A'],
            ['09:30', 'Veld 2', 'School B 1 - School C 2', 'Poule B'],
            ['10:00', 'Veld 1', 'School A 2 - School B 1', 'Poule A'],
            ['10:30', 'Veld 3', 'School C 1 - School B 2', 'Poule B'],
        ];

        foreach ($games as [$time, $field, $opponents, $pool]) {
            Game::updateOrCreate(
                compact('time', 'field', 'opponents', 'pool'),
            );
        }
    }
}