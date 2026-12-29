<?php

namespace App\Controllers;

use App\Models\Pouzivatel;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class UzivatelController extends AuthenticatedController
{
    public function authorize(Request $request, string $action): bool
    {
        return parent::authorize($request, $action) && $this->currentAccount->rola === 'ADMIN';
    }

    public function index(Request $request): Response
    {
        return $this->html(['pouzivatelia' => Pouzivatel::getAll(orderBy: 'login')]);
    }

    public function edit(Request $request): Response
    {
        $account = $this->findAccount($request->get('id'));
        return $this->html([
            'id' => $account->id,
            'formValues' => ['login' => $account->login, 'meno' => $account->meno],
            'error' => null
        ], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $account = $this->findAccount($request->post('id'));
        $values = [];
        foreach (['login', 'meno'] as $field) {
            $value = $request->post($field);
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        $error = null;
        if (!preg_match('/^[a-zA-Z0-9._-]{3,30}$/', $values['login'])) {
            $error = 'Prihlasovacie meno musí mať 3 až 30 povolených znakov.';
        } elseif (preg_match('/^[^\x00-\x1F\x7F]{1,120}$/u', $values['meno']) !== 1) {
            $error = 'Vyplň meno (najviac 120 znakov).';
        } elseif (Pouzivatel::getAll('login = ? AND id <> ?', [$values['login'], $account->id])) {
            $error = 'Prihlasovacie meno je už obsadené.';
        }

        if ($error !== null) {
            return $this->html(['id' => $account->id, 'formValues' => $values, 'error' => $error], 'form');
        }

        $account->login = $values['login'];
        $account->meno = $values['meno'];
        $account->save();
        if ($account->id === $this->accountId()) {
            $identity = $this->user->getIdentity();
            $identity->name = $account->meno;
        }
        return $this->redirect($this->url('uzivatel.index'));
    }

    private function findAccount(mixed $id): Pouzivatel
    {
        $identifier = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $account = $identifier === false ? null : Pouzivatel::getOne($identifier);
        if ($account === null) {
            throw new HttpException(404);
        }
        return $account;
    }

    public function toggle(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = filter_var($request->post('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $account = $id === false ? null : Pouzivatel::getOne($id);
        if ($account === null) {
            throw new HttpException(404);
        }
        if ($account->id === $this->accountId()) {
            throw new HttpException(403);
        }

        $account->aktivny = $account->aktivny ? 0 : 1;
        $account->save();
        return $this->redirect($this->url('uzivatel.index'));
    }
}
