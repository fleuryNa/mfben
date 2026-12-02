<?php

namespace App\Modules\Site\Controllers;

use App\Controllers\BaseController;
use App\Modules\Site\Models\AccessLog;
use App\Modules\Site\Models\BackOfficeProfile;
use App\Modules\Site\Models\BackOfficeUser;
use App\Modules\Site\Services\BackOfficeAccess;
use App\Modules\Site\Services\AdminTable;
use CodeIgniter\Exceptions\PageNotFoundException;
use Throwable;

class Accounts extends BaseController
{
    public function index()
    {
        $enabled = BackOfficeAccess::storageEnabled();
        $input = $this->request->getGet('q');
        $query = is_string($input) ? mb_substr(trim($input), 0, 150) : '';
        $rows = [];
        $pager = null;
        $profiles = $enabled ? (new BackOfficeProfile())->labels() : [];
        $actorId = BackOfficeAccess::current()['id'];
        if ($enabled) {
            $model = new BackOfficeUser();
            $model->select('id, name, username, role, active');
            if ($this->request->getGet('draw') !== null) {
                return $this->response->setJSON(AdminTable::data($this->request, $model->builder(),
                    ['name', 'username', 'role', 'active'],
                    ['name', 'username', 'role'], ['username' => 'ASC'],
                    'admin/access/user_rows', compact('profiles', 'actorId')));
            }
            if ($query !== '') {
                $model->groupStart()->like('name', $query)->orLike('username', $query)->groupEnd();
            }
            $rows = $model->orderBy('username')->paginate(25);
            $pager = $model->pager;
        }

        return view('admin/access/users', [
            'title' => 'Utilisateurs | MFBEN', 'enabled' => $enabled, 'rows' => $rows,
            'pager' => $pager, 'query' => $query,
            'profiles' => $profiles,
            'actorId' => $actorId, 'owner' => BackOfficeAccess::owner()['username'],
        ]);
    }

    public function journal()
    {
        $enabled = BackOfficeAccess::storageEnabled();
        $selection = $this->request->getGet('event');
        $event = is_string($selection) && isset(AccessLog::EVENTS[$selection]) ? $selection : '';
        $rows = [];
        $pager = null;
        if ($enabled) {
            $model = new AccessLog();
            if ($event !== '') {
                $model->where('event', $event);
            }
            if ($this->request->getGet('draw') !== null) {
                return $this->response->setJSON(AdminTable::data($this->request, $model->builder(),
                    ['occurred_at', 'actor', 'event', 'target'], ['occurred_at', 'actor', 'event', 'target'],
                    ['id' => 'DESC'], 'admin/access/journal_rows'));
            }
            $rows = $model->orderBy('id', 'DESC')->paginate(30);
            $pager = $model->pager;
        }

        return view('admin/access/journal', [
            'title' => 'Journal des accès | MFBEN', 'enabled' => $enabled, 'rows' => $rows,
            'pager' => $pager, 'event' => $event,
        ]);
    }

    public function create(): string
    {
        $this->requireStorage();

        return $this->form([]);
    }

    public function edit(int $id): string
    {
        $this->requireStorage();

        return $this->form($this->find($id));
    }

