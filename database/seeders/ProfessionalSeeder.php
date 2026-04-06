<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Professional;

class ProfessionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Professional::updateOrCreate(['id' => 1], [
            'name' => 'Dra. Ana Silva',
            'specialty' => 'Psicologia Clínica',
            'description' => 'Especialista em Terapia Cognitivo-Comportamental com 10 anos de experiência.',
            'services_offered' => 'Psicoterapia individual, Orientação profissional, Terapia de casal.',
            'services_not_offered' => 'Atendimento infantil, Avaliação neuropsicológica.',
            'pricing_info' => 'Sessão individual: R$ 200,00. Terapia de casal: R$ 300,00.',
            'location_info' => 'Atendimento online via Google Meet ou presencial na Av. Paulista, 1000 - SP.',
            'ai_personality' => 'acolhedora',
        ]);
    }
}
