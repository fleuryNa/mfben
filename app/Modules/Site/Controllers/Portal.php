<?php

namespace App\Modules\Site\Controllers;

use App\Controllers\BaseController;
use App\Modules\Site\Models\Content;
use CodeIgniter\Exceptions\PageNotFoundException;

class Portal extends BaseController
{
    private const PAGES = [
        'actualite-detail',
        'actualites',
        'budget',
        'cloture-budgetaire',
        'contact',
        'marche-numerique',
        'ministere',
        'publications',
        'recherche',
        'reglementation',
        'services',
    ];

    private const LEGACY_ARTICLES = ['actualite-detail', 'cloture-budgetaire', 'marche-numerique'];

    public function index(): string
    {
        return $this->page('index');
    }

    public function page(string $page)
    {
        if ($page !== 'index' && ! in_array($page, self::PAGES, true)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $dynamic = $this->enabled();
        if ($dynamic && in_array($page, self::LEGACY_ARTICLES, true)) {
            $row = (new Content())->published()->where('legacy_slug', $page)->first();
            if ($row === null) {
                throw PageNotFoundException::forPageNotFound();
            }

            return redirect()->to(Content::publicUrl($row));
        }

        $fiche = $dynamic && isset(Content::PAGES[$page])
            ? (new Content())->published()->where('kind', 'page')->where('legacy_slug', $page)->first()
            : null;

        return view('portail/pages/' . $page, [
            'archive' => $this->archiveList($page),
            'fiche' => $fiche,
            'pageResources' => $fiche ? $this->resources((int) $fiche['id']) : [],
            'page' => $page,
            'dynamic' => $dynamic,
            'articles' => $this->getPublished('actualite', $page === 'index' ? 3 : ($page === 'actualites' ? null : 0)),
            'videos' => $this->getPublished('video', $page === 'index' ? 1 : ($page === 'actualites' ? null : 0)),
            'links' => $this->getPublished('lien', $page === 'index' ? null : 0),
            'documents' => $this->getPublished('document', $page === 'index' ? 3 : ($page === 'publications' ? null : 0)),
            'slides' => $this->getPublished('slide', $page === 'index' ? 8 : 0),
            'portrait' => $this->getPublished('portrait', $page === 'index' ? 1 : 0)[0] ?? null,
            'extraPages' => $dynamic && $page === 'publications'
                ? $this->withoutArchive((new Content())->published())->where('kind', 'page')->where('legacy_slug', null)->findAll() : [],
        ]);
    }

    public function detail(int $id)
    {
        if (! $this->enabled()) {
            throw PageNotFoundException::forPageNotFound();
        }
        $content = (new Content())->published()->whereIn('kind', ['actualite', 'page'])->find($id);
        if ($content === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($content['kind'] === 'page' && isset(Content::PAGES[$content['legacy_slug'] ?? ''])) {
            return redirect()->to(Content::publicUrl($content));
        }
        return view('portail/contenu', [
            'page' => $content['kind'] === 'actualite' ? 'actualites' : 'publications',
            'content' => $content,
            'pageResources' => $this->resources($id),
            'archiveCategories' => $this->archiveCategories($id),
        ]);
    }

    public function searchIndex()
    {
        if (! $this->enabled()) {
            return $this->response->setJSON(['dynamic' => false, 'records' => []]);
        }
        $query = $this->request->getGet('q');
        $query = is_string($query) ? mb_substr(trim($query), 0, 200) : '';
        $model = (new Content())->published()->whereNotIn('kind', ['slide', 'portrait']);
        foreach (preg_split('/\\s+/u', $query, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $term) {
            $model->groupStart()->like('title', $term)->orLike('summary', $term)->orLike('category', $term);
            if ($this->archiveEnabled()) {
                $db = db_connect();
                $matches = $db->table('portal_wp_content_categories x')->select('x.content_id')
                    ->join('portal_wp_categories t', 't.wp_term_id = x.wp_term_id')->like('t.label', $term);
                $model->orWhereIn('id', $matches);
            }
            $model->groupEnd();
        }

        $records = [];
        foreach ($model->findAll(100) as $row) {
            $records[] = [
                'title' => $row['title'],
                'text' => $row['summary'],
                'kind' => $row['category'] ?: Content::TYPES[$row['kind']],
                'url' => Content::publicUrl($row),
            ];
        }

        return $this->response->setJSON(['dynamic' => true, 'records' => $records]);
    }

    private function resources(int $pageId): array
    {
        $ids = db_connect()->table('portal_page_resources')->select('resource_id')
            ->where('page_id', $pageId)->get()->getResultArray();

        return $ids === [] ? [] : (new Content())->published()->whereIn('kind', Content::RELATED_TYPES)
            ->whereIn('id', array_column($ids, 'resource_id'))->findAll();
    }

    private function enabled(): bool
    {
        return filter_var(env('portal.databaseEnabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    private function getPublished(string $kind, ?int $limit): array
    {
        if ($limit === 0 || ! $this->enabled()) {
            return [];
        }

        return $this->withoutArchive((new Content())->published())->where('kind', $kind)->findAll($limit);
    }

    public function ancienneAdresse(string $annee, string $mois, string $jour, string $slug)
    {
        if (! $this->archiveEnabled()) {
            throw PageNotFoundException::forPageNotFound();
        }

        $path = '/' . $annee . '/' . $mois . '/' . $jour . '/' . rawurlencode(rawurldecode($slug)) . '/';
        $record = db_connect()->table('portal_wp_archive')->select('content_id')->where('old_path', $path)->get()->getRowArray();
        $content = $record ? (new Content())->published()->where('kind', 'actualite')->find($record['content_id']) : null;
        if (! $content) {
            throw PageNotFoundException::forPageNotFound();
        }

        return redirect()->to(Content::publicUrl($content), 301);
    }

    private function archiveCategories(int $id): array
    {
        if (! $this->archiveEnabled()) {
            return [];
        }

        return db_connect()->table('portal_wp_content_categories x')->select('t.label')
            ->join('portal_wp_categories t', 't.wp_term_id = x.wp_term_id')
            ->where('x.content_id', $id)->orderBy('t.label')->get()->getResultArray();
    }

    private function archiveEnabled(): bool
    {
        static $available;
        return $available ??= $this->enabled() && db_connect()->tableExists('portal_wp_archive');
    }

    private function withoutArchive(Content $model): Content
    {
        if ($this->archiveEnabled()) {
            $model->whereNotIn('id', db_connect()->table('portal_wp_archive')->select('content_id'));
        }
        return $model;
    }

    private function archiveList(string $page): ?array
    {
        $groups = match ($page) {
            'budget', 'reglementation', 'actualites' => [$page],
            'publications' => ['publications', 'pages'],
            default => [],
        };
        if ($groups === [] || ! $this->archiveEnabled()) {
            return null;
        }

        $db = db_connect();
        $query = $db->table('portal_contents c')->select('c.*')
            ->join('portal_wp_archive w', 'w.content_id = c.id')
            ->whereIn('w.rubric', $groups)->where('c.published_at IS NOT NULL', null, false);
        $search = $this->request->getGet('archive_q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 150) : '';
        if ($search !== '') {
            $related = $db->table('portal_wp_content_categories x')->select('x.content_id')
                ->join('portal_wp_categories t', 't.wp_term_id = x.wp_term_id')->like('t.label', $search);
            $query->groupStart()->like('c.title', $search)->orLike('c.summary', $search)
                ->orWhereIn('c.id', $related)->groupEnd();
        }
        $total = (clone $query)->countAllResults();
        $last = max(1, (int) ceil($total / 20));
        $requestedPage = $this->request->getGet('archive_page');
        $number = min($last, max(1, is_string($requestedPage) ? (int) $requestedPage : 1));
        $rows = $query->orderBy('c.published_at', 'DESC')->orderBy('c.id', 'DESC')
            ->limit(20, ($number - 1) * 20)->get()->getResultArray();

        return compact('page', 'rows', 'number', 'last', 'search', 'total');
    }
}
