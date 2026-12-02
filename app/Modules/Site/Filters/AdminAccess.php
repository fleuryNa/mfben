<?php

namespace App\Modules\Site\Filters;

use App\Modules\Site\Services\BackOfficeAccess;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAccess implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $account = BackOfficeAccess::current();
        if ($account === null) {
            return redirect()->to(site_url('admin/login'));
        }
        if ($arguments && ! BackOfficeAccess::allows($account, $arguments[0])) {
            BackOfficeAccess::log($account['username'], 'access_denied');

            return service('response')->setStatusCode(403)->setHeader('Cache-Control', 'no-store')
                ->setBody('Vous ne disposez pas du droit d’accès à cette rubrique.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store');
    }
}
