<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePortalContents extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'kind' => ['type' => 'VARCHAR', 'constraint' => 16],
            'title' => ['type' => 'VARCHAR', 'constraint' => 200],
            'summary' => ['type' => 'TEXT'],
            'body' => ['type' => 'TEXT'],
            'category' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => ''],
            'target' => ['type' => 'VARCHAR', 'constraint' => 2048, 'default' => ''],
            'image' => ['type' => 'VARCHAR', 'constraint' => 2048, 'default' => ''],
            'position' => ['type' => 'INT', 'default' => 0],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'legacy_slug' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['kind', 'published_at']);
        $this->forge->addUniqueKey('legacy_slug');
        $this->forge->createTable('portal_contents');
        $now = date('Y-m-d H:i:s');
        $rows = [
            [
                'kind' => 'actualite',
                'title' => 'Loi de finances 2026–2027 : préparation des textes d’application',
                'summary' => 'Une équipe multisectorielle a travaillé du 6 au 11 juillet à la préparation des textes d’application de la loi de finances.',
                'body' => 'La publication du ministère présente les travaux engagés après la promulgation de la loi. Le texte de la loi est accessible dans la rubrique Budget.',
                'category' => 'Budget',
                'target' => '',
                'image' => 'assets/portail/images/reunion.jpg',
                'position' => 10,
                'published_at' => '2026-07-12 00:00:00',
                'legacy_slug' => 'actualite-detail',
            ],
            [
                'kind' => 'actualite',
                'title' => 'Clôture de l’exercice 2025–2026 et préparation du budget suivant',
                'summary' => 'Le ministère a examiné l’exécution budgétaire et les dossiers susceptibles d’être reportés à l’exercice suivant.',
                'body' => 'La réunion du 26 juin a réuni des responsables de la dépense publique, de la comptabilité et de la trésorerie. Elle a également abordé la transition vers l’exercice 2026–2027.',
                'category' => 'Finances publiques',
                'target' => '',
                'image' => 'assets/portail/images/budget.jpg',
                'position' => 20,
                'published_at' => '2026-06-26 00:00:00',
                'legacy_slug' => 'cloture-budgetaire',
            ],
            [
                'kind' => 'actualite',
                'title' => 'Le Burundi participe aux travaux sur un marché numérique est-africain',
                'summary' => 'Le Burundi a pris part au forum régional sur le numérique pour le développement, organisé à Arusha, en Tanzanie.',
                'body' => 'Le forum a permis aux participants d’échanger sur la construction d’un marché numérique commun en Afrique de l’Est.',
                'category' => 'Économie numérique',
                'target' => '',
                'image' => 'assets/portail/images/numerique.jpg',
                'position' => 30,
                'published_at' => '2026-06-26 00:00:00',
                'legacy_slug' => 'marche-numerique',
            ],
            [
                'kind' => 'video',
                'title' => 'Le cadrage budgétaire 2026–2027 expliqué par le ministre',
                'summary' => 'Le Dr Alain Ndikumana revient sur les orientations de la lettre de cadrage de l’exercice 2026–2027.',
                'body' => '',
                'category' => '',
                'target' => 'dvl1PySGm_U',
                'image' => 'assets/portail/images/video-cadrage.webp',
                'position' => 10,
                'published_at' => null,
                'legacy_slug' => null,
            ],
            [
                'kind' => 'lien',
                'title' => 'Office Burundais des Recettes',
                'summary' => 'Fiscalité et douanes',
                'body' => '',
                'category' => '',
                'target' => 'https://www.obr.bi/',
                'image' => '',
                'position' => 10,
                'published_at' => null,
                'legacy_slug' => null,
            ],
            [
                'kind' => 'lien',
                'title' => 'Banque de la République du Burundi',
                'summary' => 'Monnaie et secteur bancaire',
                'body' => '',
                'category' => '',
                'target' => 'https://www.brb.bi/',
                'image' => '',
                'position' => 20,
                'published_at' => null,
                'legacy_slug' => null,
            ],
            [
                'kind' => 'lien',
                'title' => 'Institut National de la Statistique du Burundi',
                'summary' => 'Statistiques nationales',
                'body' => '',
                'category' => '',
                'target' => 'https://www.insbu.bi/',
                'image' => '',
                'position' => 30,
                'published_at' => null,
                'legacy_slug' => null,
            ],
            [
                'kind' => 'lien',
                'title' => 'Agence de Régulation et de Contrôle des Télécommunications',
                'summary' => 'Télécommunications',
                'body' => '',
                'category' => '',
                'target' => 'https://www.arct.gov.bi/',
                'image' => '',
                'position' => 40,
                'published_at' => null,
                'legacy_slug' => null,
            ],
        ];
        foreach ($rows as &$row) {
            $row['published_at'] ??= $now;
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }
        unset($row);
        $this->db->table('portal_contents')->insertBatch($rows);
    }

    public function down()
    {
        $this->forge->dropTable('portal_contents', true);
    }
}
