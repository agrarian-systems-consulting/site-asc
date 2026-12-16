# Analyse 5 « Géologie et pédologie » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet QGIS de base du chapitre 5 + `Systel2026_Analyse_5_donnees.zip` (données prêtes). Images en 2× (Retina).

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a5_cap1_table_geologie.png | 2. Trouver et télécharger | « Ouvrez la table attributaire de la géologie : repérez la colonne DESCR … et la colonne famille. » | Table attributaire de `geologie` (CARTE, NOTATION, DESCR, famille, surf_ha) |
| a5_cap2_categorise_famille.png | 4. Explorer | « Géologie : Propriétés > Symbologie, Catégorisé, valeur famille, puis Classer. » | Symbologie Catégorisé sur famille, couleurs par famille (alluvions jaune pâle, éboulis beige, calcaires verts, terres noires gris foncé, socle rouge) |
| a5_cap3_carte_geologie.png | 4. Explorer | après l'étape 2 (couleurs proches pour des roches proches) | Carte de la géologie en familles, sans ombrage |
| a5_cap4_ombrage_multiplier.png | 5. Spatialiser | « Propriétés de l'ombrage, Symbologie, rubrique Rendu de la couche : Mode de fusion Multiplier… » | Symbologie de l'ombrage, rubrique « Rendu de couche », Mode de fusion = Multiplier |
| a5_cap5_carte_geologie_ombrage.png | 5. Spatialiser | « Le relief apparaît à travers les couleurs… » | Géologie sous l'ombrage en mode Multiplier, opacité 50 % |
| a5_cap6_statistiques_par_categories.png | 6. Analyser | « Boîte à outils, Statistiques par catégories : couche geologie, champ à calculer surf_ha, catégorie famille. » | Fenêtre de l'algorithme remplie |
| a5_cap7_calculatrice_part.png | 6. Analyser | « Ouvrez la table obtenue, ajoutez un champ part : "sum" / sum("sum") * 100 » | Calculatrice de champ sur la table « Statistiques par catégorie », nouveau champ part (Nombre décimal) ; image coupée au-dessus de la prévisualisation pour ne pas montrer de résultat |
| a5_cap8_carte_sols.png | 4 / 7 | « Sols : Catégorisé sur nom_sol_dominant. » ou « deux cartes côte à côte » | Carte des sols dominants (catégorisé) sous l'ombrage |

Pas de capture de la table des résultats (sum, part) : elle donnerait directement la réponse « quelle famille domine ».

## Intitulés QGIS 4.4 qui diffèrent du texte
- « Statistiques par catégories » : dans QGIS 4.4 FR l'algorithme n'est pas traduit : **« Statistics by categories »** (boîte à outils et fenêtre). Paramètres : « Couche source », « Champ pour le calcul des statistiques [optionnel] », **« Field(s) with categories »** (anglais), sortie « Statistics by category » / « [Créer une couche temporaire] ». La couche créée s'appelle « Statistiques par catégorie ».
- Ombrage (raster) : la rubrique s'appelle **« Rendu de couche »** (pas « Rendu de la couche ») et contient « Mode de fusion » (= « Multiplier »), mais **pas l'opacité** : pour un raster, l'opacité est dans l'onglet **« Transparence »** (« Opacité globale »).
- Catégorisé : « Valeur », « Palette de couleur », boutons « Classer », « Supprimer Tout », « Supprimer inutilisés » : conformes.
