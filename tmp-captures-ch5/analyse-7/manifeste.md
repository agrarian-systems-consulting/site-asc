# Analyse 7 « Aides PAC » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet QGIS de base du chapitre 5 + zip de données de l'analyse 7. Images en 2×.

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a7_cap1_filtrer_annee_2025.png | 3. Nettoyer, pas 2 | « Clic droit sur pac_communes_zoi > Filtrer…, puis saisissez : "annee" = 2025 » | Constructeur de requête rempli |
| a7_cap2_table_pac_2025.png | 3, pas 3 | « Ouvrez la table attributaire : il reste une ligne par commune. » | Table filtrée, 30 lignes (titre : « Total des entités: 30 ») |
| a7_cap3_jointure_pac.png | 5. Spatialiser, pas 1 | « couche à joindre pac_communes_zoi, champ de jointure code_insee, champ cible INSEE_COM, préfixe pac_ » | Fenêtre « Ajouter une jointure vectorielle » |
| a7_cap4_jointure_ra_sau20.png | 5, pas 2 | « en ne cochant que sau20 dans Champs joints, préfixe ra_ » | Jointure, seul sau20 coché |
| a7_cap5_calculatrice_eur_ha.png | 6. Analyser | « nouveau champ eur_ha, nombre décimal : "pac_total_eur" / "ra_sau20" » | Calculatrice ; coupée au-dessus de la prévisualisation |
| a7_cap6_taille_definie_par_donnees.png | 7, pas 1 | « Remplissage par centroïde, puis à droite de Taille… » | Couche dupliquée, Symbole unique > Remplissage de centroïde > Symbole simple ; le bouton à droite de « Taille » est actif (jaune) |
| a7_cap6b_assistant_taille.png | 7, pas 1 | « …Assistant… sur pac_total_eur » | Fenêtre de l'assistant « Taille du symbole » : Source pac_total_eur, Taille depuis 1 à 14 mm, Méthode de calcul Flannery |
| a7_cap7_carte_total_aides.png | 7, carte 1 | après le pas 1 | Cercles proportionnels au total des aides, communes en beige clair |
| a7_cap8_gradue_quantile_eur_ha.png | 7, pas 2 | « Gradué sur eur_ha, mode Quantile (effectif égal), 5 classes, palette du jaune au rouge » | Symbologie Gradué, mode Nombre égal (Quantile), 5 classes, YlOrRd |
| a7_cap9_carte_eur_ha.png | 7, carte 2 | après le pas 2 | Carte des aides par hectare de SAU |

## Intitulés QGIS 4.4 qui diffèrent du texte
- Mode « Quantile (effectif égal) » → **« Nombre égal (Quantile) »**.
- « Remplissage par centroïde » → **« Remplissage de centroïde »** (liste « Type de symbole »).
- L'assistant s'ouvre dans une fenêtre **« Taille du symbole »** : « Source », « Valeurs depuis … à … », « Taille depuis … à … », « Méthode de calcul » (Flannery par défaut), « Taille quand la valeur est NULL ». Le menu du bouton contient « Assistant… » en dernière ligne.
- Menu contextuel de la couche : « Filtrer… » (conforme) ; la fenêtre s'appelle « Constructeur de requête ».
- Jointure : « Champs joints », « Personnaliser le préfixe du nom du champ » (conformes).
