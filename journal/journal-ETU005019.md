# Journal de travail : ETU005019

- **Nom et prénom** : ANDRIANTSOA Elvino Slash
- **Numéro d'étudiant** : ETU005019
- **Rôle dans le binôme** : A 
- **Dépôt** : https://github.com/elvinoslash57-sys/cantine-s3-Elvino-MinoSoa
- **Binôme** : RAJAONARIVELO Minosoa

## Journal des tâches (T5 à T8)

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18-02-2026 | T5 : R5, R6, R7, calcul du montant dans `src/Prix.php` (responsable : B), montant enregistré et affiché dans le message | À COMPLÉTER | N2-01, N2-02, N2-03, N2-04, N2-05, N2-06, N2-07, N2-08, N2-09 | À COMPLÉTER (relecteur : A) |
| 18-02-2026 | T6 : route `POST /annuler/@id` et R8 dans `src/Annulation.php` (responsable : A) | À COMPLÉTER | N2-10, N2-11, N2-12, N2-13, N2-14, N2-15, N2-16, N2-17, N2-18, N2-19 |  |
| 18-02-2026 | T7 : jeux d'essai du niveau 2 croisés (A teste le code de B, B teste le code de A) et réponses aux 3 questions dans `NOTES.md` | À COMPLÉTER | N2-01 à N2-19 (cochez ceux testés) | |
| 18-02-2026 | T8 : journaux, étiquette `niveau-2`, vérification du dépôt en navigation privée | À COMPLÉTER | aucun | À COMPLÉTER |

## Difficultés rencontrées

- **Problème** : `PDOException: could not find driver` à `php bin/init-db.php`. **Cause** : l'extension SQLite de PHP n'était pas installée. **Solution** : installation de `php-sqlite3` (ou usage du PHP de XAMPP), vérifiée avec `php -m | grep -i sqlite`.

## Apprentissages

- 