<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    private array $users = [
        [
            'name'     => 'Administrator Snake',
            'username' => 'admin-snake',
            'email'    => 'adminsnake@gmail.com',
            'role'     => 'admin',
        ],
        [
            'name'     => 'Editor Snake',
            'username' => 'editor-snake',
            'email'    => 'editorsnake@gmail.com',
            'role'     => 'editor',
        ],
        [
            'name'     => 'Contributor Snake',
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
                    'name'     => $user['name'],
                    'username' => $user['username'],
                    'password' => $defaultPassword,
                    'role'     => $user['role'],
                ]
            );
        });
    }
}
