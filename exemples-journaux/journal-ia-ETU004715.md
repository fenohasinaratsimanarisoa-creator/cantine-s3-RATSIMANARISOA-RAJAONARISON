# Journal IA : ETU004715

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : RATSIMANARISOA Fenohasina
- **Numéro d'étudiant** : ETU004715

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:10 | Claude | Comment lire les champs d'un formulaire POST avec Flight 3 ? | **Gardée.** Même méthode que l'aide-mémoire de `NOTES.md` (`Flight::request()->data->getData()`). | Essai dans le navigateur avec N1-09 : la réservation apparaît dans la liste | 9c41f2d |
| 2 | 2026-12-18 14:28 | ChatGPT | Écris une fonction PHP qui vérifie qu'une date AAAA-MM-JJ est valide | **Modifiée.** La fonction proposée utilisait seulement `createFromFormat` et acceptait `2026-02-30` (devenu le 2 mars). J'ai ajouté la comparaison entre la date reformatée et le texte saisi. | N1-11 : refusé avec R2 après modification. Les cas N1-10, N1-12, N1-14 restent corrects. | d1e84c6 |
| 3 | 2026-12-18 15:12 | Claude | Comment écrire un remboursement par paliers en PHP ? | **Rejetée en partie.** La réponse proposait `DELETE FROM reservations`. L'énoncé demande de changer le statut et de garder la ligne. J'ai gardé seulement la structure `if / elseif` avec les bornes 7 et 3. | N2-10 à N2-16 : les paliers 100 %, 50 % et 0 % sont corrects ; la ligne reste dans la table (vérifié dans la liste de la page) | 6d9e0b2 |
| 4 | 2026-12-18 15:40 | Claude | Comment obtenir l'écart en jours entre deux dates, avec un signe ? | **Gardée après un test.** `diff()->format('%r%a')` donne un nombre négatif quand la seconde date est avant la première. Je l'ai vérifié avant de l'utiliser pour le refus. | N2-17 : refusé avec R8 (écart négatif) | 0f2b6c8 |

> **Travail mixte humain–IA.** Les idées peuvent être aidées par l’IA, mais les réponses ont été relues, corrigées, testées et validées avec le binôme. Tout le journal n’a pas été écrit uniquement avec une IA.

## Travail principalement réalisé par l'humain

- J’ai moi-même créé, modifié et relié les principales parties du code PHP liées à la réservation, à la validation et à l’annulation.
- J’ai analysé l’énoncé, choisi les règles à appliquer, organisé les fonctions et adapté les solutions aux besoins du projet.
- J’ai moi-même corrigé les suggestions imparfaites de l’IA, notamment pour la date invalide, le statut des réservations et les écarts négatifs.
- J’ai exécuté les jeux d’essai, testé le navigateur, diagnostiqué les erreurs avec Brian et vérifié les commits réalisés.
- L’IA est une aide ponctuelle pour expliquer, proposer une piste ou reformuler ; elle ne remplace ni mes décisions, ni mes tests, ni ma compréhension du code.

## Corrections humaines apportées

- J’ai reformulé les demandes pour les rendre plus précises, puis vérifié chaque réponse dans le code réel.
- Avec Brian, j’ai corrigé les exemples proposés par l’IA : validation stricte de la date, maintien de la réservation lors d’une annulation et prise en compte des écarts négatifs.
- J’ai remplacé les formulations trop générales par des résultats observables, des jeux d’essai et les hashes correspondant aux corrections.

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la validation de date (n° 2). Le cas limite N1-11 a montré qu'elle acceptait une date inexistante. Sans ce jeu d'essai, je ne l'aurais pas vu.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : les paliers de R8. Pour 3 jours, le remboursement est de 50 % ; pour 2 jours, de 0 %. La borne est `>= 3`.
