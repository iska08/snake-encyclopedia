<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    private array $users = [
        [
            'username' => 'admin-snake',
            'email'    => 'adminsnake@gmail.com',
            'role'     => 'admin',
        ],
        [
            'username' => 'editor-snake',
            'email'    => 'editorsnake@gmail.com',
            'role'     => 'editor',
        ],
        [
            'username' => 'contributor-snake',
            'email'    => 'contributorsnake@gmail.com',
            'role'     => 'contributor',
        ],
    ];

    public function run(): void
    {
        $defaultPassword = Hash::make('password123');

        collect($this->users)->each(function ($user) use ($defaultPassword) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'username'      => $user['username'],
                    'password_hash' => $defaultPassword,
                    'role'          => $user['role'],
                ]
            );
        });
    }
}