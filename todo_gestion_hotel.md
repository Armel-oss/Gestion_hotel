# TODO — Application gestion_hotel

Projet à 2 personnes, construit autour des **10 besoins fondamentaux d'une application** (ITUniversity).

**Répartition équitable : 5 besoins chacun** (5 éléments typiques + 5 pièges à vérifier par besoin = 50 points de contrôle chacun).

| | Personne 1 | Personne 2 |
|---|---|---|
| Besoins | 1 Authentification, 2 Autorisation, 3 Navigation, 9 Profil et paramètres, 10 Retour utilisateur | 4 Liste, 5 Détail, 6 Formulaire, 7 Suppression, 8 Tableau de bord |
| Nature | Socle : sécurité, accès, structure de l'application | Métier : chambres, clients, réservations, indicateurs |

**Entités métier prévues** : utilisateur, chambre, client, réservation, (paiement).
**Rôles prévus** : admin, réceptionniste, client.

---

## Étape 0 — À faire ensemble (avant de se séparer)

- [X] Choisir la technologie (front, back, base de données)
- [X] Créer le dépôt Git et définir les branches (une branche par besoin)
- [ ] Définir le modèle de données (utilisateur, chambre, client, réservation, paiement)
- [ ] Définir la liste des rôles et des droits (tableau rôle × action)
- [ ] Définir le format des routes d'API et des réponses d'erreur
- [ ] Se mettre d'accord sur les composants partagés (voir Besoin 10 : toasts, loader, états vides)

---

# PERSONNE 1 — Socle et expérience utilisateur

## Besoin 1 — Authentification

**Éléments à réaliser**
- [ ] Inscription (formulaire, création du compte, hachage du mot de passe)
- [ ] Connexion (vérification des identifiants, création de la session ou du jeton)
- [ ] Déconnexion (fin de session, jeton invalidé)
- [ ] Mot de passe oublié (demande, lien par e-mail, nouveau mot de passe)
- [ ] Session ou jeton JWT (génération, envoi, lecture à chaque requête)
- [ ] Vérification de l'adresse e-mail (lien de confirmation, compte activé)

**Pièges à vérifier**
- [ ] Aucun mot de passe en clair en base
- [ ] Le jeton a une date d'expiration
- [ ] Le message d'erreur de connexion n'est pas trop précis (pas de « e-mail inconnu »)
- [ ] Nombre de tentatives de connexion limité
- [ ] Le secret JWT n'est pas écrit dans le code (variable d'environnement)

## Besoin 2 — Autorisation

**Éléments à réaliser**
- [ ] Rôles (admin, réceptionniste, client) stockés côté serveur
- [ ] Pages protégées (redirection si non connecté ou rôle insuffisant)
- [ ] Routes d'API protégées (middleware d'authentification et de rôle)
- [ ] Droits par action (créer, modifier, supprimer, consulter)
- [ ] Propriété des données (un client ne voit que ses propres réservations)

**Pièges à vérifier**
- [ ] Le contrôle n'est pas fait uniquement côté interface
- [ ] Le rôle n'est jamais envoyé par le client
- [ ] Aucune route d'API oubliée (tester chaque route sans droit)
- [ ] Impossible d'accéder aux données d'autrui en changeant l'id dans l'adresse
- [ ] Nombre de rôles limité et maintenable

## Besoin 3 — Navigation

**Éléments à réaliser**
- [ ] Menu principal (différent selon le rôle)
- [ ] Routes : une adresse par écran
- [ ] Fil d'Ariane
- [ ] Page d'accueil
- [ ] Page 404

**Pièges à vérifier**
- [ ] Le menu est adapté à chaque rôle
- [ ] Le retour arrière fonctionne partout
- [ ] Aucun lien mort (tester tous les liens)
- [ ] L'état de la page n'est pas perdu au rafraîchissement
- [ ] Pas trop de niveaux à traverser pour atteindre une fonction

## Besoin 9 — Profil et paramètres

**Éléments à réaliser**
- [ ] Page des informations personnelles (nom, e-mail, téléphone)
- [ ] Changement de mot de passe
- [ ] Préférences
- [ ] Choix de la langue
- [ ] Réglage des notifications

**Pièges à vérifier**
- [ ] L'ancien mot de passe est demandé avant le changement
- [ ] Le rôle n'est pas modifiable depuis le profil
- [ ] Les préférences sont conservées après la déconnexion
- [ ] Le changement d'e-mail passe par une vérification
- [ ] Tous les paramètres sont regroupés au même endroit

## Besoin 10 — Retour utilisateur

> À livrer **en premier** (composants partagés) : la Personne 2 en a besoin pour ses écrans.

**Éléments à réaliser**
- [ ] Message de succès (composant réutilisable)
- [ ] Message d'erreur (composant réutilisable)
- [ ] Indicateur de chargement
- [ ] État « liste vide » (composant réutilisable)
- [ ] Notifications

