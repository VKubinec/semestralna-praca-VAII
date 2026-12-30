<?php

namespace App\Controllers;

use App\Models\Dokument;
use App\Responses\DokumentResponse;
use App\Security\Validation;
use finfo;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\UploadedFile;
use TypeError;

class DokumentController extends AuthenticatedController
{
    private const MAX_SIZE = 2 * 1024 * 1024;

    private const ALLOWED_TYPES = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png'
    ];

    public function index(Request $request): Response
    {
        $vehicleId = null;

        if ($request->get('vozidlo_id') !== null && $request->get('vozidlo_id') !== '') {
            $vehicleId = $this->requireVehicle($request->get('vozidlo_id'))->id;
        }

        return $this->html([
            'dokumenty' => Dokument::listForAccount($this->accountId(), $vehicleId),
            'vozidla' => $this->vehicles(),
            'vybraneVozidloId' => $vehicleId
        ]);
    }

    public function create(Request $request): Response
    {
        $vozidla = $this->vehicles();
        $vehicleId = $vozidla[0]->id ?? '';

        if ($request->get('vozidlo_id') !== null) {
            $vehicleId = $this->requireVehicle($request->get('vozidlo_id'))->id;
        }

        return $this->form([
            'vozidlo_id' => $vehicleId,
            'nazov' => '',
            'typ' => Dokument::TYPY[0]
        ]);
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $values = [];

        foreach (['vozidlo_id', 'nazov', 'typ'] as $field) {
            $value = $request->post($field);
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        if (!$this->ownsVehicleId($values['vozidlo_id'])) {
            return $this->form($values, 'Vyberte existujúce vlastné vozidlo.');
        }

        if (!Validation::text($values['nazov'], 120, true)) {
            return $this->form($values, 'Vyplňte názov dokumentu (najviac 120 znakov).');
        }

        if (!in_array($values['typ'], Dokument::TYPY, true)) {
            return $this->form($values, 'Vyberte platný typ dokumentu.');
        }

        try {
            $file = $request->file('subor');

            if (!$file instanceof UploadedFile || !$file->isOk()) {
                return $this->form($values, 'Vyberte súbor do veľkosti 2 MB.');
            }

            $originalName = basename(str_replace('\\', '/', $file->getName()));
            $path = $file->getFileTempPath();
            $size = $file->getSize();
        } catch (TypeError) {
            return $this->form($values, 'Neplatný súbor.');
        }

        if (!is_uploaded_file($path) || $size < 1 || $size > self::MAX_SIZE) {
            return $this->form($values, 'Súbor musí mať veľkosť od 1 bajtu do 2 MB.');
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $allowedMime = self::ALLOWED_TYPES[$extension] ?? null;

        if (!Validation::text($originalName, 255, true) || $allowedMime === null || $allowedMime !== $mime) {
            return $this->form($values, 'Povolené sú len súbory PDF, JPG a PNG.');
        }

        $content = file_get_contents($path);

        if ($content === false || strlen($content) !== $size) {
            return $this->form($values, 'Súbor sa nepodarilo načítať.');
        }

        $document = new Dokument();
        $document->vozidlo_id = (int) $values['vozidlo_id'];
        $document->nazov = $values['nazov'];
        $document->typ = $values['typ'];
        $document->nazov_suboru = $originalName;
        $document->mime_typ = $mime;
        $document->obsah = $content;
        $document->datum_nahratia = date('Y-m-d H:i:s');
        $document->save();

        return $this->redirect($this->url('dokument.index', ['vozidlo_id' => $document->vozidlo_id]));
    }

    public function download(Request $request): Response
    {
        if (!$request->isGet()) {
            throw new HttpException(405);
        }

        $document = $this->findDocument($request->get('id'));

        return new DokumentResponse($document->nazov_suboru, $document->mime_typ, $document->obsah);
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $document = $this->findDocument($request->post('id'));
        $vehicleId = $document->vozidlo_id;
        $document->delete();

        return $this->redirect($this->url('dokument.index', ['vozidlo_id' => $vehicleId]));
    }

    private function findDocument(mixed $id): Dokument
    {
        $documentId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($documentId === false) {
            throw new HttpException(404);
        }

        $documents = Dokument::getAll(
            'id = ? AND vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)',
            [$documentId, $this->accountId()]
        );

        if (!$documents) {
            throw new HttpException(404);
        }

        return $documents[0];
    }

    private function form(array $values, ?string $error = null): Response
    {
        return $this->html([
            'formValues' => $values,
            'vozidla' => $this->vehicles(),
            'typy' => Dokument::TYPY,
            'error' => $error,
            'maxSize' => self::MAX_SIZE
        ], 'form');
    }
}
