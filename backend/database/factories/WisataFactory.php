<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Wisata>
 */
class WisataFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $destinations = [
            'Pantai Kuta', 'Pantai Tanjung Aan', 'Pulau Komodo', 'Raja Ampat', 'Pulau Bunaken',
            'Gili Trawangan', 'Pantai Pink', 'Pulau Derawan', 'Wakatobi', 'Kepulauan Seribu',
            'Labuan Bajo', 'Nusa Penida', 'Pulau Togean', 'Pantai Ora', 'Pulau Moyo',
            'Pantai Senggigi', 'Gili Air', 'Pulau Weh', 'Karimunjawa', 'Pulau Belitung'
        ];

        $locations = [
            'Bali', 'Lombok', 'NTT', 'Papua Barat', 'Sulawesi Utara',
            'NTB', 'Kalimantan Timur', 'Sulawesi Tenggara', 'DKI Jakarta',
            'Maluku', 'Jawa Tengah', 'Bangka Belitung'
        ];

        $categories = ['Pantai', 'Pulau', 'Snorkeling', 'Diving'];

        return [
            'nama_wisata' => fake()->randomElement($destinations) . ' ' . fake()->city(),
            'lokasi' => fake()->randomElement($locations),
            'kategori' => fake()->randomElement($categories),
            'deskripsi' => fake()->paragraph(3),
            'rating' => fake()->randomFloat(1, 3.5, 5.0),
            'gambar_url' => 'https://picsum.photos/seed/' . fake()->unique()->word() . '/800/600.jpg',
        ];
    }
}
