# Journal IA : ETU4906

- **Nom et prénom** : Rasoamanana Toavinirina Harivel   
- **Numéro d'étudiant** : ETU4906

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:08 | Claude | Comment lire les champs d'un formulaire POST avec Flight 3 et réafficher la page avec un message ? | **Gardée.** Même méthode que l'aide-mémoire de `NOTES.md` : `Flight::request()->data->getData()` puis `Flight::render('accueil', [...])`. J'ai repris les mêmes clés que la route `GET /`. | Essai dans le navigateur avec N1-09 : le message de succès s'affiche et la ligne apparaît dans la liste | c25eb568 |
| 2 | 2026-12-18 14:15 | ChatGPT | Écris l'INSERT PDO pour enregistrer la réservation avec montant 0 et date de réservation | **Modifiée.** La réponse remplissait `date_reservation` avec `date('Y-m-d')`, ce que l'énoncé interdit. J'ai utilisé le champ `date_jour` du formulaire. Le `prepare` et `execute` avec des paramètres nommés sont restés. | N1-17 : la ligne enregistrée a `date_reservation = 2026-03-02` (et non la date de la machine), `montant = 0`, `statut = confirmee` | c25eb568 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'INSERT du n° 2. Elle lisait l'horloge du serveur pour la date de réservation. Je l'ai vu en relisant l'énoncé (règles communes) puis en regardant la ligne enregistrée.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la route `POST /reserver`. Je lis le formulaire, j'enregistre avec une requête préparée, puis je réaffiche la page avec `$message` et `$type`.
