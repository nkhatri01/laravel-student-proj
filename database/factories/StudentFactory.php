<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition()
{
    $sub = fn() => $this->faker->numberBetween(30, 100);

    $s1 = $sub();
    $s2 = $sub();
    $s3 = $sub();
    $s4 = $sub();
    $s5 = $sub();

    $total = $s1 + $s2 + $s3 + $s4 + $s5;
    $percentage = ($total / 500) * 100;

    return [
        'name'       => $this->faker->name,
        'email'      => $this->faker->unique()->safeEmail,
        'mobile'     => $this->faker->phoneNumber,
        'gender'     => $this->faker->randomElement(['male','female','other']),
        'sub1'       => $s1,
        'sub2'       => $s2,
        'sub3'       => $s3,
        'sub4'       => $s4,
        'sub5'       => $s5,
        'total'      => $total,
        'percentage' => round($percentage, 2),
        'result'     => $percentage >= 33 ? 'Pass' : 'Fail',
        'grade'      => $percentage >= 75 ? 'A' :
                        ($percentage >= 60 ? 'B' :
                        ($percentage >= 50 ? 'C' :
                        ($percentage >= 33 ? 'D' : 'F'))),
    ];
}

}
