<?php

namespace App\Models;

use Exception;
use Framework\Core\Model;

class Dokument extends Model
{
    protected static ?string $tableName = 'dokumenty';

    public const TYPY = ['Účtenka', 'Faktúra', 'Technický preukaz', 'Poistka', 'Iný'];

    public ?int $id = null;
    public int $vozidlo_id = 0;
    public string $nazov = '';
    public string $typ = '';
    public string $nazov_suboru = '';
    public string $mime_typ = '';
    public string $obsah = '';
    public string $datum_nahratia = '';

    /**
     * @throws Exception
     */
    public static function listForAccount(int $accountId, ?int $vehicleId): array
    {
        $sql = 'SELECT id, vozidlo_id, nazov, typ, nazov_suboru, datum_nahratia, OCTET_LENGTH(obsah) AS velkost
                FROM dokumenty
                WHERE vozidlo_id IN (SELECT id FROM vozidla WHERE pouzivatel_id = ?)';
        $params = [$accountId];

        if ($vehicleId !== null) {
            $sql .= ' AND vozidlo_id = ?';
            $params[] = $vehicleId;
        }

        $sql .= ' ORDER BY datum_nahratia DESC, id DESC';

        return static::executeRawSQL($sql, $params);
    }
}