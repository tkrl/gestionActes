<?php

namespace Database\Seeders;

use App\Models\Publication;
use App\Models\Centre;
use Illuminate\Database\Seeder;

class PublicationSeeder extends Seeder
{
    public function run(): void
    {
        $centre = Centre::query()->first();

        Publication::query()->updateOrCreate(
            ['acte_number' => 'ACTE-2026-0001'],
            [
                'centre_id' => $centre?->id,
                'child_full_name' => 'KAMGA Junior',
                'birth_date' => '2025-12-12',
                'status' => Publication::STATUS_PUBLISHED,
                'published_at' => now()->subDays(2),
                'pdf_path' => null,
            ]
        );
    }
}
