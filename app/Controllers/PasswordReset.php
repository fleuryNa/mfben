<?php

namespace App\Controllers;

use App\Modules\Site\Models\BackOfficeUser;
use App\Modules\Site\Services\BackOfficeAccess;
use Throwable;

class PasswordReset extends BaseController
{
    private const REQUEST_ROUTE = 'admin/mot-de-passe-oublie';
    private const RESET_ROUTE = 'admin/reinitialiser/';

    public function requestForm()
    {
        return $this->renderForm();
    }

    public function sendLink()
    {
        $input = $this->request->getPost('username');
        $username = is_string($input) ? strtolower(trim($input)) : '';
        $throttler = service('throttler');
        $ipAllowed = $throttler->check('recovery-ip-' . hash('sha256', $this->request->getIPAddress()), 8, 900);
        if ($ipAllowed && preg_match('/^[a-z0-9_.@-]{3,64}$/D', $username)
            && $throttler->check('recovery-user-' . hash('sha256', $username), 3, 900)
            && BackOfficeAccess::storageEnabled() && $username !== BackOfficeAccess::owner()['username']) {
            try {
                $this->emailLink($username);
            } catch (Throwable) {
                log_message('error', 'Échec de la récupération de mot de passe MFBEN.');
            }
        }

        return redirect()->to(site_url(self::REQUEST_ROUTE))->with(
            'success',
            'Si votre compte est actif et dispose d’une adresse de récupération, un lien vous sera envoyé.'
        );
    }

    public function resetForm(string $token)
    {
        return $this->renderForm($token, $this->eligibleAccount($token) !== null);
    }

    public function reset(string $token)
    {
        if (! service('throttler')->check('reset-ip-' . hash('sha256', $this->request->getIPAddress()), 12, 900)) {
            return $this->response->setStatusCode(429)->setBody('Trop de tentatives. Réessayez dans quelques minutes.');
        }
        $account = $this->eligibleAccount($token);
        if ($account === null) {
            return $this->renderForm($token, false);
        }
        $password = $this->request->getPost('password');
        if (! is_string($password) || strlen($password) > 72 || mb_strlen($password) < 12
            || str_contains($password, "\0") || $password !== $this->request->getPost('confirmation')) {
            return redirect()->to(site_url(self::RESET_ROUTE . $token))->with(
                'error',
                'Saisissez au moins 12 caractères, avec un maximum de 72 octets, puis confirmez le mot de passe.'
            );
        }

        $db = db_connect();
        $saved = $db->table('backoffice_users')->where('id', $account['id'])
            ->where('active', 1)->where('reset_token_hash', hash('sha256', $token))
            ->where('reset_expires_at >', gmdate('Y-m-d H:i:s'))->update([
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'session_version' => bin2hex(random_bytes(16)),
                'reset_token_hash' => null,
                'reset_expires_at' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        if (! $saved || $db->affectedRows() !== 1) {
            return $this->renderForm($token, false);
        }

        BackOfficeAccess::log($account['username'], 'password_reset', $account['username']);
        return redirect()->to(site_url('admin/login'))->with('success', 'Mot de passe modifié. Vous pouvez vous connecter.');
    }

    private function eligibleAccount(string $token): ?array
    {
        if (! BackOfficeAccess::storageEnabled() || ! preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return null;
        }

        return (new BackOfficeUser())->select('id, username')->where('active', 1)
            ->where('reset_token_hash', hash('sha256', $token))
            ->where('reset_expires_at >', gmdate('Y-m-d H:i:s'))->first();
    }

    private function emailLink(string $username): void
    {
        $config = config('Email');
        if ($config->fromEmail === '' || ($config->protocol === 'smtp' && $config->SMTPHost === '')) {
            return;
        }
        $account = (new BackOfficeUser())->where('username', $username)->where('active', 1)->first();
        if ($account === null || ! filter_var($account['email'], FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $db = db_connect();
        $saved = $db->table('backoffice_users')->where('id', $account['id'])->where('active', 1)
            ->where('email', $account['email'])->where('session_version', $account['session_version'])
            ->where('password_hash', $account['password_hash'])->where('username', $account['username'])->update([
                'reset_token_hash' => $hash,
                'reset_expires_at' => gmdate('Y-m-d H:i:s', time() + 1800),
            ]);
        if (! $saved || $db->affectedRows() !== 1) {
            return;
        }

        $url = site_url(self::RESET_ROUTE . $token);
        $email = service('email');
        $sent = $email->setMailType('text')->setWordWrap(false)->setFrom($config->fromEmail, $config->fromName)
            ->setTo($account['email'])->setSubject('Réinitialisation du mot de passe MFBEN')
            ->setMessage("Ouvrez ce lien pour choisir un nouveau mot de passe. Il expire dans 30 minutes.\n\n{$url}\n\nSi vous n’êtes pas à l’origine de cette demande, ignorez ce message.")
            ->send();
        if (! $sent) {
            $db->table('backoffice_users')->where('id', $account['id'])->where('reset_token_hash', $hash)
                ->update(['reset_token_hash' => null, 'reset_expires_at' => null]);
            log_message('error', 'Envoi du lien de récupération MFBEN impossible.');
        }
    }

    private function renderForm(?string $token = null, bool $valid = false)
    {
        return $this->response->setHeader('Cache-Control', 'no-store')->setHeader('Referrer-Policy', 'no-referrer')
            ->setBody(view('admin/site/password_reset', compact('token', 'valid')));
    }
}
