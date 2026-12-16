# Analyse 9 « Cultures et prairies (RPG) » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 9 (texte : branche a4-captures). Images en 2×.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a9_cap1_intersection.png | 3, pas 2 | « Vecteur > Outils de géotraitement > Intersection : couche source RPG_Parcelles, couche de superposition : les communes » | Fenêtre Intersection remplie, sortie rpg_communes.gpkg |
| a9_cap2_calculatrice_ha.png | 3, pas 3 | « nouveau champ ha (décimal) = $area / 10000 » | Calculatrice ; coupée au-dessus de la prévisualisation |
| a9_cap3_calculatrice_famille.png | 3, pas 4 | « Nouveau champ famille (texte), avec l'expression ci-dessous » | Calculatrice avec le CASE … END, type Texte (chaîne de caractères) |
| a9_cap4_categorise_famille.png | 5, pas 1-2 | « Catégorisé sur famille, puis Classer » / couleurs conseillées | Symbologie Catégorisé, 6 familles aux couleurs conseillées |
| a9_cap5_carte_familles.png | 5, pas 3 | fin de l'étape 5 | Parcelles par famille sur ombrage + altitude, limites communales en blanc |
| a9_cap6_statistiques_famille.png | 6, pas 1 | « Statistiques par catégories : couche rpg_communes, champ ha, catégorie famille » | Fenêtre de l'outil remplie (non exécutée : le résultat est la réponse) |
| a9_cap7_statistiques_commune_famille.png | 6, pas 2 | « Recommencez avec deux champs de catégorie, INSEE_COM et famille » | Fenêtre de l'outil, deux champs de catégorie |

L'étape 4 (tableau croisé dans le tableur) n'est pas faite dans QGIS : pas de capture.

## Écarts avec le texte
- **« Ajoutez … les cours d'eau du projet de base »** : le projet de base du chapitre 5 ne contient pas de couche de cours d'eau (couches : Zone d'étude (contour), Communes, Isohyètes, Pluviométrie, Ombrage, Altitude, Fond OpenStreetMap). À corriger dans le texte ou à ajouter au projet.
- **« Statistiques par catégories »** non traduit dans QGIS 4.4 : « Statistics by categories », paramètre « Field(s) with categories » (choix multiple via le bouton …).
- Calculatrice : le type texte s'appelle **« Texte (chaîne de caractères) »** ; « Longueur du nouveau champ » à 0 = sans limite en GeoPackage.
- L'intersection découpe 20 285 parcelles en 20 751 morceaux (parcelles à cheval sur deux communes) : utile si un étudiant s'étonne du nombre.
