# Documentation de l'API — Gestion Hôtel 

- URL de base locale : `http://localhost:8000`  
- Format des données : JSON (`Content-Type: application/json`)  
- Framework : FlightPHP (`PHP 8.4.5`)


## 1. Liste des routes

### Version 1 — `/api/v1` 

Toutes les routes de la `v1` passent par `DeprecationMiddleware` et renvoient les en-têtes `Deprecation`, `Sunset` et `Link`.

| Verbe | Adresse | Description | Codes de retour |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/commandes` | Liste toutes les réservations (tableau brut). | `200 OK` |
| `GET` | `/api/v1/commandes/{id}` | Lit une réservation par son identifiant numérique. | `200 OK`, `404 Not Found` |
| `POST` | `/api/v1/commandes` | Crée une nouvelle réservation. | `201 Created`, `400 Bad Request` |
| `PUT` | `/api/v1/commandes/{id}` | Met à jour une réservation existante. | `200 OK`, `400 Bad Request`, `404 Not Found` |
| `DELETE` | `/api/v1/commandes/{id}` | Supprime une réservation existante. | `200 OK`, `404 Not Found` |

### Version 2 — `/api/v2` 

| Verbe | Adresse | Description | Codes de retour |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v2/commandes` | Liste les réservations avec pagination et filtres (`?page=&limit=&statut=`). | `200 OK` |
| `GET` | `/api/v2/commandes/{id}` | Lit une réservation par son identifiant numérique. | `200 OK`, `404 Not Found` |
| `POST` | `/api/v2/commandes` | Crée une nouvelle réservation. | `201 Created`, `400 Bad Request` |
| `PUT` | `/api/v2/commandes/{id}` | Met à jour une réservation existante. | `200 OK`, `400 Bad Request`, `404 Not Found` |
| `DELETE` | `/api/v2/commandes/{id}` | Supprime une réservation existante. | `200 OK`, `404 Not Found` |

- Gestion des erreurs :
  - Toute route inexistante renvoie 404 Not Found avec {"erreur": "Route introuvable"}.
  - Tout identifiant inexistant renvoie 404 Not Found avec {"erreur": "Reservation introuvable"}`.



## 2. Exemples `curl` et réponses
### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8000/api/v1/chambres
```
```
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:10:24 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=9bd262b58e; expires=Wed, 15 Dec 2027 13:10:24 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

[{"id":1,"0":1,"numero":"101","1":"101","prix":50000,"2":50000,"statut":"disponible","3":"disponible"},{"id":2,"0":2,"numero":"102","1":"102","prix":80000,"2":80000,"statut":"occupee","3":"occupee"}]

```


### Partie 3 — 404 JSON

```
curl -i http://localhost:8000/api/v1/commandes/99999     
```
```
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:48:38 GMT
Connection: close
X-Powered-By: PHP/8.4.5
Set-Cookie: tracy-session=47540afa09; expires=Wed, 15 Dec 2027 13:48:38 GMT; Max-Age=31557600;path=/; HttpOnly
Content-Type: application/json

{"erreur":"Reservation introuvable"}
```
```
curl -i http://localhost:8000/api/v1/inconnu 
```
```
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:49:40 GMT
Connection: close
X-Powered-By: PHP/8.4.5
Set-Cookie: tracy-session=d6baacf911; expires=Wed, 15 Dec 2027 13:49:40 GMT; Max-Age=31557600;path=/; HttpOnly
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
curl -i -X POST httlear                                                                                                     url -i -X POST http://localhost:8000/api/v1/commandes   -H 'Content-Type: application/json'   -d '{"client_id":5,"chambre_id":1,"date_arrivee":"2027-01-20","date_depart":"2027-01-22","statut":"confirmee"}'
```
```
HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:37:56 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=c923460ede; expires=Wed, 15 Dec 2027 13:37:56 GMT; Max-Age=31557600; path=/; HttpOnly
Location: /api/v1/commandes/6
Content-Type: application/json

{"id":6,"0":6,"date_arrivee":"2027-01-20","1":"2027-01-20","date_depart":"2027-01-22","2":"2027-01-22","statut":"confirmee","3":"confirmee","client_id":5,"4":5,"nom_client":"Tsanta","5":"Tsanta","telephone":null,"6":null,"email":"tsanta@gmail.com","7":"tsanta@gmail.com","chambre_id":1,"8":1,"numero_chambre":"101","9":"101","prix":50000,"10":50000,"type_chambre":"Simple","11":"Simple"}
```
```
curl -i -X DELETE http://localhost:8000/api/v1/commandes/6
```
```
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:39:53 GMT
Connection: close
X-Powered-By: PHP/8.3.6
Set-Cookie: tracy-session=fd530ffee5; expires=Wed, 15 Dec 2027 13:39:53 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"message":"R\u00e9servation supprim\u00e9e avec succ\u00e8s"}
```


## 3. Differences entre v1 et v2
| # | Changement | v1 | v2 |
|---|------------|----|----|
| 1 | Enveloppe de la réponse | `[ {...}, {...} ]` | `{ "data": [...], "meta": {...} }` |
| 2 | Nom du champ date | `date_cmd` | `date_commande` |
| 3 | Forme du montant | `15000` | `{ "valeur": 15000, "devise": "MGA" }` |
| 4 | Pagination | aucune | `?page=1&limite=10` + `meta` |
| 5 | Filtre | aucun | `?statut=payee` |
| 6 | Format d'erreur | `{ "erreur": "..." }` | `{ "erreur": { "code": "VALIDATION", "message": "...", "champs": {...} } }` |
| 7 |Deprecation / Sunset / Link| existe | il y pas de depreciation|

## 4. Calendrier
- Dépréciation v1 : 17 décembre 2026
- Retrait v1 (Sunset) : 30 juin 2027

## 5. Conseil migration
- Remplacez /api/v1 par /api/v2 dans vos appels.
- Sur GET /commandes, lisez les éléments dans data au lieu de la racine du JSON.
- Utilisez ?page=&limit=&statut= si nécessaire, et migrez avant le 30 juin 2027.