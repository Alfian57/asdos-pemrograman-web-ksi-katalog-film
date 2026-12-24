<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->randomElement([
                'Langit di Ujung Kota',
                'Jejak di Pulau Selatan',
                'Malam Tanpa Bintang',
                'Pulang Sebelum Pagi',
                'Rahasia di Balik Pintu',
                'Perjalanan Terakhir',
                'Satu Hari di Yogyakarta',
                'Cahaya dari Utara',
                'Misi di Tengah Hutan',
                'Musim Hujan Terakhir',
                'Suara dari Masa Lalu',
                'Rumah di Tepi Laut',
                'Tamu dari Galaksi Jauh',
                'Peta Menuju Puncak',
                'Surat untuk Ibu',
                'Kota yang Terlupakan',
                'Di Antara Dua Dunia',
                'Hari Ketika Hujan Berhenti',
                'Penjaga Mercusuar',
                'Pesta di Rumah Nenek',
            ]),
            'deskripsi' => fake()->randomElement([
                'Seorang jurnalis kembali ke kampung halamannya untuk menyelidiki hilangnya seorang sahabat lama.',
                'Sekelompok teman bekerja sama melewati perjalanan panjang yang mengubah cara mereka memandang keluarga.',
                'Seorang penjaga malam menemukan petunjuk yang menghubungkan kejadian hari ini dengan rahasia masa lalu.',
                'Dua saudara berusaha menyelamatkan rumah keluarga sambil berdamai dengan perbedaan mereka.',
                'Seorang peneliti muda memimpin misi untuk memahami fenomena misterius di sebuah pulau terpencil.',
                'Seorang anak dan kakeknya menempuh perjalanan untuk memenuhi janji yang tertunda bertahun-tahun.',
            ]),
            'studio_id' => Studio::query()->inRandomOrder()->value('id') ?? Studio::factory(),
            'thumbnail' => null,
        ];
    }

    public function tanpaThumbnail(): static
    {
        return $this->state(fn (array $attributes) => [
            'thumbnail' => null,
        ]);
    }
}
