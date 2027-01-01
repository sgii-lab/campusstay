<?php

namespace Database\Factories;

use App\Modules\Providers\Models\Organisation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organisation>
 */
class OrganisationFactory extends Factory
{
    protected $model = Organisation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'business',
            'name' => fake()->company(),
            'contact_email' => fake()->safeEmail(),
        ];
    }
}
