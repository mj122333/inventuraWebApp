<?php

namespace App\Services;

use App\Models\Proizvod;
use App\Models\Ucionica;
use App\Models\Barkod;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Picqer\Barcode\BarcodeGeneratorSVG;

/**
 * Generiranje EAN-13 barkodova (PNG + SVG) za proizvode i učionice.
 * Zamjenjuje stari proceduralni generate_barcodes.php.
 */
class BarcodeService
{
    private string $folder;

    public function __construct()
    {
        $this->folder = ROOT . '/barcodes/';
        if (!is_dir($this->folder)) {
            mkdir($this->folder, 0775, true);
        }
    }

    /** EAN-13 kod proizvoda: 10 + tip(4) + id(6) + kontrolna. */
    public static function proizvodBarkod(int $tipId, int $id): string
    {
        $base = '10' . str_pad((string)$tipId, 4, '0', STR_PAD_LEFT)
            . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
        return $base . ean13_check_digit($base);
    }

    /** EAN-13 kod učionice: 200000 + id(6) + kontrolna. */
    public static function ucionicaBarkod(int $id): string
    {
        $base = '200000' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
        return $base . ean13_check_digit($base);
    }

    /** Generiraj slike (SVG+PNG) i upiši barkod u bazu za sve proizvode. */
    public function generateProizvodi(): int
    {
        $barkodModel = new Barkod();
        $postojeci = $barkodModel->allCodes();
        $counter = 0;

        foreach ((new Proizvod())->all() as $row) {
            $data = self::proizvodBarkod((int)$row['tip_id'], (int)$row['id']);
            $counter += $this->writeImages($data);

            if (!in_array($data, $postojeci, true)) {
                $barkodModel->create((int)$row['id'], $data);
                $postojeci[] = $data;
            }
        }
        return $counter;
    }

    /** Generiraj slike i upiši barkod za sve učionice. */
    public function generateUcionice(): int
    {
        $ucionicaModel = new Ucionica();
        $counter = 0;

        foreach ($ucionicaModel->all() as $row) {
            $data = self::ucionicaBarkod((int)$row['id']);
            $counter += $this->writeImages($data);

            if (($row['barkod'] ?? '') !== $data) {
                $ucionicaModel->setBarkod((int)$row['id'], $data);
            }
        }
        return $counter;
    }

    /** Zapiši SVG i PNG za jedan barkod ako još ne postoje. Vraća broj kreiranih. */
    public function writeImages(string $data): int
    {
        $created = 0;

        $svgPath = $this->folder . "code_{$data}.svg";
        if (!file_exists($svgPath)) {
            file_put_contents($svgPath, (new BarcodeGeneratorSVG())->getBarcode($data, BarcodeGeneratorSVG::TYPE_EAN_13));
            $created++;
        }

        $pngPath = $this->folder . "code_{$data}.png";
        if (!file_exists($pngPath)) {
            file_put_contents($pngPath, (new BarcodeGeneratorPNG())->getBarcode($data, BarcodeGeneratorPNG::TYPE_EAN_13));
            $created++;
        }

        return $created;
    }
}
