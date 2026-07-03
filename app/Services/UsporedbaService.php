<?php

namespace App\Services;

use App\Models\Evidencija;
use App\Models\Stanje;

/**
 * Usporedba popisane evidencije sa zabilježenim stanjem.
 * Za svaki par (proizvod, učionica) određuje vrstu promjene:
 *   - "novo"     : popisano, a nije bilo u stanju
 *   - "kolicina" : ista učionica, promijenjena količina
 *   - "nema"     : bez promjene
 *   - "nestalo"  : bilo u stanju, a nije popisano
 */
class UsporedbaService
{
    public function promjene(int $inventuraId): array
    {
        $evidencija = (new Evidencija())->aggregatedForInventura($inventuraId);
        $stanje = (new Stanje())->forUsporedba();

        $rezultat = [];
        $obradeniParovi = [];

        foreach ($evidencija as $e) {
            $par = $e['par'];
            $obradeniParovi[$par] = true;
            $row = $e;

            if (isset($stanje[$par])) {
                $s = $stanje[$par];
                if ((int)$s['kolicina'] !== (int)$e['kolicina']) {
                    $row['promjena'] = 'kolicina';
                    $row['kolicina'] = (int)$e['kolicina'] - (int)$s['kolicina'];
                    $row['prijasnja_kolicina'] = (int)$s['kolicina'];
                } else {
                    $row['promjena'] = 'nema';
                }
            } else {
                $row['promjena'] = 'novo';
                $row['kolicina'] = (int)$e['kolicina'];
            }

            $rezultat[] = $row;
        }

        // Stavke koje su bile u stanju, a nisu popisane => nestalo
        foreach ($stanje as $par => $s) {
            if (!isset($obradeniParovi[$par])) {
                $row = $s;
                $row['promjena'] = 'nestalo';
                $row['kolicina'] = -((int)$s['kolicina']);
                $rezultat[] = $row;
            }
        }

        usort($rezultat, fn($a, $b) => (int)$a['proizvod_id'] <=> (int)$b['proizvod_id']);
        return $rezultat;
    }
}
