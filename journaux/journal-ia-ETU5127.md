# Journal IA : ETU5127

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : Rakotomalala Jedidia
- **Numéro d'étudiant** : ETU5127

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 15:38 | ChatGPT | Comment parcourir chaque jour entre deux dates AAAA-MM-JJ en PHP ? | **Modifiée.** La réponse utilisait `DatePeriod`, dont la date de fin est exclue : une réservation d'un seul jour n'était contrôlée sur aucun jour. J'ai remplacé par une boucle `while ($jour <= $fin)` avec `modify('+1 day')`. | N1-19 : une seule journée à 11 couverts, refusée avec R4. N1-21 et N1-23 aussi corrects. | 93da907 |
| 2 | 2026-12-18 15:46 | Claude | Écris la requête SQL SQLite qui donne la somme des couverts réservés un jour donné | **Modifiée.** La requête gardait la bonne condition sur les dates (`date_debut <= :jour AND date_fin >= :jour`) mais additionnait aussi les réservations annulées. J'ai ajouté `statut = 'confirmee'` et `COALESCE(SUM(couverts), 0)`. | N1-22 : 80 + 40 = 120, accepté (avant la modification : refusé à tort). N1-18 et N1-19 corrects. | 93da907 |
| 3 | 2026-12-18 16:08 | Claude | Donne un exemple de saisie qui viole deux règles à la fois et dis laquelle s'affiche | **Modifiée.** Le premier exemple proposé (nom vide et menu inconnu) viole deux fois la même règle, R1. J'ai pris un exemple avec deux règles différentes : du 2026-03-02 au 2026-03-01 viole R2 et R3. | Essai dans la page : c'est « R2 : la date de fin ne peut pas être avant la date de début » qui s'affiche, et aucune ligne n'est ajoutée | bef9224 |
| 4 | 2026-12-18 16:15 | ChatGPT | Comment tester vite un `POST /reserver` sans remplir le formulaire à la main ? | **Gardée.** Une commande `curl -X POST` avec `-d` pour les champs du formulaire. J'ai ajouté `--data-urlencode` pour le champ « client » qui contient des espaces. | Même résultat que dans le navigateur pour N1-04, N1-12 et N1-19 | bef9224 |
| | | | | |


## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la requête du n° 2. Elle comptait les réservations annulées. Le cas N1-22 (80 + 40 = 120) l'a montré tout de suite.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la boucle de R4. Pour chaque jour de la période, j'additionne les couverts des réservations confirmées qui contiennent ce jour, puis je compare à 120.

