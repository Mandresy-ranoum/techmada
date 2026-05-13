<?php

namespace App\Controllers;

use App\Models\EmployeModel;

class Auth extends BaseController
{
    protected EmployeModel $employeModel;

    public function __construct()
    {
        $this->employeModel = new EmployeModel();
    }

    public function index()
    {
        // Redirect if already logged in
        if (session()->has('employe_id')) {
            return redirect()->to($this->getRedirectPath());
        }

        return view('auth/login');
    }

    public function login()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Validation
        if (empty($email) || empty($password)) {
            return redirect()->back()
                ->with('error', 'Email et mot de passe requis');
        }

        $employe = $this->employeModel->getByEmail($email);

        if (!$employe) {
            return redirect()->back()
                ->with('error', 'Identifiants invalides');
        }

        if (!$employe['actif']) {
            return redirect()->back()
                ->with('error', 'Compte désactivé');
        }

        if (!password_verify($password, $employe['password'])) {
            return redirect()->back()
                ->with('error', 'Identifiants invalides');
        }

        // Set session
        session()->set([
            'employe_id' => $employe['id'],
            'nom' => $employe['nom'],
            'prenom' => $employe['prenom'],
            'email' => $employe['email'],
            'role' => $employe['role'],
            'departement_id' => $employe['departement_id'],
        ]);

        return redirect()->to($this->getRedirectPath());
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    private function getRedirectPath()
    {
        $role = session()->get('role');
        return match ($role) {
            'admin' => 'admin/dashboard',
            'rh' => 'rh/dashboard',
            'employe' => 'employe/dashboard',
            default => '/',
        };
    }
}
