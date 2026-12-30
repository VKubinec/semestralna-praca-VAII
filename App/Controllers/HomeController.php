<?php

namespace App\Controllers;

use App\Models\ServisnyZaznam;
use App\Models\Tankovanie;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class HomeController extends AuthenticatedController
{
    public function index(Request $request): Response
    {
        $vozidla = $this->vehicles('id DESC');

        $where = 'vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)';
        $params = [$this->accountId()];

        $servisneZaznamy = ServisnyZaznam::getAll($where, $params, 'datum_servisu DESC, id DESC');
        $tankovania = Tankovanie::getAll($where, $params, 'datum_tankovania DESC, id DESC');

        $today = date('Y-m-d');
        $limit = date('Y-m-d', strtotime('+30 days'));
        $soon = 0;

        foreach ($vozidla as $vozidlo) {
            if ($vozidlo->stk_do && $vozidlo->stk_do >= $today && $vozidlo->stk_do <= $limit) {
                $soon++;
            }
        }

        return $this->html([
                'vozidla' => $vozidla,
                'servisneZaznamy' => $servisneZaznamy,
                'tankovania' => $tankovania,
                'soon' => $soon
            ] + $this->costTotals($servisneZaznamy, $tankovania));
    }

    public function detail(Request $request): Response
    {
        $id = filter_var($request->get('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            return $this->redirect($this->url('vozidlo.index'));
        }

        $vozidlo = $this->requireVehicle($id);

        $servisneZaznamy = ServisnyZaznam::getAll('vozidlo_id = ?', [$vozidlo->id], 'datum_servisu DESC, id DESC');
        $tankovania = Tankovanie::getAll('vozidlo_id = ?', [$vozidlo->id], 'datum_tankovania DESC, id DESC');

        return $this->html([
                'vozidlo' => $vozidlo,
                'servisneZaznamy' => $servisneZaznamy,
                'tankovania' => $tankovania
            ] + $this->costTotals($servisneZaznamy, $tankovania));
    }

    private function costTotals(array $servisneZaznamy, array $tankovania): array
    {
        $servisneNaklady = 0.0;
        $palivoveNaklady = 0.0;

        foreach ($servisneZaznamy as $zaznam) {
            $servisneNaklady += (float) $zaznam->cena;
        }

        foreach ($tankovania as $tankovanie) {
            $palivoveNaklady += (float) $tankovanie->mnozstvo_l * (float) $tankovanie->cena_za_liter;
        }

        return [
            'servisneNaklady' => $servisneNaklady,
            'palivoveNaklady' => $palivoveNaklady
        ];
    }
}
