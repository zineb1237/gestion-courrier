<?php

namespace Database\Seeders;

use App\Models\Courrier;
use App\Models\Division;
use App\Models\TypeCourrier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nom' => 'EL FARISSI',
                'prenom' => 'Zineb',
                'name' => 'EL FARISSI Zineb',
                'email' => 'admin@wilaya.ma',
                'password' => Hash::make('admin1234'),
                'role' => 'admin',
            ]
        );

        $agent = User::updateOrCreate(
            ['username' => 'agent'],
            [
                'nom' => 'BAIHA',
                'prenom' => 'Fatima Ezzahrae',
                'name' => 'BAIHA Fatima Ezzahrae',
                'email' => 'agent@wilaya.ma',
                'password' => Hash::make('agent1234'),
                'role' => 'agent',
            ]
        );

        $types = collect(['Message', 'Note', 'Lettre', 'Circulaire', 'Rapport', 'Demande'])
            ->mapWithKeys(fn (string $libelle) => [
                $libelle => TypeCourrier::firstOrCreate(['libelle' => $libelle]),
            ]);

        $divisions = collect([
            ['code' => 'RH', 'nom' => 'Ressources Humaines'],
            ['code' => 'DSI', 'nom' => 'Systèmes d\'Information'],
            ['code' => 'DAI', 'nom' => 'Affaires Intérieures'],
            ['code' => 'SM', 'nom' => 'Service du Matériel'],
            ['code' => 'SG', 'nom' => 'Secrétariat Général'],
            ['code' => 'FIN', 'nom' => 'Finances et Budget'],
        ])->mapWithKeys(fn (array $item) => [
            $item['code'] => Division::firstOrCreate(
                ['code' => $item['code']],
                ['nom' => $item['nom']]
            ),
        ]);

        $sampleCourriers = [
            // Courriers Départ
            [
                'direction' => Courrier::DIRECTION_DEPART,
                'numero_courrier' => 'CD-2026-001',
                'numero_arrivee' => null,
                'date_courrier' => '2026-12-02',
                'type_courrier_id' => $types['Note']->id,
                'division_id' => $divisions['RH']->id,
                'correspondant' => 'Ministère de l\'Intérieur',
                'objet' => 'Situation des effectifs du trimestre',
                'observation' => 'Transmis par voie officielle',
                'user_id' => $admin->id,
            ],
            [
                'direction' => Courrier::DIRECTION_DEPART,
                'numero_courrier' => 'CD-2026-002',
                'numero_arrivee' => null,
                'date_courrier' => '2026-12-05',
                'type_courrier_id' => $types['Message']->id,
                'division_id' => $divisions['DSI']->id,
                'correspondant' => 'Annexe Administrative Al Wahda',
                'objet' => 'Mise à jour du réseau intranet local',
                'observation' => 'Intervention planifiée vendredi',
                'user_id' => $agent->id,
            ],
            [
                'direction' => Courrier::DIRECTION_DEPART,
                'numero_courrier' => 'CD-2026-003',
                'numero_arrivee' => null,
                'date_courrier' => '2026-12-09',
                'type_courrier_id' => $types['Lettre']->id,
                'division_id' => $divisions['SG']->id,
                'correspondant' => 'Commune de Laâyoune',
                'objet' => 'Coordination des réunions régionales',
                'observation' => 'Copies envoyées aux services concernés',
                'user_id' => $admin->id,
            ],
            [
                'direction' => Courrier::DIRECTION_DEPART,
                'numero_courrier' => 'CD-2026-004',
                'numero_arrivee' => null,
                'date_courrier' => '2026-12-12',
                'type_courrier_id' => $types['Circulaire']->id,
                'division_id' => $divisions['DAI']->id,
                'correspondant' => 'Ensemble des Caïdats',
                'objet' => 'Organisation des permanences administratives',
                'observation' => 'Application immédiate',
                'user_id' => $agent->id,
            ],
            [
                'direction' => Courrier::DIRECTION_DEPART,
                'numero_courrier' => 'CD-2026-005',
                'numero_arrivee' => null,
                'date_courrier' => '2026-12-16',
                'type_courrier_id' => $types['Rapport']->id,
                'division_id' => $divisions['FIN']->id,
                'correspondant' => 'Trésorerie Régionale',
                'objet' => 'Bilan annuel d\'exécution budgétaire',
                'observation' => 'Validé par le Secrétariat Général',
                'user_id' => $admin->id,
            ],
            [
                'direction' => Courrier::DIRECTION_DEPART,
                'numero_courrier' => 'CD-2026-006',
                'numero_arrivee' => null,
                'date_courrier' => '2026-12-21',
                'type_courrier_id' => $types['Note']->id,
                'division_id' => $divisions['SM']->id,
                'correspondant' => 'Service Maintenance',
                'objet' => 'Dotation en équipements bureautiques',
                'observation' => 'Urgent',
                'user_id' => $agent->id,
            ],
            // Courriers Arrivée
            [
                'direction' => Courrier::DIRECTION_ARRIVEE,
                'numero_courrier' => 'CA-2026-001',
                'numero_arrivee' => '101',
                'date_courrier' => '2026-12-03',
                'type_courrier_id' => $types['Note']->id,
                'division_id' => $divisions['RH']->id,
                'correspondant' => 'Direction Régionale de la Formation',
                'objet' => 'Programme de formation continue 2027',
                'observation' => 'Affecté à la division RH',
                'user_id' => $agent->id,
            ],
            [
                'direction' => Courrier::DIRECTION_ARRIVEE,
                'numero_courrier' => 'CA-2026-002',
                'numero_arrivee' => '102',
                'date_courrier' => '2026-12-07',
                'type_courrier_id' => $types['Demande']->id,
                'division_id' => $divisions['DSI']->id,
                'correspondant' => 'Délégation de la Promotion Nationale',
                'objet' => 'Demande d\'assistance technique serveur',
                'observation' => 'Priorité haute',
                'user_id' => $agent->id,
            ],
            [
                'direction' => Courrier::DIRECTION_ARRIVEE,
                'numero_courrier' => 'CA-2026-003',
                'numero_arrivee' => '103',
                'date_courrier' => '2026-12-11',
                'type_courrier_id' => $types['Lettre']->id,
                'division_id' => $divisions['SG']->id,
                'correspondant' => 'Province de Boujdour',
                'objet' => 'Invitation à la réunion interprovinciale',
                'observation' => 'Réponse attendue avant le 20/12',
                'user_id' => $admin->id,
            ],
            [
                'direction' => Courrier::DIRECTION_ARRIVEE,
                'numero_courrier' => 'CA-2026-004',
                'numero_arrivee' => '104',
                'date_courrier' => '2026-12-15',
                'type_courrier_id' => $types['Message']->id,
                'division_id' => $divisions['DAI']->id,
                'correspondant' => 'Préfecture de Police',
                'objet' => 'Compte rendu hebdomadaire de sécurité',
                'observation' => 'Classé après lecture',
                'user_id' => $agent->id,
            ],
            [
                'direction' => Courrier::DIRECTION_ARRIVEE,
                'numero_courrier' => 'CA-2026-005',
                'numero_arrivee' => '105',
                'date_courrier' => '2026-12-20',
                'type_courrier_id' => $types['Note']->id,
                'division_id' => $divisions['RH']->id,
                'correspondant' => 'Ministère de l\'Intérieur',
                'objet' => 'Calendrier des congés administratifs',
                'observation' => 'À diffuser à toutes les divisions',
                'user_id' => $admin->id,
            ],
        ];

        foreach ($sampleCourriers as $data) {
            Courrier::updateOrCreate(
                [
                    'direction' => $data['direction'],
                    'numero_courrier' => $data['numero_courrier'],
                ],
                $data
            );
        }
    }
}
