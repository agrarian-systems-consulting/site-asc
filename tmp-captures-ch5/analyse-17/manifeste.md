# Analyse 17 « Irrigation et restrictions d'eau » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 17. Images en 2×. L'étape 4 (graphiques dans le tableur) n'est pas faite dans QGIS.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a17_cap1_texte_delimite_bnpe.png | 3, pas 1 | « Charger bnpe_chroniques_irrigation_05.csv comme couche de texte délimité … champ X longitude, champ Y latitude, SCR EPSG:4326 » | Gestionnaire des sources, Texte Délimité |
| a17_cap2_filtrer_annee_bnpe.png | 3, pas 2 | « clic droit > Filtrer… et saisir "annee" = 2022 » | Constructeur de requête |
| a17_cap3_filtrer_restrictions.png | 3, pas 3 | « Filtrez-le sur une année sèche … "ressource" = 'SUP' AND "niveau" IN ('alerte_renforcee', 'crise') » | Constructeur de requête sur le fichier des jours de restriction, les trois conditions réunies |
| a17_cap4_statistiques_jours_commune.png | 3, pas 3 | « avec Statistiques par catégories (champ nb_jours, catégorie code_insee) » | Fenêtre de l'outil remplie |
| a17_cap5_jointure_ouvrages.png | 5, pas 1 | « joindre les fichiers bnpe_ouvrages (colonne libelle_type_milieu) sur le champ code_ouvrage » | Jointure sur la couche des prélèvements, seul libelle_type_milieu coché, préfixe ouv_ |
| a17_cap6_categorise_type_milieu.png | 5, pas 1 + 7, pas 1 | « colorer les symboles selon le type de milieu » / « symboles proportionnels au volume » | Catégorisé sur ouv_libelle_type_milieu (Surface continental / Souterrain), taille définie par une expression sur volume |
| a17_cap7_jointure_jours_communes.png | 5, pas 2 | « Joindre le résultat à la Zone d'étude » | Jointure de la table des statistiques sur code_insee = INSEE_COM, préfixe restr_, champ sum |
| a17_cap8_carte_prelevements_restrictions.png | 7 | fin de l'étape 7 | Jours de restriction 2022 (alerte renforcée + crise, eaux superficielles) par commune en aplats, prélèvements 2022 en cercles bleus (rivière) et orange (nappe) |

## Écarts avec le texte
- **Ordre des pas** : le pas 3.3 filtre le fichier des restrictions, qui n'est chargé qu'au pas 4.3 (« Chargez-le dans QGIS »). Déplacer le chargement avant le pas 3.3.
- **"annee" n'a pas le même type dans les deux fichiers** : entier dans bnpe (filtre "annee" = 2022) mais **texte** dans vigieau (filtre "annee" = '2022', avec apostrophes). Le texte le fait bien, mais sans le dire : à signaler, c'est une source d'erreur.
- Type de milieu : les valeurs sont **« Surface continental »** et **« Souterrain »** (et non rivière / nappe).
- Le fichier bnpe couvre tout le département : beaucoup de points tombent hors de la zone ; on peut filtrer sur code_commune_insee ou faire une sélection par localisation.
- Pas 7.1 « symboles proportionnels » + couleur par milieu : il faut Catégorisé puis taille « Défini par les données » (Assistant…), comme à l'analyse 7 ; Gradué > Taille ne permet qu'une couleur.
- Communes sans aucun jour de restriction : pas de valeur après jointure, donc pas de couleur en Gradué ; j'ai mis une copie grise des communes dessous.
