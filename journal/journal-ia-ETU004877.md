# Journal IA : ETU004877

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAJAONARISON Fanomezana Brian 
- **Numéro d'étudiant** : ETU004877

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | GitHub Copilot | Implémenter les règles R3/R4, les tests ciblés et les réponses niveau 1 | Modifiée: validation de la syntaxe puis tests séparés des limites R3/R4 | `php -l` sur les fichiers modifiés; tests PDO SQLite J+1/J+2 et 110+10/110+11 | 2adbec7 |
| 2 | 2026-12-18 | GitHub Copilot | Rédiger les réponses niveau 1 et journaliser les tests T4 | Modifiée: vérifications ciblées conservées sans prétendre que les 24 cas ont été testés dans le navigateur | `git diff --check` et validation VS Code des fichiers Markdown | dc912d9 |
| 3 | 2026-12-18 | GitHub Copilot | Préparer les réponses niveau 2 et journaliser les tests T7 | Modifiée: seuls les cas vérifiés sont enregistrés; les résultats N2-10 à N2-19 ont été exécutés avec SQLite mémoire | PHP XAMPP, SQLite mémoire, vérification des montants R8 et de `0.1 + 0.2 == 0.3` | À compléter après commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : aucune réponse incorrecte n'a été conservée sans vérification; les limites R3/R4 ont été contrôlées séparément.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R3 calcule l'écart entre la date du jour et le début; R4 parcourt chaque jour demandé et somme uniquement les réservations confirmées qui contiennent ce jour.
