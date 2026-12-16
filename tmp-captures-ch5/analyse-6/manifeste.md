# Analyse 6 « Agriculture biologique » – captures QGIS 4.4 (16/12/2026)

Texte suivi : nouvelle version de la page (branche a4-captures de site-asc). Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet QGIS de base du chapitre 5 + zip de données de l'analyse 6 (CSV chargés avec leurs .csvt). Images en 2×.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a6_cap1_filtrer_annee_2025.png | 5. Spatialiser, pas 2 | « Clic droit sur agencebio_sau_2008-2025_zone > Filtrer… : "annee" = 2025 » | Constructeur de requête avec l'expression "annee" = 2025 |
| a6_cap2_jointure_bio.png | 5, pas 3 | « Jointures : couche agencebio_sau_2008-2025_zone, champ de jointure codeinseecommune, champ cible INSEE_COM, préfixe bio_ » | Fenêtre « Ajouter une jointure vectorielle » remplie |
| a6_cap3_jointure_ra_sau20.png | 5, pas 4 | « Deuxième jointure : ra2020_indicateurs_communes_zoi, champ code_insee… seulement sau20, préfixe ra_ » | Jointure avec « Champs joints » coché, seul sau20 coché, préfixe ra_ |
| a6_cap4_calculatrice_part_bio.png | 6. Analyser, pas 1 | « Calculatrice de champs des communes : nouveau champ part_bio, nombre décimal » | Calculatrice avec l'expression if("bio_surfbio" = 'NC', NULL, …) ; image coupée au-dessus de la prévisualisation |
| a6_cap5_calculatrice_nb_exp.png | 6, pas 3 | « créez aussi nb_exp, nombre entier, avec to_int("bio_nb_exp") » | Calculatrice, type Entier (32bit) |
| a6_cap6_gradue_part_bio.png | 7. Mettre en forme, pas 1 | « Communes : Gradué sur part_bio, palette de verts » | Symbologie Gradué, 5 classes (Jenks), palette Greens |
| a6_cap7_remplissage_centroide.png | 7, pas 2 | « changez le Type de couche de symbole pour Remplissage par centroïde » | Couche dupliquée, Symbole unique, couche de symbole « Remplissage de centroïde » sélectionnée |
| a6_cap8_carte_part_bio_cercles.png | 7, fin | après le pas 3 (cercles dimensionnés par nb_exp) | Carte : part de la SAU en bio (verts), communes sans valeur en gris clair, cercles verts proportionnels au nombre d'exploitations bio |

## Intitulés QGIS 4.4 qui diffèrent du texte
- « Filtrer… » ouvre une fenêtre intitulée **« Constructeur de requête »** (en-tête « Ajustement du filtre du fournisseur sur … ») ; boutons « Tester », « Effacer », « Échantillon », « Tout ».
- « Remplissage par centroïde » → **« Remplissage de centroïde »** ; « Type de couche de symbole » → la liste s'appelle **« Type de symbole »**.
- Jointure : la case pour ne garder que sau20 s'appelle **« Champs joints »** ; le préfixe : « Personnaliser le préfixe du nom du champ ».
- Calculatrice : type **« Entier (32bit) »** pour « nombre entier », **« Nombre décimal (réel) »** pour « nombre décimal ».
- « mettez les communes sans valeur en gris clair » : Gradué n'a pas de réglage pour les valeurs vides (elles ne sont pas dessinées). J'ai mis sous la couche une 2e couche des communes en gris clair (#e4e4e4) : à préciser dans le texte, comme à l'analyse 4.
- Cercles : le marqueur est dimensionné par le bouton de propriété à droite de « Taille » > « Assistant… » (capture non faite de l'assistant lui-même).
