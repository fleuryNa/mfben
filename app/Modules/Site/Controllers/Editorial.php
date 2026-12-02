<?php

namespace App\Modules\Site\Controllers;

use App\Controllers\BaseController;
use App\Modules\Site\Models\Content;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;
use App\Modules\Site\Services\BackOfficeAccess;
use App\Modules\Site\Services\AdminTable;

class Editorial extends BaseController
{
    public function index(string $kind = 'actualite')
    {
        $this->checkKind($kind);
        $scope = $this->pageScope($kind);
        $canPublish = BackOfficeAccess::allows(BackOfficeAccess::current(), 'portal.publish');
        $input = $this->request->getGet('q');
        $query = is_string($input) ? mb_substr(trim($input), 0, 200) : '';
        $rows = [];
        $pager = null;
        $enabled = $this->enabled();

        if ($enabled) {
            $model = new Content();
            $model->select('id, kind, title, published_at, position, legacy_slug, target')->where('kind', $kind);
            if ($scope !== '') {
                $model->where('legacy_slug', $scope === 'complementaires' ? null : $scope);
            }
            if ($this->request->getGet('draw') !== null) {
                return $this->response->setJSON(AdminTable::data($this->request, $model->builder(),
                    ['title', 'published_at', 'position'], ['title', 'summary'],
                    ['updated_at' => 'DESC', 'id' => 'DESC'], 'admin/site/rows', [
                        'canPublish' => $canPublish, 'scopeQuery' => $this->scopeQuery($scope),
                    ]));
            }
            if ($query !== '') {
                $model->groupStart()->like('title', $query)->orLike('summary', $query)->groupEnd();
            }
            $rows = $model->orderBy('updated_at', 'DESC')->orderBy('id', 'DESC')->paginate(20);
            $pager = $model->pager;
        }

        return view('admin/site/index', [
            'title' => $scope === '' ? Content::TYPES[$kind] : (Content::PAGES[$scope] ?? 'Pages complémentaires'),
            'scopeQuery' => $this->scopeQuery($scope),
            'scope' => $scope,
            'kind' => $kind,
            'query' => $query,
            'rows' => $rows,
            'pager' => $pager,
            'enabled' => $enabled,
            'canPublish' => $canPublish,
        ]);
    }

    public function create(string $kind): string
    {
        $this->checkKind($kind);
        $this->requireStorage();

        return $this->form($kind, [], $this->pageScope($kind));
    }

    public function edit(int $id): string
    {
        $this->requireStorage();
        $row = $this->find($id);

        $scope = $this->pageScope($row['kind']);
        $this->checkPageScope($scope, $row);

        return $this->form($row['kind'], $row, $scope);
    }

