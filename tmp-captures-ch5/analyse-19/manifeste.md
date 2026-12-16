# Analyse 19 « Espaces naturels et agriculture » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 19 (méthode 1 : espaces_proteges_zoi_2026.gpkg). Images en 2×.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a19_cap1_fusionner_couches_natura2000.png | 3, pas 2 | « Vecteur > Outils de gestion de données > Fusionner des couches vecteur » | Fenêtre de l'outil, les deux couches Natura 2000 en entrée |
| a19_cap2_regrouper_natura2000.png | 3, pas 2 | « puis Vecteur > Outils de géotraitement > Regrouper (Dissolve) » | Fenêtre Regrouper sur la couche fusionnée |
| a19_cap3_intersection_rpg_natura2000.png | 5, pas 1 | « Intersection, avec le RPG en entrée et la couche Natura 2000 regroupée en superposition » | Fenêtre Intersection remplie |
| a19_cap4_calculatrice_surf_ha.png | 6, pas 1 | « créer surf_ha avec $area / 10000 » | Calculatrice ; coupée au-dessus de la prévisualisation |
| a19_cap5_pnr_pas_de_remplissage.png | 7, pas 2 | « Remplissage simple, Style de remplissage : Pas de remplissage » | Symbologie du PNR, contour épais violet |
| a19_cap6_natura2000_hachures.png | 7, pas 3 | « utilisez des hachures … (Style de remplissage : hachures diagonales) » | Symbole Natura 2000 : couche « Motif de lignes » à 45° + contour |
| a19_cap7_carte_zonages.png | 7, pas 1-3 | fin de l'étape 7 | Zonages superposés du plus large (PNR, ZNIEFF 2) au plus petit (réserves, arrêtés de biotope), Natura 2000 hachuré (Habitats en bleu, Oiseaux en rouge) |

## Écarts avec le texte
- **Hachures** : dans « Remplissage simple », Style de remplissage propose bien « Hachures diagonales » (/ ou \\), mais l'épaisseur et l'espacement ne se règlent pas. Pour des hachures lisibles à deux couleurs, il vaut mieux changer le Type de symbole en **« Motif de lignes »** (rotation, espacement) comme sur la capture. Les deux marchent ; à préciser dans le texte.
- Le fichier contient **reserves_naturelles_nationales** et **reserves_biologiques** (ONF), pas une couche « réserves naturelles » unique.
- La couche **parc_national_coeur** contient 2 entités (cœur et aire d'adhésion) : il faut les distinguer par le nom pour ne pas tout colorer comme le cœur.
- **GroupStats** (6.2) est une extension à installer ; dans QGIS de base, « Statistics by categories » (champ surf_ha, catégorie code_group) donne la même somme.
- Le RPG du zip est déjà découpé sur la zone : le pas 3.1 « découpé sur la zone d'étude » n'a rien à faire.