    public function save(?int $id = null)
    {
        $this->requireStorage();
        $actor = BackOfficeAccess::current();
        $old = $id === null ? [] : $this->find($id);
        $form = 'admin/utilisateurs/' . ($id === null ? 'nouveau' : 'modifier/' . $id);
        $fields = [];
        foreach (['username', 'name', 'role', 'active', 'email'] as $field) {
            $value = $this->request->getPost($field);
            $fields[$field] = is_string($value) ? trim($value) : '';
        }
        $fields['username'] = strtolower($fields['username']);
        $fields['role'] = strtolower($fields['role']);
        $fields['email'] = $fields['email'] === '' ? null : $fields['email'];
        $password = $this->request->getPost('password');
        $errors = [];

        if (preg_match('/^[a-z0-9_.@-]{3,64}$/D', $fields['username']) !== 1) {
            $errors[] = 'Utilisez 3 à 64 caractères pour l’identifiant (lettres, chiffres, point, tiret, soulignement ou @).';
        }
        if ($fields['name'] === '' || mb_strlen($fields['name']) > 150) {
            $errors[] = 'Saisissez un nom de 1 à 150 caractères.';
        }
        if ($fields['email'] !== null && (strlen($fields['email']) > 254 || ! filter_var($fields['email'], FILTER_VALIDATE_EMAIL))) {
            $errors[] = 'Saisissez une adresse e-mail valide.';
        }
        if ((new BackOfficeProfile())->find($fields['role']) === null || ! in_array($fields['active'], ['0', '1'], true)) {
            $errors[] = 'Sélectionnez un profil et un état valides.';
        }
        if (! is_string($password) || (($id === null || $password !== '') &&
            (mb_strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")))) {
            $errors[] = 'Le mot de passe doit contenir au moins 12 caractères et au maximum 72 octets.';
        }
        if ($fields['username'] === BackOfficeAccess::owner()['username']) {
            $errors[] = 'Cet identifiant est réservé au compte de secours.';
        }
        if ($actor['id'] === $id && ($fields['active'] !== '1' || $fields['role'] !== $old['role'])) {
            $errors[] = 'Vous ne pouvez pas changer votre propre rôle ni désactiver votre compte.';
        }

        $model = new BackOfficeUser();
        if ($errors === []) {
            $model->where('username', $fields['username']);
            if ($id !== null) {
                $model->where('id !=', $id);
            }
            if ($model->first() !== null) {
                $errors[] = 'Cet identifiant est déjà utilisé.';
            }
        }
        if ($errors !== []) {
            return redirect()->to(site_url($form))->with('errors', $errors)->with('user_form', $fields);
        }

        $data = $fields;
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $db = db_connect();
        $db->transBegin();
        try {
            $profiles = new BackOfficeProfile($db);
            $profiles->lockAdministration();
            if ($profiles->find($fields['role']) === null) {
                throw new \DomainException('Le profil sélectionné a été supprimé.');
            }
            if (! BackOfficeAccess::allows(BackOfficeAccess::current(), 'accounts.manage')) {
                throw new \DomainException('Votre accès à la gestion des comptes a changé.');
            }
            $current = $id === null ? null : $model->find($id);
            if ($id !== null && $current === null) {
                throw new \DomainException('Ce compte a été supprimé.');
            }
            if ($actor['id'] === $id && ($fields['active'] !== '1' || $fields['role'] !== $current['role'])) {
                throw new \DomainException('Vous ne pouvez pas modifier votre propre profil ni désactiver votre compte.');
            }
            $accessChanged = $current === null || $current['role'] !== $fields['role']
                || (string) $current['active'] !== $fields['active'];
            if ($current !== null && ($password !== '' || $accessChanged || $fields['email'] !== $current['email']
                || $fields['username'] !== $current['username'])) {
                $data['reset_token_hash'] = null;
                $data['reset_expires_at'] = null;
            }
            if ($accessChanged) {
                $data['session_version'] = bin2hex(random_bytes(16));
            }
            if ($current && $current['role'] === 'admin' && (int) $current['active'] === 1
                && ($fields['role'] !== 'admin' || $fields['active'] !== '1')
                && $db->table('backoffice_users')->where('role', 'admin')->where('active', 1)->countAllResults() <= 1) {
                throw new \DomainException('Au moins un administrateur actif doit être conservé.');
            }
            $saved = $id === null ? $model->insert($data) !== false : $model->update($id, $data);
            if (! $saved || ! $db->transStatus() || ! $db->transCommit()) {
                throw new \RuntimeException('Transaction annulée.');
            }
        } catch (\DomainException $error) {
            $db->transRollback();
            return redirect()->to(site_url($form))->with('user_form', $fields)->with('errors', [$error->getMessage()]);
        } catch (Throwable $error) {
            $db->transRollback();
            log_message('error', 'Compte back-office : {error}', ['error' => $error->getMessage()]);
            $saved = false;
        }
        if (! $saved) {
            return redirect()->to(site_url($form))->with('user_form', $fields)
                ->with('errors', ['Impossible d’enregistrer le compte. Vérifiez notamment que l’identifiant est disponible.']);
        }

        $target = $fields['username'];
        if ($id === null) {
            BackOfficeAccess::log($actor['username'], 'user_created', $target);
        } else {
            BackOfficeAccess::log($actor['username'], 'user_updated', $target);
            if ($accessChanged) {
                BackOfficeAccess::log($actor['username'], 'access_updated', $target . ' (' . $fields['role'] . ', ' . ($fields['active'] === '1' ? 'actif' : 'inactif') . ')');
            }
            if ($password !== '') {
                BackOfficeAccess::log($actor['username'], 'password_reset', $target);
            }
        }

        return redirect()->to(site_url('admin/utilisateurs'))->with('success', 'Compte enregistré.');
    }

    public function delete(int $id)
    {
        $this->requireStorage();
        $path = site_url('admin/utilisateurs');
        $db = db_connect();
        $model = new BackOfficeUser($db);
        $db->transBegin();
        try {
            (new BackOfficeProfile($db))->lockAdministration();
            $actor = BackOfficeAccess::current();
            if (! BackOfficeAccess::allows($actor, 'accounts.manage')) {
                throw new \DomainException('Votre accès à la gestion des comptes a changé.');
            }
            $target = $model->find($id);
            if ($target === null || $id === $actor['id']) {
                throw new \DomainException('Le compte est introuvable ou correspond à votre compte.');
            }
            if ($target['role'] === 'admin' && (int) $target['active'] === 1
                && $model->where('role', 'admin')->where('active', 1)->countAllResults() <= 1) {
                throw new \DomainException('Au moins un administrateur actif doit être conservé.');
            }
            if (! $model->delete($id) || ! $db->transStatus() || ! $db->transCommit()) {
                throw new \RuntimeException('Suppression annulée.');
            }
        } catch (Throwable $error) {
            $db->transRollback();
            if (! $error instanceof \DomainException) {
                log_message('error', 'Compte back-office : {error}', ['error' => $error->getMessage()]);
            }
            $message = $error instanceof \DomainException ? $error->getMessage() : 'Impossible de supprimer le compte.';
            return redirect()->to($path)->with('errors', [$message]);
        }

        BackOfficeAccess::log($actor['username'], 'user_deleted', $target['username']);
        return redirect()->to($path)->with('success', 'Compte supprimé.');
    }

    private function form(array $row): string
    {
        return view('admin/access/form', [
            'title' => 'Compte utilisateur | MFBEN', 'id' => $row['id'] ?? null,
            'values' => session()->getFlashdata('user_form') ?? $row,
            'profiles' => (new BackOfficeProfile())->labels(),
        ]);
    }

    private function find(int $id): array
    {
        $row = (new BackOfficeUser())->find($id);
        if ($row === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $row;
    }

    private function requireStorage(): void
    {
        if (! BackOfficeAccess::storageEnabled()) {
            throw PageNotFoundException::forPageNotFound();
        }
    }
}
