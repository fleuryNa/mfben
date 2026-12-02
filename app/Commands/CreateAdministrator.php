<?php

namespace App\Commands;

use App\Modules\Site\Models\BackOfficeProfile;
use App\Modules\Site\Models\BackOfficeUser;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class CreateAdministrator extends BaseCommand
{
    protected $group = 'MFBEN';
    protected $name = 'mfben:creer-admin';
    protected $description = 'Crée le premier administrateur enregistré en base.';

    public function run(array $params)
    {
        $username = strtolower(trim((string) ($params[0] ?? '')));
        if (! preg_match('/^[a-z0-9_.@-]{3,64}$/D', $username)
            || $username === strtolower(trim((string) env('portal.adminUsername', '')))) {
            CLI::error('Utilisation : php spark mfben:creer-admin identifiant (3 à 64 caractères, hors compte de secours).');
            return EXIT_ERROR;
        }
        $db = db_connect();
        $db->transBegin();
        try {
            (new BackOfficeProfile($db))->lockAdministration();
            if ($db->table('backoffice_users')->where('role', 'admin')->where('active', 1)->countAllResults() > 0) {
                $db->transRollback();
                CLI::error('Un administrateur est déjà actif. Créez les autres comptes depuis le back-office.');
                return EXIT_ERROR;
            }
            $password = bin2hex(random_bytes(16));
            $created = (new BackOfficeUser($db))->insert([
                'username' => $username, 'name' => 'Administrateur MFBEN',
                'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'admin',
                'active' => 1, 'session_version' => bin2hex(random_bytes(16)),
            ]);
            if ($created === false || ! $db->transStatus() || ! $db->transCommit()) {
                throw new \RuntimeException('Transaction annulée.');
            }
        } catch (Throwable $error) {
            $db->transRollback();
            CLI::error('Création impossible. Vérifiez la migration, la connexion et la disponibilité de l’identifiant.');
            return EXIT_ERROR;
        }
        CLI::write('Compte administrateur créé : ' . $username, 'green');
        CLI::write('Mot de passe généré : ' . $password);
        return EXIT_SUCCESS;
    }
}
