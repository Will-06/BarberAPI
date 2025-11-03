<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentMessage;
use App\Models\FavoriteList;
use App\Models\FavoriteListItem;
use App\Models\Haircut;
use App\Models\HaircutImage;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear o reutilizar administrador principal
        $admin = User::firstOrCreate(
            ['email' => 'admin@barberia.com'],
            [
                'name' => 'Administrador Principal',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'avatar_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop&crop=face',
            ]
        );

        // Crear algunos clientes
        $clients = User::factory()->client()->count(8)->create();

        // Crear tags
        $tags = Tag::factory()->count(12)->create();

        // Crear cortes de cabello (solo por admin existente)
        $haircuts = Haircut::factory()
            ->count(15)
            ->for($admin, 'admin')
            ->create();

        // Asignar tags a los cortes
        $haircuts->each(function ($haircut) use ($tags) {
            $haircut->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );
        });

        // Crear imágenes adicionales para algunos cortes
        HaircutImage::factory()->count(30)->create();

        // Crear likes de clientes a cortes
        Like::factory()->count(25)->create();

        // Crear listas de favoritos para clientes
        $favoriteLists = FavoriteList::factory()->count(10)->create();

        // Agregar cortes a las listas de favoritos
        FavoriteListItem::factory()->count(20)->create();

        // Crear reseñas
        Review::factory()->count(20)->create();

        // Crear citas
        $appointments = Appointment::factory()->count(12)->create();

        // Crear mensajes de citas
        AppointmentMessage::factory()->count(30)->create();

        // Crear horarios
        Schedule::factory()->state(['admin_id' => $admin->id])->active()->create();
        Schedule::factory()->count(2)->state(['admin_id' => $admin->id])->inactive()->create();
        
        // Crear algunas notificaciones
        Notification::factory()->count(15)->create();

        $this->command->info('✅ Base de datos poblada exitosamente!');
        $this->command->info('👤 Admin: admin@barberia.com / password');
        $this->command->info('🔑 Usa el endpoint /api/login para obtener tu token');
        $this->command->info('📚 Se crearon:');
        $this->command->info('   - 1 administrador');
        $this->command->info('   - 8 clientes');
        $this->command->info('   - 15 cortes de cabello');
        $this->command->info('   - 12 tags');
        $this->command->info('   - 30 imágenes adicionales');
        $this->command->info('   - 25 likes');
        $this->command->info('   - 10 listas de favoritos');
        $this->command->info('   - 20 reseñas');
        $this->command->info('   - 12 citas');
        $this->command->info('   - 30 mensajes de citas');
        $this->command->info('   - 3 horarios');
        $this->command->info('   - 15 notificaciones');
    }
}
