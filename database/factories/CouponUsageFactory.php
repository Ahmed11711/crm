<?php
namespace Database\Factories;
use App\Models\CouponUsage;
use Illuminate\Database\Eloquent\Factories\Factory;
class CouponUsageFactory extends Factory {
    protected $model = CouponUsage::class;
    public function definition(): array {
        return [
            'coupon_id' => 1,
            'user_id' => 1,
            'order_id' => 1,
            'discount_amount' => $this->faker->word,
        ];
    }
}