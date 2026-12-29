<?php

namespace App\Controllers;

use App\Models\Pouzivatel;
use App\Security\Validation;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('auth.login'));
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $error = null;
        $login = '';

        if ($request->isPost()) {
            $value = $request->post('login');
            $login = is_string($value) ? trim($value) : '';
            $password = $request->post('heslo');

            if (preg_match('/^[a-zA-Z0-9._-]{3,30}$/D', $login) === 1 && is_string($password) && strlen($password) <= 72 && !str_contains($password, "\0") && $this->app->getAuthenticator()->login($login, $password)) {
                session_regenerate_id(true);
                return $this->redirect($this->url('home.index'));
            }

            $error = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(['error' => $error, 'login' => $login]);
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $values = ['login' => '', 'meno' => ''];
        $error = null;

        if ($request->isPost()) {
            foreach (array_keys($values) as $field) {
                $value = $request->post($field);
                $values[$field] = is_string($value) ? trim($value) : '';
            }

            $password = $request->post('heslo');
            $passwordConfirm = $request->post('heslo_potvrdenie');

            if (!preg_match('/^[a-zA-Z0-9._-]{3,30}$/', $values['login'])) {
                $error = 'Prihlasovacie meno musí mať 3 až 30 znakov.';
            } elseif (!Validation::text($values['meno'], 120, true)) {
                $error = 'Vyplň meno (najviac 120 znakov).';
            } elseif (!is_string($password) || !Validation::text($password, 72, true)
                || preg_match('/^.{8,}$/us', $password) !== 1 || strlen($password) > 72) {
                $error = 'Heslo musí mať aspoň 8 znakov a najviac 72 bajtov.';
            } elseif ($password !== $passwordConfirm) {
                $error = 'Heslá sa nezhodujú.';
            } elseif (Pouzivatel::getAll('login = ?', [$values['login']])) {
                $error = 'Prihlasovacie meno je už obsadené.';
            } else {
                $account = new Pouzivatel();
                $account->login = $values['login'];
                $account->meno = $values['meno'];
                $account->heslo_hash = password_hash($password, PASSWORD_DEFAULT);
                $account->rola = 'USER';
                $account->aktivny = 1;
                $account->save();

                $this->app->getAuthenticator()->login($values['login'], $password);
                session_regenerate_id(true);
                return $this->redirect($this->url('home.index'));
            }
        }

        return $this->html(['error' => $error, 'formValues' => $values]);
    }

    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('auth.login'));
    }
}
