# Journal de travail : ETU<005055>

> À renommer `journal-ETU<numéro réel>.md` après avoir renseigné le numéro.

- **Nom et prénom** : RAJAONARIVELO Minosoa
- **Numéro d'étudiant** : ETU005055
- **Rôle dans le binôme** : B
- **Dépôt** : 
- **Binôme** : Elvino Slash ETU005019

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|

| 18-12-2026 |T1 : création de la route POST /reserver et enregistrement des réservations |Cas de réservation valide et invalide
|Le binôme A a vérifié les messages de succès et d'erreur
| 18-12-2026 |T2 : validation R1 et R2 (nom, menu, couverts, dates et durée)|N1-01 à N1-14
|Le binôme A a vérifié les conditions de validation et signalé les erreurs.
| 18-12-2026 | T3 : Développement du contrôle du délai minimum de réservation (R3) et de la disponibilité des couverts (R4). | À compléter | N1-15 à N1-24 | Relu par mon binôme : à compléter avec ses remarques réelles. |
| À compléter | T4 : Vérification du niveau 1. Test des validations R1 et R2 développées par le membre A. | À compléter | N1-01 à N1-14 | J'ai vérifié les résultats obtenus et signalé les éventuelles erreurs à mon binôme. |


## Difficultés rencontrées
Calcul de disponibilité (R4). Il fallait vérifier que le nombre total de couverts réservés ne dépasse pas la capacité autorisée de 120 couverts par jour. La difficulté était de prendre en compte toutes les réservations qui se chevauchent sur une période. La solution consiste à vérifier chaque journée de la période demandée et à compter uniquement les réservations confirmées.

Gestion des réservations annulées. Une réservation annulée ne doit plus être prise en compte dans le calcul de disponibilité. Il faut donc filtrer les réservations selon leur statut pour éviter de refuser inutilement une nouvelle demande.

Calcul du montant (R5, R6 et R7). Le calcul doit prendre en compte le prix du menu, le nombre de couverts et le nombre de jours. Il faut ensuite appliquer la majoration ou la réduction selon les conditions du sujet et effectuer l'arrondi à la centaine d'Ariary.

Tests des fonctionnalités. Certains résultats dépendent de la date du jour saisie dans le formulaire. Il faut utiliser la date de référence des jeux d'essai pour obtenir les résultats attendus.

## Apprentissages
Ce TP m'a permis de mieux comprendre la validation des données côté serveur et la gestion des réservations dans une base de données SQLite.

J'ai appris à calculer la disponibilité d'une ressource sur plusieurs jours, à manipuler les dates en PHP et à effectuer des calculs financiers avec des nombres entiers pour éviter les erreurs liées aux nombres décimaux.

J'ai également compris l'importance des tests unitaires et de la relecture croisée dans un travail en binôme, ainsi que l'utilisation de Git pour suivre les modifications du projet.







