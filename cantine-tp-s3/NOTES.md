# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | Rasoamanana Toavinirina Harivel | ETU4906 | Toavina-007 |
| Étudiant B | Rakotomalala Jedidia | ETU5127 | jedidiaRakotomalala02 |

Adresse du dépôt public : https://github.com/Toavina-007/cantine-s3-Toavina-Jedidia.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

- **T1 : route `POST /reserver`** (dans `public/index.php`). La route lit les champs du formulaire avec `Flight::request()->data->getData()`, enregistre la réservation avec une requête préparée (`statut = 'confirmee'`, `montant = 0` à ce stade ; le montant calculé le remplace avec T5), puis réaffiche la page avec `Flight::render('accueil', [...])` et un message de succès. La date du jour vient du champ `date_jour` du formulaire (`date_reservation`) : aucune lecture de l'horloge du serveur.
- **T2 : R1 et R2** dans un fichier à part, `src/Validation.php` (méthodes `controlerR1` et `controlerR2`), pour limiter les conflits avec T3. Chaque méthode renvoie `null` si tout est correct, sinon le message d'erreur qui commence par le numéro de la règle. La route les appelle dans l'ordre (`R1 ?? R2`), donc le premier refus s'affiche seul et rien n'est enregistré.
- Pour les couverts, on accepte seulement des chiffres (`preg_match`), puis on vérifie 1 à 50 : `12,5`, `abc` et `0` sont refusés. Pour les dates, on lit la date avec `createFromFormat` puis on la reformate et on la compare au texte saisi, sinon `2026-02-30` serait transformé en 2 mars. La durée est `diff()->days + 1`, car le premier et le dernier jour comptent.
- **T3 : R3 et R4** dans un fichier à part, `src/Disponibilite.php` (`controlerR3`, `controlerR4` et `couvertsReserves`). La route enchaîne maintenant `R1 ?? R2 ?? R3 ?? R4` : le premier refus s'affiche seul et rien n'est enregistré.
- R3 : l'écart entre la date du jour (champ `date_jour`) et le premier jour est calculé avec `diff()->format('%r%a')` ; il doit valoir au moins 2.
- R4 : on parcourt chaque jour de la période. Pour chaque jour, une requête préparée additionne les couverts des réservations dont `statut = 'confirmee'` et dont la période contient ce jour (`date_debut <= jour` et `date_fin >= jour`), puis on refuse si ce total plus les couverts demandés dépasse 120. Le filtre sur `statut` est ce qui fait que les réservations annulées ne comptent pas.
- **T5 : R5, R6, R7** dans une fonction à part, `Tarification::calculerMontant` (`src/Tarification.php`). Elle reçoit le prix du couvert, les couverts par jour, le nombre de jours et l'écart, et ne touche ni à la base ni à la date : elle est donc facile à tester seule.
- Ordre de calcul : base (repas × prix du couvert), majoration de 10 % si l'écart est de 2 à 4 jours, remise de 10 % si repas ≥ 100, puis arrondi. Les pourcentages sont calculés avec `intdiv($montant * 10, 100)`, sans nombre à virgule. L'arrondi à la centaine supérieure est `intdiv($montant + 99, 100) * 100` (4 950 donne 5 000, 5 000 reste 5 000, 5 001 donne 5 100).
- La route `POST /reserver` cherche le prix du menu avec une requête préparée, calcule le nombre de jours (`diff()->days + 1`) et l'écart (`diff()->format('%r%a')`) à partir de la date du jour du formulaire, enregistre le montant à la place de 0 et l'affiche dans le message de succès.
- **T6 : route `POST /annuler/@id` et R8** : la route (dans `public/index.php`) lit la date du jour du formulaire et appelle `Annulation::annuler` (`src/Annulation.php`), qui renvoie le type et le message à afficher.
- Les refus R8 sont vérifiés avant toute écriture : numéro inconnu, réservation déjà annulée, date du jour invalide, écart négatif (réservation déjà commencée). Un refus ne modifie rien.
- Le pourcentage vient de l'écart : 7 jours ou plus donne 100 %, de 3 à 6 jours donne 50 %, sinon 0 %. Le remboursement est `intdiv($montant * $pourcentage, 100)`. L'annulation met `statut = 'annulee'`, `date_annulation` et `remboursement` avec un `UPDATE` préparé : la ligne et le montant d'origine restent. R4 ne compte plus la réservation annulée, donc ses places sont libérées (vérifié : 40 couverts le 2026-03-11 sont refusés avant l'annulation de la n° 1, acceptés après).

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur ne protègent pas le serveur : on peut envoyer une requête sans passer par la page (avec `curl`, ou en modifiant le formulaire dans les outils du navigateur), et un champ « nombre » ou « date » dépend du navigateur utilisé. Le serveur reçoit toujours du texte et doit tout revérifier. Ici les champs sont d'ailleurs en texte libre pour pouvoir essayer des valeurs fausses (« abc », « 12,5 », « 10/04/2026 »).
2. La règle est appliquée dans `src/Disponibilite.php`, méthode `couvertsReserves`, par la condition `statut = 'confirmee'` de la requête. Si on l'oubliait, une réservation annulée continuerait à occuper ses places : Mme Hanta verrait des refus « plus de places » alors que la cuisine est libre. Je l'ai essayé en retirant la condition : le cas N1-22 (80 + 40 = 120) était refusé avec 130 couverts déjà réservés.
3. Avec un ordre fixe, le résultat est toujours le même et le message est prévisible : on ne montre qu'une erreur à la fois, la première. Exemple : un nom vide, 0 couvert et une date de fin avant la date de début violent R1 et R2 ; seul « R1 : le nom du client... » s'affiche. Autre exemple : du 2026-03-02 au 2026-03-01 viole R2 (fin avant début) et R3 (début le jour même) ; c'est R2 qui s'affiche.

### Niveau 2

1. Les nombres à virgule sont stockés en binaire et beaucoup de décimales (0,1, 0,2) n'ont pas de valeur exacte : en PHP, `0.1 + 0.2 == 0.3` donne `false`, car le résultat vaut `0.30000000000000004`. Avec de l'argent, une telle erreur fausserait un montant ou une comparaison. En Ariary, on garde des entiers : le calcul est exact, et pour un pourcentage on utilise `intdiv`.
2. Une ligne supprimée ne laisse aucune trace. Avec une suppression, on perdrait le montant d'origine de la réservation et la date d'annulation (donc aussi la somme remboursée, qu'on ne pourrait plus comparer au montant payé). On perdrait aussi la preuve que le client avait réservé, utile en cas de litige. En changeant seulement le statut, la ligne reste et R4 l'ignore grâce à `statut = 'confirmee'`.
3. Avec la date du jour en paramètre, un test donne toujours le même résultat : tous les jeux d'essai utilisent le 2026-03-02, quel que soit le jour où on les passe. On peut aussi essayer d'autres jours (par exemple le 2026-03-06 pour N2-14, ou une réservation déjà commencée) sans attendre ni changer l'horloge de la machine. Lire l'horloge du serveur rendrait les résultats différents chaque jour.
