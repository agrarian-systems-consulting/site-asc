# Analyse 22 « Élevage et altitude » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 22. Images en 2×. Les étapes tableur (4) et DataPlotly (6.2 à 6.4) ne sont pas capturées : DataPlotly est une extension qui n'est pas installée dans un QGIS neuf.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a22_cap1_statistiques_de_zone.png | 5, pas 2 | « lancer Statistiques de zone … Préfixe : alt_. Statistiques : Moyenne, Minimum, Maximum » | Fenêtre de l'outil remplie, couche raster mnt25_zoi_l93 |
| a22_cap2_carte_altitude_moyenne.png | 5, pas 3 | « Faites une carte graduée de l'altitude moyenne » | Gradué alt_mean (Jenks, 5 classes) sur le relief |
| a22_cap3_texte_delimite_pas_de_geometrie.png | 5, pas 5 | « délimiteur Point-virgule, Pas de géométrie … le type Texte (chaîne de caractères) au-dessus de la colonne du code INSEE » | Gestionnaire des sources, « Pas de géométrie (juste la table) », code_insee en Texte |
| a22_cap4_jointure_ra2020.png | 5, pas 5 | « Joindre ra2020_indicateurs_communes_zoi.csv à la Zone d'étude (champ code_insee des deux côtés) » | Jointure, préfixe ra_, champs de cheptel et otefdd20_lib cochés |
| a22_cap5_calculatrice_densite_brebis.png | 6, pas 1 | « la densité de chaque cheptel (brebis par km²…) » | Calculatrice : brebis_km2 = "ra_brebis20" / ($area / 1000000) ; coupée au-dessus de la prévisualisation |
| a22_cap6_categorise_orientation.png | 7, pas 1 | « Faire une carte de l'orientation dominante (catégorisée) » | Catégorisé sur ra_otefdd20_lib |
| a22_cap7_carte_orientation_dominante.png | 7, pas 1 | après le pas 1 | Orientation dominante des communes sur fond de relief |

## Écarts avec le texte
- **Statistiques de zone** : intitulés exacts en 4.4 : « Couche source », « Couche raster », « Bande raster », « Préfixe de la colonne en sortie », « Statistiques à calculer » ; la couche produite s'appelle **« Statistiques de zones »** (avec un s). Elle est nouvelle : la jointure et la carte se font sur elle, pas sur la Zone d'étude d'origine.
- Avec le **.csvt** fourni dans le zip, code_insee est déjà en « Texte (chaîne de caractères) » : le réglage dans Échantillon de données n'est nécessaire que pour le CSV téléchargé sans .csvt.
- Le texte renvoie à « l'analyse 16 » pour ce réglage : l'analyse 16 a-t-elle bien ce passage ? (à vérifier).
- **DataPlotly** : à installer (Extensions > Installer/Gérer les extensions), sinon les pas 6.2 à 6.5 ne marchent pas ; Box Plot et Scatter Plot gardent leurs noms anglais.
- Pas 7.1 : 5 orientations seulement dans la zone (Autres herbivores, Bovins mixte, Granivores mixtes, Ovins et caprins, Polyculture-polyélevage).
