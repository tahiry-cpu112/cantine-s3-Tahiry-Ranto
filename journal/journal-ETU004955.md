# Journal de travail : ETU[004955]


- **Nom et prénom** : RAMANANTOANINA Tahirintsoa
- **Numéro d'étudiant** : ETU004955
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/tahiry-cpu112/cantine-s3-Tahiry-Ranto.git
- **Binôme** : ETU004884



## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18/12/2026 | T1 : Création de la route POST /reserver et insertion des réservations | T1 : lecture et enregistrement reservation | N1-01 | B |
| 18/12/2026 | T2 : Validation des saisies R1 et des dates R2 | R1 et R2 : validation des saisies et des dates | N1-R10 - 11 | B|


## Difficultés rencontrées

Les réservations étaient enregistrées malgré le non-respect des règles R3 et R4. Les fonctions existaient dans Disponibilite.php mais elles n'étaient pas appelées dans index.php. La solution était d'importer le fichier et d'appeler les fonctions avant l'insertion.

Une erreur liée à l'écriture de DIR empêchait également le chargement du projet. La correction de cette constante a permis de résoudre le problème.

## Apprentissages

J'ai appris à récupérer les données d'un formulaire avec Flight PHP.

J'ai compris l'importance de respecter l'ordre des validations et de vérifier l'intégration du code de mon binôme.