<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Program;
use App\Models\Candidature;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin Account
        User::firstOrCreate(
    ['email' => 'admin@admin12'],
    [
        'name' => 'Platform Administrator',
        'password' => Hash::make('admin@admin12'),
        'role' => 'admin',
    ]
);

        // 2. Seed Candidate Account
        $candidate = User::create([
            'name' => 'Alpha Startup Founder',
            'email' => 'candidat@candidat',
            'password' => Hash::make('candidat@candidat'),
            'role' => 'user',
        ]);

        // Automatically create a default pending candidature for the default candidate
        Candidature::create([
            'user_id' => $candidate->id,
            'status' => 'pending',
            'note_admin' => 'Welcome Alpha Startup! We have received your initial company registration. Please proceed to upload your pitch deck or business plan so our selection committee can evaluate your eligibility.',
        ]);

        // 3. Seed Starter Incubation Programs
        Program::create([
            'title' => 'INDH - MOHAMMADIA',
            'description' => "Ce programme, ancré dans la Phase III de l’INDH au niveau de la Préfecture de Mohammedia, vise à dynamiser l'écosystème entrepreneurial local et à réduire le chômage des jeunes en milieu urbain et périurbain. À travers la Plateforme des Jeunes de Mohammedia, l'initiative propose un accompagnement de bout en bout : de l'orientation professionnelle à l'appui financier pour la création de projets de l'économie sociale et solidaire. Le programme met également un accent particulier sur l'appui aux secteurs porteurs de la région (services, logistique, numérique) tout en renforçant l'inclusion des femmes et l'amélioration des conditions de scolarisation pour lutter contre le décrochage scolaire.",
            'image' => null,
        ]);

        Program::create([
            'title' => 'INDH - KHEMISSAT',
            'description' => "Conçu spécifiquement pour répondre aux défis territoriaux de la Province de Khemissat, ce programme de l'INDH se concentre sur le développement du monde rural et l'amélioration des conditions de vie des populations les plus vulnérables. Il cible en priorité le désenclavement des douars via l'amélioration des infrastructures de base (accès à l'eau potable, électrification, pistes rurales). En parallèle, le programme met en valeur le capital humain local en soutenant les coopératives agricoles et artisanales (notamment les projets portés par les femmes rurales) et en renforçant l'offre de santé maternelle et infantile.",
            'image' => null,
        ]);
    }
}
