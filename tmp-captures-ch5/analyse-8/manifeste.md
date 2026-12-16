# Analyse 8 « Prix du foncier agricole (DVF) » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de données de l'analyse 8 (texte : branche a4-captures). Images en 2×.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a8_cap1_texte_delimite.png | 3. Nettoyer, pas 1-2 | « Menu Couche > Ajouter une couche > Ajouter une couche de texte délimité… » / « Définition de la géométrie : Coordonnées des points, champ X = lon, champ Y = lat » | Gestionnaire des sources de données, onglet Texte Délimité : fichier, délimiteurs personnalisés, point, champ X lon, Champ Y lat, EPSG:4326 - WGS 84, échantillon |
| a8_cap2_filtrer_terre_nue.png | 3, pas 3 | « Clic droit sur la couche > Filtrer… » | Constructeur de requête avec l'expression |
| a8_cap3_table_tri_eur_ha.png | 4, pas 1 | « cliquez sur l'en-tête eur_ha pour trier » | Table triée par eur_ha croissant |
| a8_cap4_statistiques_terre_dominante.png | 4, pas 2 | « Statistiques par catégories : … champ eur_ha, catégorie terre_dominante » | Fenêtre de l'outil remplie (non exécutée) |
| a8_cap5_gradue_points_quantile.png | 5, pas 1 | « Gradué sur eur_ha, 5 classes en Quantile (effectif égal), palette du jaune au rouge » | Symbologie Gradué des points |
| a8_cap6_carte_ventes.png | 5 | fin de l'étape 5 | Ventes en points gradués sur ombrage + altitude |
| a8_cap7_statistiques_par_commune.png | 6, pas 1 | « Statistiques par catégories : … catégorie code_insee » | Fenêtre de l'outil remplie |
| a8_cap8_jointure_dvf.png | 6, pas 2 | « Joignez cette table aux communes (Jointures, code_insee = INSEE_COM, préfixe dvf_) » | Fenêtre « Ajouter une jointure vectorielle » |
| a8_cap9_ensemble_de_regles.png | 7, pas 1 | « Catégorisé par règles, une règle Gradué sur dvf_median avec le filtre "dvf_count" >= 3, et une règle grise » | Symbologie Ensemble de règles : règle « Au moins 3 ventes » affinée en 4 classes + règle ELSE grise |
| a8_cap10_carte_prix_median.png | 7 | fin de l'étape 7 | Communes ≥ 3 ventes colorées par prix médian, autres en gris, points des ventes au-dessus |

Le nombre de ventes restantes après filtre (question du pas 3.4) n'est pas mis en évidence ; la capture de table montre le tri, sans le compteur dans l'image.

## Intitulés QGIS 4.4 qui diffèrent du texte
- « Catégorisé par règles » → le moteur s'appelle **« Ensemble de règles »** ; pour créer les classes dans une règle : bouton **« Affiner les règles sélectionnées » > Ajouter des plages à la règle**.
- « Coordonnées des points » → bouton radio **« point »** ; libellés « champ X », « Champ Y », « SCR de la géométrie ».
- « Délimiteurs personnalisés » → **« délimiteurs personnalisés »** (la case Point-virgule est à cocher dessous ; QGIS détecte le point-virgule si l'on coche « CSV » mais pas toujours).
- **« Statistiques par catégories »** n'est pas traduit dans QGIS 4.4 : « Statistics by categories », paramètre « Field(s) with categories », sortie « Statistics by category » (champ « Champ pour le calcul des statistiques [optionnel] »).
- Mode **« Nombre égal (Quantile) »** pour « Quantile (effectif égal) ».
- Le menu « Ajouter une couche de texte délimité… » ouvre le **Gestionnaire des sources de données**, onglet « Texte Délimité ».
