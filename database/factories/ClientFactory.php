<?php
namespace Database\Factories;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
class ClientFactory extends Factory {
    protected $model = Client::class;
    public function definition(): array {
        return [
            'name' => $this->faker->word,
            'phone' => $this->faker->word,
            'whatsapp' => $this->faker->word,
            'email' => $this->faker->unique()->safeEmail,
            'company_name' => $this->faker->word,
            'city' => $this->faker->word,
            'category' => $this->faker->word,
            'status' => $this->faker->word,
            'source' => $this->faker->word,
            'campaign_name' => $this->faker->word,
            'interested_service' => $this->faker->word,
            'assigned_to' => $this->faker->word,
            'lead_next_action' => $this->faker->word,
            'last_contact_date' => $this->faker->word,
            'next_follow_up_date' => $this->faker->word,
        ];
    }
}