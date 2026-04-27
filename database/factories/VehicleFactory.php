<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $makes = ['Honda', 'Toyota', 'BMW', 'Mercedes', 'Ford', 'Chevrolet', 'Nissan', 'Hyundai'];
        $models = ['Civic', 'Corolla', '320i', 'C-Class', 'F-150', 'Malibu', 'Altima', 'Elantra'];
        $vehicleTypes = ['sedan', 'suv', 'truck', 'luxury', 'van', 'compact'];
        $fuelTypes = ['petrol', 'diesel', 'hybrid', 'electric'];
        $transmissions = ['manual', 'automatic'];
        $colors = ['Red', 'Blue', 'Black', 'White', 'Silver', 'Gray', 'Green', 'Yellow'];
        $statuses = ['available', 'rented', 'maintenance', 'retired'];

        $make = $this->faker->randomElement($makes);
        $model = $this->faker->randomElement($models);

        return [
            'make' => $make,
            'model' => $model,
            'year' => $this->faker->numberBetween(2015, 2024),
            'registration_number' => strtoupper($this->faker->bothify('???-###')),
            'license_plate' => strtoupper($this->faker->bothify('??##???')),
            'vehicle_type' => $this->faker->randomElement($vehicleTypes),
            'fuel_type' => $this->faker->randomElement($fuelTypes),
            'transmission' => $this->faker->randomElement($transmissions),
            'seats' => $this->faker->numberBetween(4, 8),
            'price_per_day' => $this->faker->numberBetween(30, 200),
            'description' => $this->faker->sentence(10),
            'color' => $this->faker->randomElement($colors),
            'vin' => strtoupper($this->faker->bothify('???##??###?????')),
            'mileage' => $this->faker->numberBetween(0, 150000),
            'status' => $this->faker->randomElement($statuses),
            'image' => null,
        ];
    }
}
