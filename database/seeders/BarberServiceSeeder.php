<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class BarberServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = Service::all();

        User::role(Role::Barber)->get()->each(function (User $barber) use ($services) {
            $pivotData = $services
                ->random(rand(1, min(5, $services->count())))
                ->mapWithKeys(fn (Service $service) => [
                    $service->id => [
                        'duration' => $service->minimum_duration + fake()->numberBetween(0, 6) * 5,
                        'price' => $service->minimum_price + fake()->numberBetween(0, 4) * 500,
                    ],
                ])
                ->all();

            $barber->barberServices()->syncWithoutDetaching($pivotData);
        });
    }
}
