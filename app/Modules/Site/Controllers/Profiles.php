<?php

namespace App\Modules\Site\Controllers;

use App\Controllers\BaseController;
use App\Modules\Site\Models\BackOfficeProfile;
use App\Modules\Site\Services\BackOfficeAccess;
use App\Modules\Site\Services\AdminTable;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use RuntimeException;
use Throwable;

class Profiles extends BaseController
{
    private const PATH = 'admin/profil';

    public function index()
    {
        $enabled = BackOfficeAccess::storageEnabled();
        $model = $enabled ? new BackOfficeProfile() : null;
        if ($enabled && $this->request->getGet('draw') !== null) {
            return $this->response->setJSON(AdminTable::data($this->request, $model->builder(),
                ['label', 'code'], ['label', 'code'], ['label' => 'ASC'], 'admin/access/profile_rows'));
        }
        $rows = $enabled ? $model->orderBy('label')->findAll() : [];

        return view('admin/access/profiles', [
            'title' => 'Profils | MFBEN',
            'enabled' => $enabled,
            'rows' => $rows,
        ]);
    }

    public function create(): string
    {
        $this->requireStorage();

        return $this->form(null, []);
    }

    public function edit(string $code): string
    {
        $this->requireStorage();
        $row = (new BackOfficeProfile())->find($code);
        if ($row === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $permissions = db_connect()->table('backoffice_profile_permissions')
            ->where('profile_code', $row['code'])->get()->getResultArray();
        $row['permissions'] = array_column($permissions, 'permission_code');

        return $this->form($row['code'], $row);
    }

    public function save(?string $code = null)
    {
        $this->requireStorage();
        $path = self::PATH . ($code === null ? '/nouveau' : '/modifier/' . rawurlencode($code));
        $input = $code ?? $this->request->getPost('code');
        $key = is_string($input) ? strtolower(trim($input)) : '';
        $input = $this->request->getPost('label');
        $label = is_string($input) ? trim($input) : '';
        $permissions = $this->request->getPost('permissions') ?? [];
        $permissions = is_array($permissions) ? array_values(array_unique(array_filter($permissions, 'is_string'))) : [];
        $values = ['code' => $key, 'label' => $label, 'permissions' => $permissions];

        if (! preg_match('/^[a-z][a-z0-9_-]{1,19}$/D', $key) || $label === '' || mb_strlen($label) > 100) {
            return redirect()->to(site_url($path))->with('profile_form', $values)
                ->with('errors', ['Saisissez un code valide de 2 à 20 caractères et un libellé de 1 à 100 caractères.']);
        }

        return $this->mutate($path, $values, function ($db, BackOfficeProfile $model) use ($code, $key, $label, $permissions) {
            $current = $model->find($key);
            if ($code === null && $current !== null) {
                throw new DomainException('Ce code de profil est déjà utilisé.');
            }
            if ($code !== null && $current === null) {
                throw new DomainException('Ce profil est introuvable.');
            }
            if ($key !== 'admin') {
                $allowed = array_column($this->permissions(), 'code');
                if (array_diff($permissions, $allowed) || in_array('accounts.manage', $permissions, true)) {
                    throw new DomainException('Sélectionnez des permissions autorisées pour ce profil.');
                }
                if (in_array('portal.publish', $permissions, true) && ! in_array('portal.edit', $permissions, true)) {
                    throw new DomainException('La publication requiert aussi le droit de préparer les contenus.');
                }
            }
            $saved = $code === null
                ? $model->insert(['code' => $key, 'label' => $label], false)
                : $model->update($key, ['label' => $label]);
            if (! $saved) {
                throw new RuntimeException('Enregistrement du profil impossible.');
            }
            if ($key !== 'admin') {
                $db->table('backoffice_profile_permissions')->where('profile_code', $key)->delete();
                foreach ($permissions as $permission) {
                    $db->table('backoffice_profile_permissions')->insert([
                        'profile_code' => $key,
                        'permission_code' => $permission,
                    ]);
                }
            }

            return [$code === null ? 'profile_created' : 'profile_updated', $key, 'Profil enregistré.'];
        });
    }

    public function delete(string $code)
    {
        $this->requireStorage();

        return $this->mutate(self::PATH, [], static function ($db, BackOfficeProfile $model) use ($code) {
            $row = $model->find($code);
            if ($row === null) {
                throw new DomainException('Ce profil est introuvable.');
            }
            $key = $row['code'];
            if (array_key_exists($key, \App\Modules\Site\Models\BackOfficeUser::ROLES)) {
                throw new DomainException('Les profils intégrés sont nécessaires au fonctionnement du back-office.');
            }
            if ($db->table('backoffice_users')->where('role', $key)->countAllResults() > 0) {
                throw new DomainException('Réaffectez les utilisateurs de ce profil avant de le supprimer.');
            }
            $db->table('backoffice_profile_permissions')->where('profile_code', $key)->delete();
            if (! $model->delete($key)) {
                throw new RuntimeException('Suppression du profil impossible.');
            }

            return ['profile_deleted', $key, 'Profil supprimé.'];
        });
    }

    private function mutate(string $path, array $values, callable $operation)
    {
        $db = db_connect();
        $model = new BackOfficeProfile($db);
        $db->transBegin();
        try {
            $model->lockAdministration();
            $actor = BackOfficeAccess::current();
            if (! BackOfficeAccess::allows($actor, 'accounts.manage')) {
                throw new DomainException('Votre accès à l’administration a changé.');
            }
            [$event, $target, $success] = $operation($db, $model);
            if (! $db->transStatus() || ! $db->transCommit()) {
                throw new RuntimeException('Transaction annulée.');
            }
        } catch (Throwable $error) {
            $db->transRollback();
            if (! $error instanceof DomainException) {
                log_message('error', 'Profil back-office : {error}', ['error' => $error->getMessage()]);
            }
            $message = $error instanceof DomainException ? $error->getMessage() : 'Impossible de modifier les profils.';
            return redirect()->to(site_url($path))->with('errors', [$message])->with('profile_form', $values);
        }

        BackOfficeAccess::log($actor['username'], $event, $target);
        return redirect()->to(site_url(self::PATH))->with('success', $success);
    }

    private function form(?string $code, array $row): string
    {
        return view('admin/access/profile_form', [
            'title' => 'Profil | MFBEN',
            'code' => $code,
            'values' => session()->getFlashdata('profile_form') ?? $row,
            'permissions' => $this->permissions(),
        ]);
    }

    private function permissions(): array
    {
        return db_connect()->table('backoffice_permissions')->orderBy('label')->get()->getResultArray();
    }

    private function requireStorage(): void
    {
        if (! BackOfficeAccess::storageEnabled()) {
            throw PageNotFoundException::forPageNotFound();
        }
    }
}
