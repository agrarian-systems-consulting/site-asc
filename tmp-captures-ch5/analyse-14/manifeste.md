# Analyse 14 « Santé animale (FCO, MHE, DNC) » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 14. Images en 2×. Les étapes tableur (Excel) et IA (extraction du PDF) ne se font pas dans QGIS : pas de capture.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a14_cap1_filtrer_departements.png | 3 (tableau des communes), pas 2 | « Filtrer sur le département de la zone (05, et 38 …) » | Variante QGIS : le .xlsx ouvert directement dans QGIS, filtré par Filtrer… sur "Numéro de Département" IN (5, 38) |
| a14_cap2_table_mhe_05_38.png | 3, pas 2 | idem | Table filtrée : la colonne insee garde son zéro (05024) quand on ouvre le .xlsx dans QGIS |
| a14_cap3_jointure_mhe.png | 5, pas 1 | « Dans QGIS, joindre ce CSV à la couche Zone d'étude (Propriétés > Jointures) » | Jointure insee = INSEE_COM, préfixe mhe_, champs de dates |
| a14_cap4_jointure_ra2020_cheptel.png | 6, pas 1 | « Charger les données du recensement agricole 2020 par commune : nombre de brebis, de vaches allaitantes et laitières » | Jointure du RA 2020, seuls brebis20, vaclait20, vacnourrices20 cochés |
| a14_cap5_selection_par_expression.png | 6, pas 2 | « sélectionner les communes de la zone réglementée (sélection par expression sur la colonne jointe) » | Fenêtre « Sélectionner par expression » avec "mhe_Date de bascule en ZI" IS NOT NULL |
| a14_cap6_carte_departements_zone.png | 5, pas 2 | « Chargez aussi la couche des départements : la zone réglementée concerne-t-elle notre zone d'étude ? » | Départements PACA et voisins (étiquetés) + zone d'étude sur fond OpenStreetMap |

## Écarts avec le texte
- **Le zéro n'est pas perdu dans QGIS** : ouvert directement dans QGIS (glisser le .xlsx), la colonne insee est lue en texte avec son zéro (« 05024 »). Le problème n'existe que dans Excel. On peut donc sauter l'étape =TEXTE(A2;"00000") si on passe par QGIS, ou la garder pour montrer le piège Excel.
- Dans le fichier d'octobre 2026, seules 3 communes des Hautes-Alpes (Rosans, Saint-André-de-Rosans, Valdoule) et des communes d'Isère de la vallée du Rhône sont en zone réglementée : aucune n'est voisine du Valgaudemar (le texte suggère d'ajouter le 38 pour les « communes voisines du Valgaudemar »).
- Couche des départements : le code est dans **code_insee** (et non « code du département ») ; la jointure du tableau extrait par l'IA n'a pas été rejouée (le tableau dépend de chaque étudiant).
- Statistiques sur la sélection : clic droit sur l'en-tête de colonne n'existe pas dans la table ; utiliser le **panneau Statistiques** (Vue > Panneaux > Statistiques) avec « Entités sélectionnées uniquement ».
