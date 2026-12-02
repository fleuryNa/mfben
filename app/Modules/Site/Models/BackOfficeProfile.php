<?php

namespace App\Modules\Site\Models;

use CodeIgniter\Model;

class BackOfficeProfile extends Model
{
    protected $table = 'backoffice_profiles';
    protected $primaryKey = 'code';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['code', 'label'];

    public function labels(): array
    {
        return array_column($this->orderBy('label')->findAll(), 'label', 'code');
    }

    public function lockAdministration(): void
    {
        $table = $this->db->protectIdentifiers($this->db->prefixTable($this->table));
        $result = $this->db->query("SELECT code FROM {$table} WHERE code = ? FOR UPDATE", ['admin']);
        if ($result === false || $result->getNumRows() !== 1) {
            throw new \RuntimeException('Profil administrateur indisponible.');
        }
    }
}
