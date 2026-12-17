<?php

namespace app\api\v2;

class ReservationPresenterV2
{
    public static function presenter($r): array
    {
        if ($r instanceof \flight\util\Collection) {
            $r = $r->getData();
        }

        if (!is_array($r)) {
            throw new \InvalidArgumentException('Une réservation doit être un tableau ou une Collection.');
        }

        $arrivee = new \DateTime($r['date_arrivee']);
        $depart  = new \DateTime($r['date_depart']);
        $nuits   = max(1, (int) $arrivee->diff($depart)->days);

        return [
            'id'           => (int) $r['id'],
            'client_id'    => (int) $r['client_id'],
            'chambre_id'   => (int) $r['chambre_id'],
            'montant'      => [
                'valeur' => (int) round(((float) $r['prix']) * $nuits),
                'devise' => 'MGA',
            ],
            'statut'       => $r['statut'],
            'date_arrivee' => $r['date_arrivee'],
            'date_depart'  => $r['date_depart'],
        ];
    }
}
