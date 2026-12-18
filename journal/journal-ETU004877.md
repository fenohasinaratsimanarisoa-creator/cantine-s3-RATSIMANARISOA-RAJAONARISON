# Journal de travail : ETU004877

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAJAONARISON Fanomezana Brian 
- **Numéro d'étudiant** : ETU004877
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/fenohasinaratsimanarisoa-creator/cantine-s3-Fenohasina-Brian 
- **Binôme** : RATSIMANARISOA Fenohasina (ETU004715) 

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : délai R3 et disponibilité R4 | 2adbec7 | Vérifications ciblées R3 J+1/J+2 et R4 110+10/110+11 | Fenohasina doit relire le code T3 |
| 2026-12-18 | T4 : tests niveau 1 et réponses | dc912d9 | N1-16, N1-17, N1-18, N1-19 | Fenohasina vérifie le code R1/R2; Brian vérifie R3/R4 |
| 2026-12-18 | T5 : calcul du montant R5 R6 R7 | a260617 | N2-01 à N2-09 | Brian vérifie les montants attendus |
| 2026-12-18 | T6 : annulation R8 | db27057, 179bc63 | N2-10 à N2-19 | Fenohasina doit relire la route d'annulation |
| 2026-12-18 | T7 : tests niveau 2 et réponses | À compléter après commit | N2-01 à N2-19 | Relecture croisée Brian/Fenohasina |

## Difficultés rencontrées

PHP 8.3 disponible au système ne charge pas l'extension SQLite, et PHP XAMPP fournit SQLite mais reste en PHP 7.3. Les tests R3/R4 ont donc été exécutés directement avec PDO SQLite en isolant les règles, sans modifier le schéma ni les données de démonstration.

## Apprentissages

Les règles R3 et R4 doivent être appliquées après R1/R2. Pour R4, chaque jour de la période est parcouru et les seules réservations confirmées dont les bornes contiennent ce jour sont additionnées.
