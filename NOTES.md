# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | À compléter | ETU<numéro> | À compléter |
| Étudiant B | À compléter | ETU<numéro> | À compléter |

Adresse du dépôt public : À compléter après création du dépôt. 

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

- Les routes et les règles R1 à R8 ainsi que le bonus B1 sont dans `public/index.php`.
- `afficherPage()` recharge les réservations et les menus après chaque action.
- `dateValide()` vérifie le format et l'existence réelle des dates sans consulter l'horloge.
- `calculerMontant()` applique les étapes R5, R6 et R7 dans l'ordre demandé, uniquement avec des entiers.
- Les requêtes SQL qui reçoivent des valeurs utilisent `prepare()` et `execute()`.
- R4 ne compte que les réservations dont le statut est `confirmee`. B1 est vérifiée après R4.
- Les journaux contiennent des champs à compléter : les noms, numéros d'étudiant, relectures, tests réellement effectués et hashes doivent être renseignés par le binôme.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur améliorent le confort, mais ils peuvent être contournés ou désactivés et une requête peut être envoyée directement. Le serveur doit donc vérifier lui-même toutes les valeurs avant l'enregistrement.
2. La règle est appliquée dans la requête de disponibilité R4 avec `WHERE statut = 'confirmee'`. Si on oubliait cette condition, les réservations annulées seraient encore comptées et Mme Hanta verrait de fausses indisponibilités : le site pourrait refuser des demandes alors que des places sont libres.
3. Un nom vide avec une date impossible viole R1 et R2. Comme R1 est vérifiée avant R2, le message affiché est celui de R1. L'ordre fixe rend le résultat prévisible et évite d'afficher plusieurs erreurs à la fois.

### Niveau 2

1. Les nombres à virgule sont représentés en binaire avec une précision limitée. En PHP, `0.1 + 0.2 == 0.3` donne `false` à cause de cette approximation. Les entiers en Ariary évitent ces erreurs de précision pour les montants et les remboursements.
2. On conserve la ligne pour garder l'historique. Une suppression ferait notamment perdre la date de réservation d'origine et les informations d'annulation (date d'annulation et remboursement). Elle ferait aussi disparaître la trace du client et de la réservation.
3. Passer la date du jour en paramètre rend les tests reproductibles, quelle que soit la date réelle du serveur. Cela permet aussi de tester précisément les limites (2, 3, 6 ou 7 jours) sans devoir attendre une date particulière.
