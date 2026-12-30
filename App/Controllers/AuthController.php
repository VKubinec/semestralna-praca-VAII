<?php

namespace App\Controllers;

use App\Auth\UserIdentity;
use App\Models\Pouzivatel;
use App\Models\Vozidlo;
use App\Security\Csrf;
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

        if ($request->isPost() && !Csrf::valid($request->post('csrf_token'))) {
            throw new HttpException(403);
        }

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
        return $this->findOwnVehicle($id) !== null;
    }

    protected function requireVehicle(mixed $id): Vozidlo
    {
        return $this->findOwnVehicle($id) ?? throw new HttpException(404);
    }

    private function findOwnVehicle(mixed $id): ?Vozidlo
    {
        $vehicleId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($vehicleId === false) {
            return null;
        }

        $vehicle = Vozidlo::getOne($vehicleId);

        if ($vehicle === null || $vehicle->pouzivatel_id !== $this->accountId()) {
            return null;
        }

        return $vehicle;
    }
}
