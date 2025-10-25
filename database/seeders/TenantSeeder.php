<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer le premier tenant (Acme Corp)
        $tenant1 = Tenant::create([
            'name' => 'Acme Corp',
            'slug' => 'acme-corp',
        ]);

        $owner1 = User::create([
            'name'      => 'John Doe',
            'email'     => 'john@acme.com',
            'password'  => Hash::make('password'),
            'tenant_id' => $tenant1->id,
            'role'      => 'owner',
        ]);

        $admin1 = User::create([
            'name'      => 'Jane Smith',
            'email'     => 'jane@acme.com',
            'password'  => Hash::make('password'),
            'tenant_id' => $tenant1->id,
            'role'      => 'admin',
        ]);

        $member1 = User::create([
            'name'      => 'Bob Wilson',
            'email'     => 'bob@acme.com',
            'password'  => Hash::make('password'),
            'tenant_id' => $tenant1->id,
            'role'      => 'member',
        ]);

        // Projets pour Acme Corp
        $project1 = Project::create([
            'tenant_id'   => $tenant1->id,
            'name'        => 'Site Web Corporate',
            'description' => 'Refonte du site web de l\'entreprise',
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title'      => 'Concevoir les maquettes',
            'status'     => 'done',
            'deadline'   => now()->subDays(5),
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title'      => 'Développer le frontend',
            'status'     => 'doing',
            'deadline'   => now()->addDays(10),
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title'      => 'Intégrer le CMS',
            'status'     => 'todo',
            'deadline'   => now()->addDays(20),
        ]);

        $project2 = Project::create([
            'tenant_id'   => $tenant1->id,
            'name'        => 'Application Mobile',
            'description' => 'Développement de l\'application mobile iOS et Android',
        ]);

        Task::create([
            'project_id' => $project2->id,
            'title'      => 'Définir les fonctionnalités',
            'status'     => 'done',
        ]);

        Task::create([
            'project_id' => $project2->id,
            'title'      => 'Créer les wireframes',
            'status'     => 'doing',
        ]);

        // Créer le second tenant (TechStart Inc)
        $tenant2 = Tenant::create([
            'name' => 'TechStart Inc',
            'slug' => 'techstart-inc',
        ]);

        $owner2 = User::create([
            'name'      => 'Alice Johnson',
            'email'     => 'alice@techstart.com',
            'password'  => Hash::make('password'),
            'tenant_id' => $tenant2->id,
            'role'      => 'owner',
        ]);

        $admin2 = User::create([
            'name'      => 'David Brown',
            'email'     => 'david@techstart.com',
            'password'  => Hash::make('password'),
            'tenant_id' => $tenant2->id,
            'role'      => 'admin',
        ]);

        // Projets pour TechStart Inc
        $project3 = Project::create([
            'tenant_id'   => $tenant2->id,
            'name'        => 'Plateforme SaaS',
            'description' => 'Développement de la plateforme SaaS B2B',
        ]);

        Task::create([
            'project_id' => $project3->id,
            'title'      => 'Architecture système',
            'status'     => 'done',
            'deadline'   => now()->subDays(15),
        ]);

        Task::create([
            'project_id' => $project3->id,
            'title'      => 'API REST',
            'status'     => 'doing',
            'deadline'   => now()->addDays(7),
        ]);

        Task::create([
            'project_id' => $project3->id,
            'title'      => 'Interface utilisateur',
            'status'     => 'todo',
            'deadline'   => now()->addDays(14),
        ]);

        Task::create([
            'project_id' => $project3->id,
            'title'      => 'Tests automatisés',
            'status'     => 'todo',
        ]);

        $project4 = Project::create([
            'tenant_id'   => $tenant2->id,
            'name'        => 'Migration Cloud',
            'description' => 'Migration de l\'infrastructure vers AWS',
        ]);

        Task::create([
            'project_id' => $project4->id,
            'title'      => 'Audit infrastructure actuelle',
            'status'     => 'done',
        ]);

        Task::create([
            'project_id' => $project4->id,
            'title'      => 'Configurer environnement AWS',
            'status'     => 'doing',
        ]);

        $this->command->info('✓ 2 tenants créés avec utilisateurs, projets et tâches');
        $this->command->info('');
        $this->command->info('Tenant 1: Acme Corp');
        $this->command->info('  - john@acme.com (owner) / password');
        $this->command->info('  - jane@acme.com (admin) / password');
        $this->command->info('  - bob@acme.com (member) / password');
        $this->command->info('');
        $this->command->info('Tenant 2: TechStart Inc');
        $this->command->info('  - alice@techstart.com (owner) / password');
        $this->command->info('  - david@techstart.com (admin) / password');
    }
}
