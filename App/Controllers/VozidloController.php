<?php

namespace App\Controllers;

use App\Models\Vozidlo;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use App\Security\Validation;
use Framework\Http\Request;
use Framework\Http\Responses\Response;


class VozidloController extends AuthenticatedController
{
    public function index(Request $request): Response
    {
        $query = $request->get('q') ?? '';
        $fuel = $request->get('fuel') ?? '';
        $sort = $request->get('sort') ?? 'name';
        $fuels = ['Benzin', 'Diesel', 'Hybrid', 'Elektrina', 'LPG'];
        $orders = [
            'name' => 'znacka ASC, model ASC, id ASC',
            'year-desc' => 'rok_vyroby DESC, id ASC',
            'year-asc' => 'rok_vyroby ASC, id ASC',
            'km-asc' => 'stav_km ASC, id ASC',
            'km-desc' => 'stav_km DESC, id ASC'
        ];

        if (!is_string($query) || preg_match('/\A.{0,160}\z/us', $query) !== 1
            || !is_string($fuel) || ($fuel !== '' && !in_array($fuel, $fuels, true))
            || !is_string($sort) || !isset($orders[$sort])) {
            throw new HttpException(400);
        }

        $where = 'pouzivatel_id = ?';
        $parameters = [$this->accountId()];
        if ($fuel !== '') {
            $where .= ' AND palivo = ?';
            $parameters[] = $fuel;
        }
        foreach (preg_split('/\s+/u', trim($query), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $where .= " AND CONCAT(znacka, ' ', model, ' ', ecv) LIKE ? ESCAPE '!'";
            $parameters[] = '%' . strtr($word, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }

        $data = [
            'vozidla' => Vozidlo::getAll($where, $parameters, $orders[$sort]),
            'total' => Vozidlo::getCount('pouzivatel_id = ?', [$this->accountId()]),
            'query' => $query,
            'fuel' => $fuel,
            'sort' => $sort,
            'fuels' => $fuels,
            'partial' => $request->isAjax()
        ];
        return $request->isAjax() ? $this->html($data, 'results') : $this->html($data);
    }

    public function create(Request $request): Response
    {
        return $this->html([
            'formValues' => $this->values(new Vozidlo()),
            'error' => null,
            'editing' => false
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        $vozidlo = $this->find($request->get('id'));

        return $this->html([
            'formValues' => $this->values($vozidlo),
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
        $vozidlo = $editing ? $this->find($postedId) : new Vozidlo();

        $fields = [
            'znacka', 'model', 'rok_vyroby', 'ecv', 'vin',
            'palivo', 'stav_km', 'stk_do', 'ek_do', 'servis_do'
        ];
        $values = ['id' => $vozidlo->id];
        foreach ($fields as $field) {
            $value = $request->post($field);
            if ($value !== null && !is_string($value)) {
                throw new HttpException(400);
            }
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        $year = filter_var($values['rok_vyroby'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1900, 'max_range' => (int) date('Y') + 1]
        ]);
        $km = filter_var($values['stav_km'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 9999999]
        ]);

        $error = null;
        if ($values['znacka'] === '' || $values['model'] === '' || $values['ecv'] === '') {
            $error = 'Vyplnte znacku, model a evidencne cislo vozidla.';
        } elseif (!Validation::text($values['znacka'], 80, true) || !Validation::text($values['model'], 80, true)
            || !Validation::text($values['ecv'], 16, true) || !Validation::text($values['vin'], 17)) {
            $error = 'Niektore textove pole je prilis dlhe.';
        } elseif ($values['vin'] !== '' && preg_match('/^[A-HJ-NPR-Z0-9]{17}$/iD', $values['vin']) !== 1) {
            $error = 'VIN musí obsahovať 17 povolených znakov.';
        } elseif ($year === false || $km === false) {
            $error = 'Skontrolujte rok vyroby a stav kilometrov.';
        } elseif (!in_array($values['palivo'], ['Benzin', 'Diesel', 'Hybrid', 'Elektrina', 'LPG'], true)) {
            $error = 'Vyberte platny druh paliva.';
        }

        foreach (['stk_do', 'ek_do', 'servis_do'] as $field) {
            $value = $values[$field];
            if ($value === '') {
                continue;
            }
            if (!Validation::date($value)) {
                $error = 'Datum musi mat platny format.';
                break;
            }
        }

        if ($error !== null) {
            return $this->html(['formValues' => $values, 'error' => $error, 'editing' => $editing], 'form');
        }

        $vozidlo->pouzivatel_id = $this->accountId();
        $vozidlo->znacka = $values['znacka'];
        $vozidlo->model = $values['model'];
        $vozidlo->rok_vyroby = $year;
        $vozidlo->ecv = $values['ecv'];
        $vozidlo->vin = $values['vin'] !== '' ? $values['vin'] : null;
        $vozidlo->palivo = $values['palivo'];
        $vozidlo->stav_km = $km;
        $vozidlo->stk_do = $values['stk_do'] !== '' ? $values['stk_do'] : null;
        $vozidlo->ek_do = $values['ek_do'] !== '' ? $values['ek_do'] : null;
        $vozidlo->servis_do = $values['servis_do'] !== '' ? $values['servis_do'] : null;
        $vozidlo->save();

        return $this->redirect($this->url('vozidlo.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->find($request->post('id'))->delete();
        return $this->redirect($this->url('vozidlo.index'));
    }

    private function find(mixed $id): Vozidlo
    {
        return $this->requireVehicle($id);
    }

    private function values(Vozidlo $vozidlo): array
    {
        return [
            'id' => $vozidlo->id,
            'znacka' => $vozidlo->znacka,
            'model' => $vozidlo->model,
            'rok_vyroby' => $vozidlo->rok_vyroby,
            'ecv' => $vozidlo->ecv,
            'vin' => $vozidlo->vin ?? '',
            'palivo' => $vozidlo->palivo,
            'stav_km' => $vozidlo->stav_km,
            'stk_do' => $vozidlo->stk_do ?? '',
            'ek_do' => $vozidlo->ek_do ?? '',
            'servis_do' => $vozidlo->servis_do ?? ''
        ];
    }
}
