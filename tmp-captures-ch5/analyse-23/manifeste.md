# Analyse 23 « Enfrichement et occupation du sol » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 23. Images en 2×. Les flux WMS (État-major, photos anciennes) et la numérisation ne sont pas capturés.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a23_cap1_calculatrice_grand_type.png | 3, pas 2 | « Créer dans chaque couche un champ grand_type avec la calculatrice de champs : CASE WHEN … » | Calculatrice sur clc1990, champ texte grand_type, expression CASE |
| a23_cap2_categorise_theme_1850.png | 4, pas 1 | « faire une symbologie catégorisée sur le champ theme » | Catégorisé sur theme |
| a23_cap3_carte_occupation_1850.png | 4, pas 1-2 | après le pas 1 | Couche État-major 1850 sur le relief |
| a23_cap4_intersection_clc1990_clc2018.png | 5, Corine, pas 1 | « Faire une Intersection entre clc1990 et clc2018 » | Fenêtre Intersection remplie |
| a23_cap5_difference_rpg2015_rpg2024.png | 5, RPG, pas 1 | « Vecteur > Outils de géotraitement > Différence : couche en entrée RPG 2015, couche de superposition RPG récent » | Fenêtre Différence remplie |
| a23_cap6_carte_clc1990_grand_type.png | 7 | « avec les mêmes couleurs pour les mêmes types d'occupation » | CLC 1990 en grands types (jaune agricole, vert foncé forêt, vert clair milieux ouverts, gris autre) |

## Écarts avec le texte
- **Fichiers du zip en lecture seule** : tous les fichiers sont stockés en « r-------- » dans le zip. Après décompression sur Mac, la calculatrice refuse d'ajouter un champ (« Cette couche ne permet pas d'ajouter de nouveaux champs… Vous ne pouvez ajouter que des champs virtuels »). La capture 1 a été faite après avoir rendu les fichiers modifiables. **Même problème dans les zips de toutes les analyses (1 à 24).** À corriger dans les zips (ou à expliquer : Lire les informations > Autorisations > Lecture et écriture).
- **occupation_sol_etat_major_1850_zoi** : le champ theme n'a que **2 valeurs** (EM9.1 sur 1 670 entités, EM9.1EM8.1 sur 5). Le fichier ne contient donc que les bois (et 5 polygones mixtes), pas les terres labourables, prés, vignes… L'exercice « deviner à quoi correspond chaque code » et le calcul des surfaces par type en 1850 (6.1) ne marchent pas avec ce fichier : il faut sans doute retélécharger la couche complète.
- Le RPG 2015 a des champs en MAJUSCULES (CODE_GROUP, CODE_CULTU) et le RPG 2024 en minuscules (code_group) : le texte cite CODE_GROUP.
- La couche RPG 2024 du zip s'appelle **rpg_parcelles** (pas rpg_2024) et le RPG 2015 **rpg_2015_parcelles**.
- Pour clc2018, le champ est code_18 : il faut aussi changer « grand_type » et « grand_type_2 » après l'intersection (le texte le dit pour l'intersection, pas pour la création).
- GroupStats (6.1, 6.3, haies) est une extension à installer.
