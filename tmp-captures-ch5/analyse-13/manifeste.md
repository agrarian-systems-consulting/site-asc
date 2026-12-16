# Analyse 13 « Qualité de l'eau » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 13 (texte : branche a4-captures). Images en 2×.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a13_cap1_filtrer_nitrates.png | 3, pas 2 | « Filtrer sur les nitrates : clic droit > Filtrer… et saisir "code_parametre" = '1340' » | Constructeur de requête |
| a13_cap2_statistiques_nitrates_commune.png | 3, pas 3 | « Statistiques par catégories : couche filtrée en entrée, champ resultat_numerique, catégorie code_commune » | Fenêtre de l'outil remplie |
| a13_cap3_jointure_stats_communes.png | 5 (eau du robinet), pas 1 | « Joindre la table des statistiques (et non la table brute) à la Zone d'étude … code_commune et INSEE_COM » | Jointure ; préfixe no3_ (proposé, le texte n'en donne pas) |
| a13_cap4_gradue_nitrates_classes.png | 7, pas 1 | « Choisissez des classes qui ont un sens : moins de 10 mg/L, 10 à 25, 25 à 50, plus de 50 » | Gradué sur no3_max, 4 classes saisies à la main |
| a13_cap5_carte_nitrates_max.png | 7, pas 1 | après le pas 1 | Carte du maximum de nitrates par commune |
| a13_cap6_texte_delimite_stations.png | 5 (rivières), pas 1 | « Ajouter rivieres_stations_zoi.csv … champ X longitude, champ Y latitude, SCR EPSG:4326 » | Gestionnaire des sources, Texte Délimité |
| a13_cap7_categorise_sensibilite.png | 5 (zonages), pas 3 | « représentez les captages prioritaires par un symbole selon la colonne sensibilite » | Catégorisé sur sensibilite |
| a13_cap8_carte_captages_prioritaires.png | 5 (zonages), pas 2-3 | « Élargissez ensuite aux Hautes-Alpes et aux départements voisins » | Zone d'étude, stations rivières (cyan), captages prioritaires, aires d'alimentation et zones vulnérables (orange) sur fond OpenStreetMap |

## Écarts avec le texte
- **Valeurs de sensibilite** : le texte annonce « NO3 » et « PEST » ; le fichier contient **NO3, NO3seul, PESTseul, NO3+PEST, Nutriments(2)**. À reformuler (ou regrouper avec une expression).
- **« Statistiques par catégories »** non traduit dans QGIS 4.4 (« Statistics by categories ») ; les champs produits s'appellent count, unique, min, max, range, sum, mean, median, stddev, minority, majority, q1, q3, iqr.
- Gradué : pas de mode « Manuel » ; on tape les bornes en double-cliquant sur chaque classe (Valeurs). Les communes sans analyse ne prennent aucune couleur : j'ai ajouté dessous une copie grise des communes (comme aux analyses 6-7).
- 7.3 « Ajouter le réseau hydrographique (chapitre 2) » : il n'est pas dans le projet de base du chapitre 5.
- Texte délimité : rubrique « délimiteurs personnalisés », bouton « point », « champ X », « Champ Y », « SCR de la géométrie » (mêmes intitulés qu'à l'analyse 8).
