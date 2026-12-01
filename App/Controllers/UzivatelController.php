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
