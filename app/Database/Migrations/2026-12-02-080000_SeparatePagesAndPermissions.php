<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SeparatePagesAndPermissions extends Migration
{
    public function up()
    {
        foreach (['backoffice_profiles', 'backoffice_permissions'] as $table) {
            $this->forge->addField([
                'code' => ['type' => 'VARCHAR', 'constraint' => 40],
                'label' => ['type' => 'VARCHAR', 'constraint' => 100],
            ]);
            $this->forge->addKey('code', true);
            $this->forge->createTable($table, true);
        }
        $this->forge->addField([
            'profile_code' => ['type' => 'VARCHAR', 'constraint' => 40],
            'permission_code' => ['type' => 'VARCHAR', 'constraint' => 40],
        ]);
        $this->forge->addKey(['profile_code', 'permission_code'], true);
        $this->forge->addForeignKey('profile_code', 'backoffice_profiles', 'code');
        $this->forge->addForeignKey('permission_code', 'backoffice_permissions', 'code');
        $this->forge->createTable('backoffice_profile_permissions', true);

        $this->forge->addField([
            'page_id' => ['type' => 'INT', 'unsigned' => true],
            'resource_id' => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addKey(['page_id', 'resource_id'], true);
        $this->forge->addForeignKey('page_id', 'portal_contents', 'id', '', 'CASCADE');
        $this->forge->addForeignKey('resource_id', 'portal_contents', 'id', '', 'CASCADE');
        $this->forge->createTable('portal_page_resources', true);

        foreach (\App\Modules\Site\Models\BackOfficeUser::ROLES as $code => $label) {
            $this->db->table('backoffice_profiles')->ignore(true)->insert(compact('code', 'label'));
        }
        $permissions = [
            'accounts.manage' => ['Gérer les comptes', ['admin']],
            'audit.read' => ['Consulter le journal', ['admin', 'auditor']],
            'portal.edit' => ['Préparer les contenus', ['admin', 'editor']],
            'portal.publish' => ['Publier et retirer les contenus', ['admin']],
        ];
        foreach ($permissions as $code => [$label, $profiles]) {
            $this->db->table('backoffice_permissions')->ignore(true)->insert(compact('code', 'label'));
            foreach ($profiles as $profile) {
                $this->db->table('backoffice_profile_permissions')->ignore(true)->insert([
                    'profile_code' => $profile, 'permission_code' => $code,
                ]);
            }
        }
    }

    public function down()
    {
        foreach (['portal_page_resources', 'backoffice_profile_permissions', 'backoffice_permissions', 'backoffice_profiles'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
