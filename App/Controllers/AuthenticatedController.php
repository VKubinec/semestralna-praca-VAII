<?php

namespace App\Controllers;

use App\Auth\UserIdentity;
use App\Models\Pouzivatel;
use App\Models\Vozidlo;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;

abstract class AuthenticatedController extends BaseController
{
    protected Pouzivatel $currentAccount;

    public function authorize(Request $request, string $action): bool
    {
        $identity = $this->user->getIdentity();
        if (!$identity instanceof UserIdentity) {
            return false;
        }

        $account = Pouzivatel::getOne($identity->id);
        if ($account === null || !$account->aktivny) {
            return false;
        }

        $this->currentAccount = $account;
        return true;
    }

    protected function accountId(): int
    {
        return $this->currentAccount->id;
    }

    protected function vehicles(string $orderBy = 'znacka, model'): array
    {
        return Vozidlo::getAll('pouzivatel_id = ?', [$this->accountId()], $orderBy);
    }

    protected function ownsVehicleId(mixed $id): bool
    {
        $identifier = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($identifier === false) {
            return false;
        }

        $vehicle = Vozidlo::getOne($identifier);
        return $vehicle !== null && $vehicle->pouzivatel_id === $this->accountId();
    }

    protected function requireVehicle(mixed $id): Vozidlo
    {
        $identifier = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($identifier === false) {
            throw new HttpException(404);
        }

        $vehicle = Vozidlo::getOne($identifier);
        if ($vehicle === null || $vehicle->pouzivatel_id !== $this->accountId()) {
            throw new HttpException(404);
        }

        return $vehicle;
    }
}
