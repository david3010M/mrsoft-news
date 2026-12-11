<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use MoonShine\Models\MoonshineUser;
use MoonShine\Models\MoonshineUserRole;

class MoonshineUserSeeder extends Seeder
{
    /**
     * Crea (o actualiza) el usuario administrador de MoonShine.
     */
    public function run(): void
    {
        MoonshineUserRole::firstOrCreate(
            ['id' => MoonshineUserRole::DEFAULT_ROLE_ID],
            ['name' => 'Admin']
        );

        $email = env('MOONSHINE_ADMIN_EMAIL', 'admin@mrsoft.com');
        $name = env('MOONSHINE_ADMIN_NAME', 'Administrador');
        $password = env('MOONSHINE_ADMIN_PASSWORD', 'password');

        $user = MoonshineUser::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'moonshine_user_role_id' => MoonshineUserRole::DEFAULT_ROLE_ID,
            ]
        );

        $this->command?->info(
            $user->wasRecentlyCreated
                ? 'Usuario MoonShine creado:'
                : 'Usuario MoonShine actualizado:'
        );
        $this->command?->table(
            ['Nombre', 'Usuario (email)', 'Contraseña', 'Panel'],
            [[$name, $email, $password, url(config('moonshine.route.prefix', 'admin'))]]
        );
    }
}
