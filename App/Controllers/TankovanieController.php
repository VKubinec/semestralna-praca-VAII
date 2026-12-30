<?php

namespace App\Controllers;

use App\Models\Tankovanie;
use App\Security\Validation;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class TankovanieController extends AuthenticatedController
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

        $tankovania = Tankovanie::getAll($where, $params, 'datum_tankovania DESC, id DESC');

        $celkoveNaklady = 0.0;
        $celkoveLitre = 0.0;

        foreach ($tankovania as $tankovanie) {
            $celkoveNaklady += (float) $tankovanie->mnozstvo_l * (float) $tankovanie->cena_za_liter;
            $celkoveLitre += (float) $tankovanie->mnozstvo_l;
        }

        return $this->html([
            'tankovania' => $tankovania,
            'vozidla' => $this->vehicles(),
            'vybraneVozidloId' => $vozidloId,
            'celkoveNaklady' => $celkoveNaklady,
            'celkoveLitre' => $celkoveLitre
        ]);
    }

    public function create(Request $request): Response
    {
        $vozidla = $this->vehicles();
        $tankovanie = new Tankovanie();

        if ($request->get('vozidlo_id') !== null) {
            $tankovanie->vozidlo_id = $this->requireVehicle($request->get('vozidlo_id'))->id;
        } elseif ($vozidla) {
            $tankovanie->vozidlo_id = $vozidla[0]->id;
        }

        $tankovanie->datum_tankovania = date('Y-m-d');

        return $this->form(get_object_vars($tankovanie), $vozidla, false);
    }

    public function edit(Request $request): Response
    {
        $tankovanie = $this->findRecord($request->get('id'));

        return $this->form(get_object_vars($tankovanie), $this->vehicles(), true);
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
        $tankovanie = $editing ? $this->findRecord($postedId) : new Tankovanie();

        $values = ['id' => $tankovanie->id];
        $fields = ['vozidlo_id', 'datum_tankovania', 'mnozstvo_l', 'cena_za_liter', 'stav_km', 'cerpacia_stanica'];

        foreach ($fields as $field) {
            $value = $request->post($field);

            if ($value !== null && !is_string($value)) {
                throw new HttpException(400);
            }

            $values[$field] = trim($value ?? '');
        }

        $vozidloId = filter_var($values['vozidlo_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $km = filter_var($values['stav_km'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999999]]);

        $litre = str_replace(',', '.', $values['mnozstvo_l']);
        $cena = str_replace(',', '.', $values['cena_za_liter']);

        $validDate = Validation::date($values['datum_tankovania']);
        $validLitre = Validation::decimal($litre, 4, 2) && (float) $litre > 0;
        $validCena = Validation::decimal($cena, 2, 3) && (float) $cena > 0;

        $error = null;

        if ($vozidloId === false || !$this->ownsVehicleId($vozidloId)) {
            $error = 'Vyberte existujúce vozidlo.';
        } elseif (!$validDate || $km === false || !$validLitre || !$validCena) {
            $error = 'Skontrolujte dátum, litre, cenu za liter a stav kilometrov.';
        } elseif (!Validation::text($values['cerpacia_stanica'], 120)) {
            $error = 'Názov čerpacej stanice je príliš dlhý.';
        }

        if ($error !== null) {
            return $this->form($values, $this->vehicles(), $editing, $error);
        }

        $tankovanie->vozidlo_id = $vozidloId;
        $tankovanie->datum_tankovania = $values['datum_tankovania'];
        $tankovanie->mnozstvo_l = number_format((float) $litre, 2, '.', '');
        $tankovanie->cena_za_liter = number_format((float) $cena, 3, '.', '');
        $tankovanie->stav_km = $km;
        $tankovanie->cerpacia_stanica = $values['cerpacia_stanica'] !== '' ? $values['cerpacia_stanica'] : null;
        $tankovanie->save();

        return $this->redirect($this->url('tankovanie.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findRecord($request->post('id'))->delete();

        return $this->redirect($this->url('tankovanie.index'));
    }

    private function findRecord(mixed $id): Tankovanie
    {
        $recordId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $tankovanie = $recordId === false ? null : Tankovanie::getOne($recordId);

        if ($tankovanie === null) {
            throw new HttpException(404);
        }

        $this->requireVehicle($tankovanie->vozidlo_id);

        return $tankovanie;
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
