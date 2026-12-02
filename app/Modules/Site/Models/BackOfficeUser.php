<?php

namespace App\Modules\Site\Models;

use CodeIgniter\Model;

class BackOfficeUser extends Model
{
    public const ROLES = [
        'admin' => 'Administrateur',
        'editor' => 'Éditeur du portail',
        'auditor' => 'Auditeur',
    ];

    protected $table = 'backoffice_users';
    protected $returnType = 'array';
    protected $allowedFields = ['username', 'name', 'password_hash', 'role', 'active', 'session_version', 'photo_user', 'email', 'reset_token_hash', 'reset_expires_at'];
    protected $useTimestamps = true;
    protected $beforeInsert = ['setPhotoDefault'];

    protected function setPhotoDefault(array $event): array
    {
        if ($this->db->fieldExists('photo_user', $this->table)) {
            $event['data']['photo_user'] ??= '';
        }

        return $event;
    }
}
