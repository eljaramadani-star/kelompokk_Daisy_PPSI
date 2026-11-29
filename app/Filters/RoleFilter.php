<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session  = session();
        $userRole = (string) $session->get('user_role');

        if ($userRole === '') {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $allowedRoles = is_array($arguments) ? $arguments : [];
        if ($allowedRoles !== [] && ! in_array($userRole, $allowedRoles, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403', [
                    'role' => $userRole,
                ]));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