    public function save(string $kind, ?int $id = null)
    {
        $this->checkKind($kind);
        $this->requireStorage();
        $existing = $id === null ? [] : $this->find($id);
        if ($existing !== [] && $existing['kind'] !== $kind) {
            throw PageNotFoundException::forPageNotFound();
        }

        $scope = $this->pageScope($kind);
        $this->checkPageScope($scope, $existing);
        $scopeQuery = $this->scopeQuery($scope);
        $input = [];
        foreach (['title', 'summary', 'body', 'category', 'target', 'image', 'position', 'status', 'legacy_slug'] as $field) {
            $value = $this->request->getPost($field);
            $input[$field] = is_string($value) ? trim($value) : '';
        }

        $actor = BackOfficeAccess::current();
        $canPublish = BackOfficeAccess::allows($actor, 'portal.publish');
        if (! $canPublish && (! empty($existing['published_at']) || $input['status'] === 'published')) {
            return $this->response->setStatusCode(403)->setBody('Publication réservée à un responsable habilité.');
        }
        if ($scope !== '') {
            $input['legacy_slug'] = $scope === 'complementaires' ? '' : $scope;
        }
        $errors = $this->validateContent($kind, $input);
        $resources = [];
        if ($kind === 'page') {
            $selected = $this->request->getPost('resources') ?? [];
            if (! is_array($selected) || count($selected) > 30) {
                $errors[] = 'Sélectionnez au maximum 30 ressources.';
            } elseif ($selected !== []) {
                $resources = (new Content())->whereIn('kind', Content::RELATED_TYPES)
                    ->whereIn('id', array_unique(array_map(static fn ($value) => is_scalar($value) ? (int) $value : 0, $selected)))
                    ->findColumn('id') ?? [];
                if (count($resources) !== count($selected)) {
                    $errors[] = 'Une ou plusieurs ressources sélectionnées sont indisponibles.';
                }
            }
        }
        $input['resources'] = $resources;
        $formUrl = $id === null ? 'nouveau/' . $kind : 'modifier/' . $id;
        if ($errors !== []) {
            return redirect()->to(site_url('admin/site/' . $formUrl . $scopeQuery))
                ->with('errors', $errors)->with('portal_form', $input);
        }

        $db = db_connect();
        $db->transBegin();
        try {
            $model = new Content($db);
            $data = [
                'kind' => $kind,
                'title' => $input['title'],
                'summary' => $input['summary'],
                'body' => in_array($kind, ['actualite', 'page', 'portrait'], true) ? $input['body'] : '',
                'category' => $kind === 'actualite' ? $input['category'] : '',
                'target' => in_array($kind, ['video', 'document', 'lien'], true) ? $input['target'] : '',
                'image' => in_array($kind, ['actualite', 'video', 'slide', 'portrait'], true) ? $input['image'] : '',
                'position' => (int) $input['position'],
                'published_at' => $input['status'] === 'published'
                    ? ($existing['published_at'] ?? date('Y-m-d H:i:s')) : null,
            ];
            if ($kind === 'page') {
                $data['legacy_slug'] = $input['legacy_slug'] === '' ? null : $input['legacy_slug'];
            }
            if ($id === null) {
                $result = $model->insert($data);
                $saved = $result !== false;
                $pageId = (int) $result;
            } else {
                $update = $db->table('portal_contents')->where('id', $id)->where('kind', $kind);
                if (! $canPublish) {
                    $update->where('published_at', null);
                }
                $data['updated_at'] = date('Y-m-d H:i:s');
                $saved = $update->update($data);
                $pageId = $id;
                if ($saved && ! $canPublish) {
                    $saved = $db->table('portal_contents')->where('id', $id)->where('published_at', null)->countAllResults() === 1;
                }
            }
            if ($saved && $kind === 'page') {
                $links = $db->table('portal_page_resources');
                $saved = $links->where('page_id', $pageId)->delete();
                if ($saved && $resources !== []) {
                    $saved = $links->insertBatch(array_map(static fn ($resource) => [
                        'page_id' => $pageId, 'resource_id' => $resource,
                    ], $resources)) !== false;
                }
            }
            if (! $saved || ! $db->transStatus() || ! $db->transCommit()) {
                throw new \RuntimeException('Transaction annulée.');
            }
        } catch (Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Enregistrement du portail : {error}', ['error' => $exception->getMessage()]);
            $saved = false;
        }

        if (! $saved) {
            return redirect()->to(site_url('admin/site/' . $formUrl . $scopeQuery))
                ->with('errors', ['Enregistrement impossible. Vérifiez notamment qu’aucune autre fiche n’occupe cette page.'])->with('portal_form', $input);
        }

        BackOfficeAccess::log($actor['username'], 'content_saved', $kind . ':' . $pageId);
        if (empty($existing['published_at']) !== empty($data['published_at'])) {
            BackOfficeAccess::log($actor['username'], 'publication_changed', $kind . ':' . $pageId);
        }

        return redirect()->to(site_url('admin/site/liste/' . $kind . $scopeQuery))->with('success', 'Contenu enregistré.');
    }

    public function delete(int $id)
    {
        $this->requireStorage();
        $row = $this->find($id);
        $scope = $this->pageScope($row['kind']);
        $this->checkPageScope($scope, $row);
        $deleted = false;
        try {
            $deleted = (new Content())->delete($id);
        } catch (Throwable $exception) {
            log_message('error', 'Suppression du portail : {error}', ['error' => $exception->getMessage()]);
        }

        if ($deleted) {
            BackOfficeAccess::log(BackOfficeAccess::current()['username'], 'content_deleted', $row['kind'] . ':' . $id);
        }
        return redirect()->to(site_url('admin/site/liste/' . $row['kind'] . $this->scopeQuery($scope)))
            ->with($deleted ? 'success' : 'error', $deleted ? 'Contenu supprimé.' : 'La suppression a échoué.');
    }

