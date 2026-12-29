<?php

namespace App\Controllers;

use App\Models\ServisnyZaznam;
use App\Models\Tankovanie;
use App\Models\Vozidlo;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;


class HomeController extends AuthenticatedController
{
    public function index(Request $request): Response
    {
        $vozidla = $this->vehicles('id DESC');
        $servisneZaznamy = ServisnyZaznam::getAll('vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)', [$this->accountId()], 'datum_servisu DESC, id DESC');
        $tankovania = Tankovanie::getAll('vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)', [$this->accountId()], 'datum_tankovania DESC, id DESC');
        $soon = 0;
        foreach ($vozidla as $vehicle) {
            if ($vehicle->stk_do && $vehicle->stk_do >= date('Y-m-d')
                && $vehicle->stk_do <= date('Y-m-d', strtotime('+30 days'))) {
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
        $id = filter_var($request->get('id'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
        if ($id === false) {
            return $this->redirect($this->url('vozidlo.index'));
        }

        $vozidlo = $this->requireVehicle($id);

        $servisneZaznamy = ServisnyZaznam::getAll(
            'vozidlo_id = ?', [$vozidlo->id], 'datum_servisu DESC, id DESC'
        );
        $tankovania = Tankovanie::getAll(
            'vozidlo_id = ?', [$vozidlo->id], 'datum_tankovania DESC, id DESC'
        );
        return $this->html([
            'vozidlo' => $vozidlo,
            'servisneZaznamy' => $servisneZaznamy,
            'tankovania' => $tankovania
        ] + $this->costTotals($servisneZaznamy, $tankovania));
    }

    private function costTotals(array $servisneZaznamy, array $tankovania): array
    {
        return [
            'servisneNaklady' => array_reduce($servisneZaznamy, static fn (float $sum, $item): float => $sum + (float) $item->cena, 0.0),
            'palivoveNaklady' => array_reduce($tankovania, static fn (float $sum, $item): float => $sum + (float) $item->mnozstvo_l * (float) $item->cena_za_liter, 0.0)
        ];
    }
}
