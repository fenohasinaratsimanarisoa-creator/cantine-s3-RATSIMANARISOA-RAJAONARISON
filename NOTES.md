# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RATSIMANARISOA Fenohasina | ETU004715 | fenohasinaratsimanarisoa-creator |
| Étudiant B | RAJAONARISON Fanomezana Brian | ETU004877 | fanomezanabrian-collab |

Adresse du dépôt public : https://github.com/fenohasinaratsimanarisoa-creator/cantine-s3-Fenohasina-Brian 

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

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés ou désactivés; ils dépendent aussi du navigateur et ne sont pas une règle de sécurité côté serveur. PHP doit donc valider toute saisie avant l'insertion.
2. Dans `disponibilite()`, la requête ajoute `WHERE statut = 'confirmee'`, donc les réservations annulées sont exclues du calcul. Si cette règle était oubliée, Mme Hanta pourrait perdre des places disponibles et se voir proposer un refus injustifié sur les jours concernés.
3. L'ordre fixe garantit qu'une même saisie donne toujours le même premier refus. Par exemple, un nom vide avec une date inexistante viole R1 et R2: R1 s'affiche en premier.

### Niveau 2

1. Les nombres à virgule flottante représentent certaines décimales de manière approchée. En PHP, `0.1 + 0.2 == 0.3` vaut `false`, donc une comparaison ou un calcul financier peut produire une erreur. Les Ariary sont conservés en entiers et les divisions en `intdiv` évitent ces écarts.
2. Marquer une réservation `annulee` conserve son historique: on garde son montant initial, ses dates, son client et son menu, ainsi que la date d'annulation et le remboursement. Une suppression ferait perdre ces informations comptables et de suivi.
3. Passer la date du jour permet de rejouer exactement les mêmes jeux d'essai quel que soit le jour réel de l'ordinateur. Elle rend aussi les tests reproductibles et permet de vérifier séparément les limites de remboursement sans attendre que la date change.