    private function form(string $kind, array $row, string $scope): string
    {
        $values = session()->getFlashdata('portal_form') ?? $row;
        $related = [];
        if ($kind === 'page') {
            $related = (new Content())->select('id, title, kind')->whereIn('kind', Content::RELATED_TYPES)
                ->orderBy('title')->findAll();
            if (isset($row['id']) && ! isset($values['resources'])) {
                $records = db_connect()->table('portal_page_resources')->select('resource_id')
                    ->where('page_id', $row['id'])->get()->getResultArray();
                $values['resources'] = array_column($records, 'resource_id');
            }
        }
        return view('admin/site/form', [
            'title' => 'Édition du portail',
            'kind' => $kind,
            'row' => $row,
            'scope' => $scope,
            'scopeQuery' => $this->scopeQuery($scope),
            'values' => $values,
            'related' => $related,
            'canPublish' => BackOfficeAccess::allows(BackOfficeAccess::current(), 'portal.publish'),
        ]);
    }

    private function pageScope(string $kind): string
    {
        $scope = $this->request->getGet('rubrique') ?? '';
        if ($scope === '') {
            return '';
        }
        if ($kind !== 'page' || ! is_string($scope) || ($scope !== 'complementaires' && ! isset(Content::PAGES[$scope]))) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $scope;
    }

    private function checkPageScope(string $scope, array $row): void
    {
        if ($scope !== '' && $row !== [] && ($row['legacy_slug'] ?? '') !== ($scope === 'complementaires' ? '' : $scope)) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function scopeQuery(string $scope): string
    {
        return $scope === '' ? '' : '?rubrique=' . rawurlencode($scope);
    }

    private function find(int $id): array
    {
        $row = (new Content())->find($id);
        if ($row === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $row;
    }

    private function checkKind(string $kind): void
    {
        if (! isset(Content::TYPES[$kind])) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function enabled(): bool
    {
        return filter_var(env('portal.databaseEnabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    private function requireStorage(): void
    {
        if (! $this->enabled()) {
            throw PageNotFoundException::forPageNotFound();
        }
    }

    private function validateContent(string $kind, array $input): array
    {
        $errors = [];
        if ($input['title'] === '' || mb_strlen($input['title']) > 200) {
            $errors[] = 'Saisissez un titre de 1 à 200 caractères.';
        }
        if (strlen($input['summary']) > 4000 || strlen($input['body']) > 60000) {
            $errors[] = 'Le résumé ou le texte dépasse la longueur autorisée.';
        }
        if (in_array($kind, ['actualite', 'page', 'portrait'], true) && $input['body'] === '') {
            $errors[] = 'Saisissez le texte du contenu.';
        }
        if ($kind === 'page' && $input['legacy_slug'] !== '' && ! isset(Content::PAGES[$input['legacy_slug']])) {
            $errors[] = 'Sélectionnez une page valide.';
        }
        if ($kind === 'actualite' && ! in_array($input['category'], Content::CATEGORIES, true)) {
            $errors[] = 'Sélectionnez une catégorie.';
        }
        if (in_array($kind, ['document', 'lien'], true) && ! $this->isWebUrl($input['target'])) {
            $errors[] = 'Saisissez une URL HTTP ou HTTPS valide.';
        }
        if ($kind === 'video' && preg_match('/^[A-Za-z0-9_-]{11}$/D', $input['target']) !== 1) {
            $errors[] = 'Saisissez l’identifiant YouTube de 11 caractères.';
        }
        if (in_array($kind, ['slide', 'portrait'], true) && $input['image'] === '') {
            $errors[] = 'Renseignez l’adresse de l’image.';
        }
        if ($input['image'] !== '' && ! $this->isWebUrl($input['image'])
            && preg_match('~^assets/portail/images/[a-z0-9_-]+\.(?:jpg|webp|png)$~Di', $input['image']) !== 1) {
            $errors[] = 'Renseignez une URL HTTP ou HTTPS valide pour l’image.';
        }
        if (filter_var($input['position'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99999]]) === false) {
            $errors[] = 'Le rang doit être compris entre 0 et 99 999.';
        }
        if (! in_array($input['status'], ['draft', 'published'], true)) {
            $errors[] = 'Sélectionnez un statut.';
        }

        return $errors;
    }

    private function isWebUrl(string $value): bool
    {
        return strlen($value) <= 2048 && filter_var($value, FILTER_VALIDATE_URL) !== false
            && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['https', 'http'], true)
            && parse_url($value, PHP_URL_USER) === null;
    }
}
