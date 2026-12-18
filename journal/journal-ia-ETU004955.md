# Journal IA : ETU[numéro]

- **Nom et prénom** : RAMANANTOANINA Tahirintsoa
- **Numéro d'étudiant** :ETU004955


## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 | ChatGPT | Générer le code de la route POST /reserver | modifiée | Test effectué | hash T1 |
| 2 | 18/12/2026 | ChatGPT | Générer les contrôles R1 et R2 | modifiée | Tests effectués | hash T2 |
| 3 | 18/12/2026 | ChatGPT | Identifier pourquoi les réservations incorrectes étaient acceptées | Gardée pour identifier les appels manquants | Lecture du code de Disponibilite.php et de index.php | hash correction |
| 4 | 18/12/2026 | ChatGPT | Résoudre l'erreur Undefined constant DIR | Gardée, correction de DIR | Vérification de l'affichage du site | hash correction |

## Bilan personnel

Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :

  Le premier code proposé pour la réservation ne contenait
  pas encore les contrôles R3 et R4, conformément au
  périmètre de T1. Lors de l'intégration du travail
  de B, les tests ont montré que la présence des fonctions
  dans un autre fichier ne suffisait pas.
  Il fallait également les appeler avant l'insertion.

Une partie de mon code que je sais expliquer sans l'aide de l'IA :
Sur la vérification des dates.


