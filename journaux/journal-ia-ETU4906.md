# Journal IA : ETU4906

- **Nom et prénom** : Rasoamanana Toavinirina Harivel
- **Numéro d'étudiant** : ETU4906

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:08 | Claude | Comment lire les champs d'un formulaire POST avec Flight 3 et réafficher la page avec un message ? | **Gardée.** Même méthode que l'aide-mémoire de `NOTES.md` : `Flight::request()->data->getData()` puis `Flight::render('accueil', [...])`. J'ai repris les mêmes clés que la route `GET /`. | Essai dans le navigateur avec N1-09 : le message de succès s'affiche et la ligne apparaît dans la liste | c25eb568 |
| 2 | 2026-12-18 14:15 | ChatGPT | Écris l'INSERT PDO pour enregistrer la réservation avec montant 0 et date de réservation | **Modifiée.** La réponse remplissait `date_reservation` avec `date('Y-m-d')`, ce que l'énoncé interdit. J'ai utilisé le champ `date_jour` du formulaire. Le `prepare` et `execute` avec des paramètres nommés sont restés. | N1-17 : la ligne enregistrée a `date_reservation = 2026-03-02` (et non la date de la machine), `montant = 0`, `statut = confirmee` | c25eb568 |
| 3 | 2026-12-18 15:12 | ChatGPT | Comment vérifier en PHP qu'une chaîne est un entier de 1 à 50, en refusant « 12,5 » et « abc » ? | **Modifiée.** La réponse utilisait `is_numeric` puis `(int)`. Or `is_numeric` accepte `12.5` et `1e1`, et `(int)` les transformerait en entiers valides. J'ai remplacé par `preg_match('/^[0-9]{1,9}$/D', ...)` suivi de la comparaison 1 à 50. | N1-04, N1-05, N1-06, N1-07 : refusés avec R1 ; N1-09 (50 couverts) accepté | 042b60c5 |
| 4 | 2026-12-18 15:24 | Claude | Comment calculer en PHP si une période de dates dépasse 5 jours, premier et dernier jour compris ? | **Modifiée.** La réponse testait `diff()->days > 5`. Du 10 au 15 avril, `days` vaut 5 alors que la période compte 6 jours : elle aurait été acceptée. J'ai ajouté `+ 1`. | N1-13 : 6 jours refusé avec R2 ; N1-14 : 5 jours accepté | 042b60c5 |
| 5 | 2026-12-18 16:05 | Claude | Pourquoi ne pas compter seulement sur les champs « nombre » et « date » du navigateur pour valider un formulaire ? | **Modifiée.** L'explication était juste mais générale. J'ai gardé l'idée (le serveur doit tout revérifier) et je l'ai reliée à notre projet : champs en texte libre, requête envoyée sans la page. | J'ai envoyé un POST avec `curl` avec `couverts=abc` : le serveur refuse avec R1, sans passer par le navigateur | bef9224 |
| 6 | 2026-12-18 16:12 | ChatGPT | Comment poser une étiquette (tag) `niveau-1` sur un commit et la pousser avec GitHub Desktop ? | **Gardée.** Clic droit sur le commit dans History, puis « Create Tag », puis « Push origin ». | Étiquette visible sur GitHub, dans la liste des tags du dépôt, sur le bon commit | bef9224 |
| 7 | 2026-12-18 16:52 | Claude | Comment écrire en PHP le pourcentage de remboursement selon l'écart en jours : 7 jours ou plus, de 3 à 6, de 0 à 2 | **Modifiée.** La réponse utilisait `$ecart > 7` pour le palier de 100 %, donc exactement 7 jours donnait 50 %. J'ai remplacé par `>= 7`. Pour le palier de 50 % j'ai gardé `>= 3`. | N2-11 : 7 jours donne 120 000 Ar (100 %). N2-13 : 3 jours donne 27 000 Ar (50 %). N2-15 : 2 jours donne 0 Ar. | e47a1d9 |
| 8 | 2026-12-18 17:02 | ChatGPT | Écris le calcul du remboursement et l'`UPDATE` PDO qui annule la réservation | **Modifiée.** Le calcul était `$montant * $pourcentage / 100`, qui peut donner un nombre à virgule. J'ai remplacé par `intdiv($montant * $pourcentage, 100)`. L'`UPDATE` avec paramètres nommés est resté tel quel. | N2-14 : 202 500 Ar enregistré en entier. La ligne reste dans la liste avec `statut = annulee` et son montant d'origine. | e47a1d9 |


## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'INSERT du n° 2. Elle lisait l'horloge du serveur pour la date de réservation. Je l'ai vu en relisant l'énoncé (règles communes) puis en regardant la ligne enregistrée.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la route `POST /reserver`. Je lis le formulaire, j'enregistre avec une requête préparée, puis je réaffiche la page avec `$message` et `$type`.
