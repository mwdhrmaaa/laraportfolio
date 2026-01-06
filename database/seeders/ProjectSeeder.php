<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Dashboard Analitik',
                'description' => 'Sistem dashboard real-time untuk visualisasi data operasi dan KPI dengan grafik interaktif.',
                'tags' => ['React', 'D3.js', 'Node.js'],
                'link' => '#',
            ],
            [
                'title' => 'Situs E-commerce',
                'description' => 'Platform e-commerce responsif dengan alur checkout yang dipercepat dan integrasi payment gateway.',
                'tags' => ['Next.js', 'Stripe', 'PostgreSQL'],
                'link' => '#',
            ],
            [
                'title' => 'Landing Page Produk',
                'description' => 'Landing page berkonversi tinggi untuk kampanye produk baru dengan A/B testing terintegrasi.',
                'tags' => ['HTML', 'CSS', 'A/B Test'],
                'link' => '#',
            ],
            [
                'title' => 'Aplikasi Task Management',
                'description' => 'Aplikasi manajemen tugas kolaboratif dengan real-time updates dan notifikasi.',
                'tags' => ['Laravel', 'Vue.js', 'WebSocket'],
                'link' => '#',
            ],
            [
                'title' => 'Design System Library',
                'description' => 'Library komponen UI yang accessible dan customizable untuk mempercepat development.',
                'tags' => ['TypeScript', 'Storybook', 'CSS'],
                'link' => '#',
            ],
            [
                'title' => 'Portfolio CMS',
                'description' => 'Content Management System khusus untuk portfolio dengan drag-and-drop editor.',
                'tags' => ['Laravel', 'Livewire', 'SQLite'],
                'link' => '#',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
