<?php

namespace App\Controllers;

use App\Models\ServisnyZaznam;
use App\Models\Vozidlo;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use App\Security\Validation;
use Framework\Http\Request;
use Framework\Http\Responses\Response;


class ServisController extends AuthenticatedController
{
    public function index(Request $request): Response
    {
        $vozidloId = null;
        if ($request->get('vozidlo_id') !== null && $request->get('vozidlo_id') !== '') {
            $vozidloId = $this->findVehicle($request->get('vozidlo_id'))->id;
        }

        $ownerCondition = 'vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)';
        return $this->html([
            'zaznamy' => $vozidloId === null
                ? ServisnyZaznam::getAll($ownerCondition, [$this->accountId()], 'datum_servisu DESC, id DESC')
                : ServisnyZaznam::getAll($ownerCondition . ' AND vozidlo_id = ?', [$this->accountId(), $vozidloId], 'datum_servisu DESC, id DESC'),
            'vozidla' => $this->vehicles(),
            'vybraneVozidloId' => $vozidloId
        ]);
    }

    public function create(Request $request): Response
    {
        $vozidla = $this->vehicles();
        $zaznam = new ServisnyZaznam();
        if ($request->get('vozidlo_id') !== null) {
            $zaznam->vozidlo_id = $this->findVehicle($request->get('vozidlo_id'))->id;
        } elseif ($vozidla) {
            $zaznam->vozidlo_id = $vozidla[0]->id;
        }
        $zaznam->datum_servisu = date('Y-m-d');

        return $this->html([
            'formValues' => $this->values($zaznam),
            'vozidla' => $vozidla,
            'error' => null,
            'editing' => false
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        return $this->html([
            'formValues' => $this->values($this->findRecord($request->get('id'))),
            'vozidla' => $this->vehicles(),
            'error' => null,
            'editing' => true
        ], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $postedId = $request->post('id');
        if ($postedId !== null && !is_string($postedId)) {
            throw new HttpException(400);
        }
        $editing = is_scalar($postedId) && trim((string) $postedId) !== '';
        $zaznam = $editing ? $this->findRecord($postedId) : new ServisnyZaznam();

        $values = ['id' => $zaznam->id];
        foreach (['vozidlo_id', 'nazov_ukonu', 'datum_servisu', 'stav_km', 'cena', 'nazov_servisu', 'popis'] as $field) {
            $value = $request->post($field);
            if ($value !== null && !is_string($value)) {
                throw new HttpException(400);
            }
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        $vozidloId = filter_var($values['vozidlo_id'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
        $km = filter_var($values['stav_km'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 9999999]
        ]);
        $validDate = Validation::date($values['datum_servisu']);
        $validPrice = preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $values['cena']) === 1;

        $error = null;
        if ($vozidloId === false || !$this->ownsVehicleId($vozidloId)) {
            $error = 'Vyberte existujuce vozidlo.';
        } elseif (!Validation::text($values['nazov_ukonu'], 120, true)) {
            $error = 'Vyplnte nazov servisneho ukonu (max. 120 znakov).';
        } elseif (!$validDate || $km === false || !$validPrice) {
            $error = 'Skontrolujte datum, pocet kilometrov a cenu.';
        } elseif (!Validation::text($values['nazov_servisu'], 150) || !Validation::text($values['popis'], 500)) {
            $error = 'Nazov servisu alebo popis je prilis dlhy.';
        }

        if ($error !== null) {
            if ($request->isAjax()) {
                return $this->json(['error' => $error])->setStatusCode(422);
            }
            return $this->html([
                'formValues' => $values,
                'vozidla' => $this->vehicles(),
                'error' => $error,
                'editing' => $editing
            ], 'form');
        }

        $zaznam->vozidlo_id = $vozidloId;
        $zaznam->nazov_ukonu = $values['nazov_ukonu'];
        $zaznam->datum_servisu = $values['datum_servisu'];
        $zaznam->stav_km = $km;
        $zaznam->cena = number_format((float) $values['cena'], 2, '.', '');
        $zaznam->nazov_servisu = $values['nazov_servisu'] !== '' ? $values['nazov_servisu'] : null;
        $zaznam->popis = $values['popis'] !== '' ? $values['popis'] : null;
        $zaznam->save();

        if ($request->isAjax()) {
            return $this->json(['ok' => true, 'redirect' => $this->url('servis.index')]);
        }
        return $this->redirect($this->url('servis.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findRecord($request->post('id'))->delete();
        return $this->redirect($this->url('servis.index'));
    }

    private function findRecord(mixed $id): ServisnyZaznam
    {
        $identifier = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($identifier === false) {
            throw new HttpException(404);
        }
        $zaznam = ServisnyZaznam::getOne($identifier);
        if ($zaznam === null) {
            throw new HttpException(404);
        }
        $this->requireVehicle($zaznam->vozidlo_id);
        return $zaznam;
    }

    private function findVehicle(mixed $id): Vozidlo
    {
        return $this->requireVehicle($id);
    }

    private function values(ServisnyZaznam $zaznam): array
    {
        return [
            'id' => $zaznam->id,
            'vozidlo_id' => $zaznam->vozidlo_id,
            'nazov_ukonu' => $zaznam->nazov_ukonu,
            'datum_servisu' => $zaznam->datum_servisu,
            'stav_km' => $zaznam->stav_km,
            'cena' => $zaznam->cena,
            'nazov_servisu' => $zaznam->nazov_servisu ?? '',
            'popis' => $zaznam->popis ?? ''
        ];
    }
}
