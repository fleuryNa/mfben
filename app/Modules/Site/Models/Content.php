<?php

namespace App\Modules\Site\Models;

use CodeIgniter\Model;

class Content extends Model
{
    public const TYPES = [
        'actualite' => 'Actualités et communiqués',
        'page' => 'Pages',
        'document' => 'Publications et documents',
        'video' => 'Vidéos',
        'slide' => 'Carrousel de l’accueil',
        'portrait' => 'Ministre et missions',
        'lien' => 'Liens utiles',
    ];

    public const PAGES = [
        'index' => 'Accueil', 'ministere' => 'Le Ministère', 'budget' => 'Budget',
        'reglementation' => 'Réglementation', 'publications' => 'Publications',
        'actualites' => 'Actualités', 'services' => 'Services', 'contact' => 'Contact',
    ];

    public const RELATED_TYPES = ['document', 'lien', 'actualite'];

    public const CATEGORIES = ['Budget', 'Finances publiques', 'Économie numérique', 'Communiqué'];

    protected $table = 'portal_contents';
    protected $returnType = 'array';
    protected $allowedFields = [
        'kind', 'title', 'summary', 'body', 'category', 'target', 'image',
        'position', 'published_at', 'legacy_slug',
    ];
    protected $useTimestamps = true;

    public function published(): static
    {
        return $this->where('published_at IS NOT NULL')
            ->orderBy('position', 'ASC')
            ->orderBy('published_at', 'DESC')
            ->orderBy('id', 'DESC');
    }

    public static function publicUrl(array $row): string
    {
        if ($row['kind'] === 'page' && isset(self::PAGES[$row['legacy_slug'] ?? ''])) {
            return site_url($row['legacy_slug'] === 'index' ? '' : 'pages/' . $row['legacy_slug'] . '.html');
        }

        return match ($row['kind']) {
            'document', 'lien' => $row['target'],
            'slide', 'portrait' => site_url(),
            'video' => site_url('pages/actualites.html') . '#videos',
            default => site_url('contenus/' . $row['id']),
        };
    }
}
