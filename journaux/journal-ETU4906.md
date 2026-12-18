# Journal de travail : ETU4906

- **Nom et prénom** : Rasoamanana Toavinirina Harivel
- **Numéro d'étudiant** : ETU4906
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Toavina-007/cantine-s3-Toavina-Jedidia.git
- **Binôme** : Rakotomalala Jedidia 

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:20 | T1 : route `POST /reserver`, enregistrement avec montant 0, message de succès | 4d2a7b1 | N1-09, N1-17 (la réservation acceptée apparaît dans la liste, avec montant 0 et statut confirmee) | Relu par B : la date du jour est bien lue dans le champ `date_jour`, aucune lecture de l'horloge du serveur |
| 2026-12-18 15:30 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée), fichier `src/Validation.php` | 042b60c5 | N1-01 à N1-14 | Relu par B : il a testé N1-11 (`2026-02-30`) et N1-13 (6 jours), refusés avec R2 ; aucun message sans le numéro de la règle |
| 2026-12-18 16:00 | T4 : jeux d'essai du niveau 1 sur le code de B (R3 et R4), réponses aux questions de réflexion du niveau 1 dans `NOTES.md`, étiquette `niveau-1` | bef9224 | N1-15 à N1-24 : tout réussi ; N1-01 à N1-24 rejoués une dernière fois, les 24 cas réussis | Relu par B, qui a refait N1-01 à N1-14 sur mon code (voir son journal). Étiquette `niveau-1` posée sur ce commit et poussée |
| 2026-12-18 17:10 | T6 : route `POST /annuler/@id` et R8 (trois paliers, statut, refus), fichier `src/Annulation.php` | e47a1d9 | N2-10 à N2-19 ; N1-01 à N1-24 et N2-01 à N2-09 rejoués : aucune régression | Relu par B, qui a testé N2-17 (réservation déjà commencée) et N2-18 (déjà annulée) : refusées avec R8, la ligne n'est pas modifiée |
| 2026-12-18 17:30 | T7 : jeux d'essai du niveau 2 sur le code de B (R5, R6, R7), réponses aux questions de réflexion du niveau 2 dans `NOTES.md` | b94c3e0 | N2-01 à N2-09 : tout réussi ; les 43 cas (N1 et N2) rejoués une dernière fois | Relu par B, qui a refait N2-10 à N2-19 sur mon code (voir son journal) : tout réussi |
| 2026-12-18 17:50 | T8 : journaux, réponses dans `NOTES.md`, étiquette `niveau-2`, vérification du dépôt en ligne | 3c8e5a0 | Les 43 cas relus une dernière fois : tous réussis | Dépôt vérifié en navigation privée avec B : étiquettes `niveau-1` et `niveau-2`, dossier `journal/` et les deux journaux de chacun visibles |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