**Pièges à vérifier**
- [ ] Aucune erreur technique affichée telle quelle
- [ ] Pas de chargement sans fin (délai maximum et message)
- [ ] Les messages ne disparaissent pas trop vite
- [ ] La couleur n'est pas le seul moyen de signaler (ajouter icône et texte)
- [ ] Chaque action donne un retour à l'utilisateur

---

# PERSONNE 2 — Données métier et pilotage

## Besoin 4 — Liste (chambres, clients, réservations)

**Éléments à réaliser**
- [ ] Affichage en tableau ou cartes
- [ ] Tri par colonne
- [ ] Recherche
- [ ] Filtres (ex. statut de chambre, dates, type de chambre)
- [ ] Pagination

**Pièges à vérifier**
- [ ] On ne charge pas tout d'un seul coup
- [ ] La recherche a un délai (pas de requête à chaque frappe)
- [ ] Le tri porte sur toutes les données, pas seulement la page courante
- [ ] Un message s'affiche quand la liste est vide
- [ ] Les filtres sont conservés au retour

## Besoin 5 — Détail

**Éléments à réaliser**
- [ ] Informations principales (chambre, client ou réservation)
- [ ] Données liées (ex. réservations d'une chambre, séjours d'un client)
- [ ] Historique
- [ ] Actions possibles (modifier, supprimer, annuler)
- [ ] Retour vers la liste

**Pièges à vérifier**
- [ ] Un identifiant inexistant est géré (page « introuvable »)
- [ ] Pas de requêtes multiples pour une page (problème N+1)
- [ ] Aucune donnée sensible exposée
- [ ] Les actions ne sont visibles que si l'utilisateur a le droit
- [ ] Le lien de la page est partageable

## Besoin 6 — Formulaire (chambre, client, réservation)

**Éléments à réaliser**
- [ ] Champs typés (date, nombre, liste déroulante, e-mail)
- [ ] Validation
- [ ] Messages d'erreur
- [ ] Valeurs par défaut
- [ ] Boutons Annuler et Enregistrer

**Pièges à vérifier**
- [ ] La validation est aussi faite côté serveur
- [ ] Les messages d'erreur sont précis
- [ ] Le double envoi du formulaire est empêché
- [ ] La saisie est conservée après une erreur
- [ ] Pas trop de champs d'un coup (découper si besoin)

## Besoin 7 — Suppression

**Éléments à réaliser**
- [ ] Confirmation avant suppression
- [ ] Suppression logique (élément marqué comme supprimé)
- [ ] Suppression définitive (réservée à l'admin)
- [ ] Corbeille
- [ ] Journal de l'action (qui, quoi, quand)

**Pièges à vérifier**
- [ ] Aucune suppression sans confirmation
- [ ] Pas de données liées orphelines (ex. réservations d'une chambre supprimée)
- [ ] La cascade de suppression est maîtrisée
- [ ] Le droit de supprimer est contrôlé côté serveur
- [ ] La restauration est possible

## Besoin 8 — Tableau de bord

**Éléments à réaliser**
- [ ] Indicateurs clés (taux d'occupation, arrivées et départs du jour, revenus)
- [ ] Graphiques
- [ ] Choix de la période
- [ ] Alertes (ex. chambre à nettoyer, réservation à confirmer)
- [ ] Raccourcis vers les actions

**Pièges à vérifier**
- [ ] Peu d'indicateurs, uniquement les plus utiles
- [ ] Chaque chiffre a une date et une source
- [ ] Pas de calculs lourds à chaque ouverture
- [ ] Le type de graphique est adapté aux données
- [ ] Les totaux sont identiques à ceux des listes

---

## Ordre de travail conseillé

1. **Étape 0** ensemble.
2. **Personne 1** : Besoin 10 (composants partagés), puis Besoin 1 et 2.
   **Personne 2** : Besoin 4 et 6 avec des données de test, puis Besoin 5.
3. **Personne 1** : Besoin 3 puis 9.
   **Personne 2** : Besoin 7 puis 8.
4. **Ensemble** : brancher les rôles (Besoin 2) sur les écrans de la Personne 2, puis revue croisée des pièges.

## Dépendances entre les deux personnes

- [ ] P1 → P2 : composants de retour utilisateur (Besoin 10) disponibles tôt
- [ ] P1 → P2 : middleware d'autorisation (Besoin 2) pour protéger les routes de liste, détail, formulaire et suppression
- [ ] P2 → P1 : liste des écrans finaux pour construire le menu (Besoin 3)

## Revue finale (ensemble)

- [ ] Relire chaque liste de pièges et tester chacun
- [ ] Tester avec les 3 rôles (admin, réceptionniste, client)
- [ ] Tester les cas vides, les erreurs et les identifiants inexistants
- [ ] Vérifier la cohérence des chiffres entre tableau de bord et listes
sqlite3 app/database/hotel.sqlite < base.sql