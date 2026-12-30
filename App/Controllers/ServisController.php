<?php

namespace App\Controllers;

use App\Models\ServisnyZaznam;
use App\Security\Validation;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ServisController extends AuthenticatedController
{
    public function index(Request $request): Response
    {
        $vozidloId = null;

        if ($request->get('vozidlo_id') !== null && $request->get('vozidlo_id') !== '') {
            $vozidloId = $this->requireVehicle($request->get('vozidlo_id'))->id;
        }

        $where = 'vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)';
        $params = [$this->accountId()];

        if ($vozidloId !== null) {
            $where .= ' AND vozidlo_id = ?';
            $params[] = $vozidloId;
        }

        return $this->html([
            'zaznamy' => ServisnyZaznam::getAll($where, $params, 'datum_servisu DESC, id DESC'),
            'vozidla' => $this->vehicles(),
            'vybraneVozidloId' => $vozidloId
        ]);
    }

    public function create(Request $request): Response
    {
        $vozidla = $this->vehicles();
        $zaznam = new ServisnyZaznam();

        if ($request->get('vozidlo_id') !== null) {
            $zaznam->vozidlo_id = $this->requireVehicle($request->get('vozidlo_id'))->id;
        } elseif ($vozidla) {
            $zaznam->vozidlo_id = $vozidla[0]->id;
        }

        $zaznam->datum_servisu = date('Y-m-d');

        return $this->form(get_object_vars($zaznam), $vozidla, false);
    }

    public function edit(Request $request): Response
    {
        $zaznam = $this->findRecord($request->get('id'));

        return $this->form(get_object_vars($zaznam), $this->vehicles(), true);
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

        $editing = trim($postedId ?? '') !== '';
        $zaznam = $editing ? $this->findRecord($postedId) : new ServisnyZaznam();

        $values = ['id' => $zaznam->id];
        $fields = ['vozidlo_id', 'nazov_ukonu', 'datum_servisu', 'stav_km', 'cena', 'nazov_servisu', 'popis'];

        foreach ($fields as $field) {
            $value = $request->post($field);

            if ($value !== null && !is_string($value)) {
                throw new HttpException(400);
            }

            $values[$field] = trim($value ?? '');
        }

        $vozidloId = filter_var($values['vozidlo_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $km = filter_var($values['stav_km'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999999]]);

        $validDate = Validation::date($values['datum_servisu']);
        $validCena = Validation::decimal($values['cena'], 8, 2);

        $error = null;

        if ($vozidloId === false || !$this->ownsVehicleId($vozidloId)) {
            $error = 'Vyberte existujuce vozidlo.';
        } elseif (!Validation::text($values['nazov_ukonu'], 120, true)) {
            $error = 'Vyplnte nazov servisneho ukonu (max. 120 znakov).';
        } elseif (!$validDate || $km === false || !$validCena) {
            $error = 'Skontrolujte datum, pocet kilometrov a cenu.';
        } elseif (!Validation::text($values['nazov_servisu'], 150) || !Validation::text($values['popis'], 500)) {
            $error = 'Nazov servisu alebo popis je prilis dlhy.';
        }

        if ($error !== null) {
            if ($request->isAjax()) {
                return $this->json(['error' => $error])->setStatusCode(422);
            }

            return $this->form($values, $this->vehicles(), $editing, $error);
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
        $recordId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $zaznam = $recordId === false ? null : ServisnyZaznam::getOne($recordId);

        if ($zaznam === null) {
            throw new HttpException(404);
        }

        $this->requireVehicle($zaznam->vozidlo_id);

        return $zaznam;
    }

    private function form(array $values, array $vozidla, bool $editing, ?string $error = null): Response
    {
        return $this->html([
            'formValues' => $values,
            'vozidla' => $vozidla,
            'error' => $error,
            'editing' => $editing
        ], 'form');
    }
}
