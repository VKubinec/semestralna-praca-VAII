<?php

namespace App\Auth;

use App\Models\Pouzivatel;
use Exception;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DatabaseAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        try {
            $accounts = Pouzivatel::getAll('login = ?', [$username]);
        } catch (Exception) {
            return null;
        }

        $account = $accounts[0] ?? null;

        if ($account === null || !$account->aktivny) {
            return null;
        }

        if (!password_verify($password, $account->heslo_hash)) {
            return null;
        }

        return new UserIdentity($account->id, $account->meno, $account->rola);
    }
}