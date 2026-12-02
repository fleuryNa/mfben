<?php

namespace App\Modules\Site\Models;

use CodeIgniter\Model;

class AccessLog extends Model
{
    public const EVENTS = [
        'login' => 'Connexion réussie',
        'login_failed' => 'Connexion refusée',
        'logout' => 'Déconnexion',
        'access_denied' => 'Accès refusé',
        'user_created' => 'Compte créé',
        'user_deleted' => 'Compte supprimé',
        'profile_created' => 'Profil créé',
        'profile_updated' => 'Profil modifié',
        'profile_deleted' => 'Profil supprimé',
        'user_updated' => 'Compte modifié',
        'password_reset' => 'Mot de passe réinitialisé',
        'content_saved' => 'Contenu enregistré',
        'publication_changed' => 'Publication modifiée',
        'content_deleted' => 'Contenu supprimé',
        'access_updated' => 'Rôle ou état modifié',
    ];

    protected $table = 'backoffice_access_log';
    protected $returnType = 'array';
    protected $allowedFields = ['actor', 'event', 'target', 'occurred_at'];

    public function record(string $actor, string $event, string $target = ''): void
    {
        $saved = $this->insert([
            'actor' => $actor,
            'event' => $event,
            'target' => $target,
            'occurred_at' => date('Y-m-d H:i:s'),
        ]);
        if ($saved === false) {
            throw new \RuntimeException('Échec de l’enregistrement du journal.');
        }
    }
}
