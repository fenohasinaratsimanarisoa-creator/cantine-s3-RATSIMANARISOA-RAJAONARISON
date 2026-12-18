# Journal IA : ETU004877

> **Exemple fictif.**

- **Nom et prénom** : RAJAONARISON Fanomezana Brian
- **Numéro d'étudiant** : ETU004877

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:18 | Claude | Explique `SUM` et `COALESCE` en SQLite avec un exemple | **Gardée.** Explication claire. J'ai écrit moi-même la requête sur ma table `reservations`. | Essai de la requête dans le navigateur avec le cas N1-19 : le jour du 2026-03-11 donne 110 couverts | 5fa09c3 |
| 2 | 2026-12-18 14:44 | Claude | Que signifient les lignes `<<<<<<<` et `=======` dans un fichier après `git pull` ? | **Gardée.** Explication du contenu de chaque côté du conflit. J'ai résolu le conflit moi-même avec Fenohasina dans `public/index.php`. | Page rechargée après la résolution : formulaire et liste visibles | 71d3e8a |
| 3 | 2026-12-18 15:22 | ChatGPT | Écris le calcul de 10 % et l'arrondi à la centaine supérieure en PHP, avec des entiers | **Modifiée.** La réponse utilisait `intdiv($montant, 100) * 100`, qui arrondit vers le **bas** (4 950 devient 4 900). J'ai changé en `intdiv($montant + 99, 100) * 100`. La partie sur le pourcentage avec `intdiv` est restée. | N2-05 : montant attendu 5 000 Ar. Avant : 4 900 Ar. Après : 5 000 Ar. N2-08 et N2-09 aussi corrects. | a47c3e9 |

> **Travail mixte humain–IA.** Les idées peuvent être aidées par l’IA, mais les réponses ont été relues, corrigées, testées et validées avec le binôme. Tout le journal n’a pas été écrit uniquement avec une IA.

## Travail principalement réalisé par l'humain

- J’ai moi-même écrit et modifié les principales parties du code PHP liées aux disponibilités, aux montants, aux requêtes SQLite et aux corrections.
- J’ai étudié l’énoncé, identifié les règles de calcul, choisi l’ordre des opérations et intégré les solutions dans l’application.
- J’ai moi-même corrigé les erreurs proposées par l’IA, notamment l’arrondi vers le bas et la résolution du conflit Git.
- J’ai lancé les jeux d’essai, analysé les résultats, corrigé les défauts avec Fenohasina et vérifié chaque version dans le dépôt.
- L’IA a été utilisée comme outil d’aide ponctuel : toutes les propositions ont été examinées, comprises, modifiées si nécessaire et testées avant utilisation.

## Corrections humaines apportées

- J’ai reformulé les demandes et vérifié les explications proposées avant de les utiliser dans le code.
- Avec Fenohasina, j’ai corrigé les propositions incomplètes de l’IA : arrondi vers le haut à la centaine supérieure et résolution du conflit Git.
- J’ai ajouté les preuves de vérification, les jeux d’essai concernés et les erreurs retrouvées lors des tests, plutôt que de conserver une simple suggestion de l’IA.

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'arrondi (n° 3). L'IA a donné un arrondi vers le bas. Le cas N2-05, avec sa valeur de 5 000 Ar, l'a montré tout de suite.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la boucle de R4. Pour chaque jour de la période, j'additionne les couverts des réservations confirmées qui contiennent ce jour, puis je compare à 120.
