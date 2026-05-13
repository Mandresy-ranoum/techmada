<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Check if user is logged in
        if (!session()->has('employe_id')) {
            return redirect()->to('/')->with('error', 'Veuillez vous connecter');
        }

        // Check role
        if ($arguments && isset($arguments[0])) {
            $roles = explode(',', $arguments[0]);
            $userRole = session()->get('role');

            if (!in_array($userRole, $roles)) {
                return redirect()->to('/')
                    ->with('error', 'Accès non autorisé');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
