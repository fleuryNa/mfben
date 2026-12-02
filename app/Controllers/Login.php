<?php

namespace App\Controllers;

use App\Modules\Site\Services\BackOfficeAccess;

class Login extends BaseController
{
    public function index()
    {
        $account = BackOfficeAccess::current();
        if ($account !== null) {
            return redirect()->to(site_url(BackOfficeAccess::destination($account)));
        }

        return $this->response->setHeader('Cache-Control', 'no-store')->setBody(view('admin/site/login'));
    }

    public function authenticate()
    {
        $user = $this->request->getPost('username');
        $username = is_string($user) ? strtolower(trim($user)) : '';
        $password = $this->request->getPost('password');

        $throttler = service('throttler');
        if (! $throttler->check('portal-login-' . hash('sha256', $this->request->getIPAddress()), 8, 300)) {
            return $this->response->setStatusCode(429)->setBody('Trop de tentatives. Réessayez dans quelques minutes.');
        }

        $validUsername = strlen($username) <= 64 && $username !== '';
        $account = $validUsername && is_string($password) && strlen($password) <= 1024
            ? BackOfficeAccess::authenticate($username, $password) : null;
        if ($account === null) {
            $actor = $validUsername && preg_match('/^[a-z0-9_.@-]+$/D', $username) ? $username : '(invalide)';
            BackOfficeAccess::log($actor, 'login_failed');

            return redirect()->to(site_url('admin/login'))->with('error', 'Identifiants invalides ou compte désactivé.');
        }

        BackOfficeAccess::start($account);
        BackOfficeAccess::log($account['username'], 'login');

        return redirect()->to(site_url(BackOfficeAccess::destination($account)));
    }

    public function logout()
    {
        $account = BackOfficeAccess::current();
        if ($account !== null) {
            BackOfficeAccess::log($account['username'], 'logout');
        }
        session()->destroy();

        return redirect()->to(site_url('admin/login'));
    }
}
