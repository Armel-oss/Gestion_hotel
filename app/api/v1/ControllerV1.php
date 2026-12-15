<?php


namespace app\api\v1;
use app\models\ChambreModel;
use Flight;
use flight\Engine;
class ControllerV1 {
    protected Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

    public static function lister(): void
    {
        $liste = ChambreModel::listeChambres();
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $chambre = ChambreModel::obtenirParId($id);
        if ($chambre === null) {
            Flight::json(['erreur' => 'Chambre introuvable'], 404);
            return;
        }
        Flight::json($chambre);
    }
    
}
