<?php

namespace app\controllers;

use flight\Engine;

class ApiExampleController
{
	protected Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

	public function getUsers(): void
	{
		$users = [
			['id' => 1, 'name' => 'Bob Jones', 'email' => 'bob@example.com'],
			['id' => 2, 'name' => 'Bob Smith', 'email' => 'bsmith@example.com'],
			['id' => 3, 'name' => 'Suzy Johnson', 'email' => 'suzy@example.com'],
		];

		$this->app->render('api/result', [
			'title' => 'Utilisateurs de démonstration',
			'message' => 'Liste des utilisateurs disponibles.',
			'data' => $users,
		]);
	}

	public function getUser($id): void
	{
		$users = [
			['id' => 1, 'name' => 'Bob Jones', 'email' => 'bob@example.com'],
			['id' => 2, 'name' => 'Bob Smith', 'email' => 'bsmith@example.com'],
			['id' => 3, 'name' => 'Suzy Johnson', 'email' => 'suzy@example.com'],
		];

		$user = null;
		foreach ($users as $candidate) {
			if ($candidate['id'] === (int) $id) {
				$user = $candidate;
				break;
			}
		}

		if ($user === null) {
			http_response_code(404);
			$this->app->render('api/result', [
				'title' => 'Utilisateur introuvable',
				'message' => 'Aucun utilisateur de démonstration ne correspond à cet identifiant.',
				'data' => [],
			]);
			return;
		}

		$this->app->render('api/result', [
			'title' => 'Détail de l’utilisateur',
			'message' => 'Informations du compte de démonstration.',
			'data' => $user,
		]);
	}

	public function updateUser($id): void
	{
		$this->app->render('api/result', [
			'title' => 'Demande reçue',
			'message' => 'Cette démonstration ne modifie pas réellement les données.',
			'data' => ['Identifiant concerné' => (int) $id],
		]);
	}
}
