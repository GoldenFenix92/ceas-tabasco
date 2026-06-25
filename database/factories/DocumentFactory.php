<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'file_path' => 'documents/test.pdf',
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(100, 5000),
            'user_id' => User::factory(),
        ];
    }
}
