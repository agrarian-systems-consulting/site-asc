# Analyse 12 « Exploitations, coopératives et filières (SIRENE) » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 12. Images en 2×. Aucune capture ne montre de nom de personne (échantillon SIRENE défilé jusqu'aux coordonnées, prévisualisation de la calculatrice coupée, pas d'étiquettes).

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a12_cap1_texte_delimite_sirene.png | 3, pas 1-4 | « Dans Définition de la géométrie, choisir Point, champ X : X_L93, champ Y : Y_L93 … EPSG:2154 » | Gestionnaire des sources, Texte Délimité ; échantillon avec les types de colonnes |
| a12_cap2_categorise_famille.png | 4, pas 2-3 | « Choisir Catégorisé, valeur : famille, puis Classer » | Symbologie Catégorisé, gros symboles pour les familles peu nombreuses |
| a12_cap3_carte_toutes_familles.png | 4, pas 3 | après le pas 3 | Tous les établissements |
| a12_cap4_carte_amont_aval.png | 4, pas 4 | « Décochez les familles Production végétale et Élevage … qu'est-ce qui apparaît ? » | Amont et aval seuls |
| a12_cap5_jointure_abattoirs.png | 5 (abattoirs), pas 2-3 | « Couche à joindre : la liste des établissements agréés. Champ de jointure : siret. Champ cible : siret. » | Fenêtre « Ajouter une jointure vectorielle » |
| a12_cap6_calculatrice_cle.png | 5 (PAC), pas 1 | « créer un champ texte cle avec l'expression » | Calculatrice sur la table PAC ; coupée au-dessus de la prévisualisation |
| a12_cap7_compter_points_polygones.png | 6, pas 1-2 | « Polygones : Zone d'étude (vos communes). Points : la couche SIRENE. Nom du champ de dénombrement : nb_etab. » | Fenêtre de l'outil remplie |
| a12_cap8_gradue_methode_taille.png | 7, pas 1 | « Symbole gradué, en choisissant comme méthode Taille … champ pac_2025 » | Gradué, Méthode Taille, Taille depuis 1 à 7 mm |
| a12_cap9_carte_aides_pac_etablissements.png | 7 | après le pas 1 | Cercles proportionnels aux aides 2025 par établissement, sans étiquettes |

## Écarts avec le texte
- **Les couches de texte délimité sont en lecture seule** : la calculatrice ne peut créer qu'un **champ virtuel** (case cochée et grisée, type « Texte, longueur illimitée (text) »). Ça marche pour la jointure sur cle, mais il faut le dire aux étudiants (ou leur faire enregistrer la table en GeoPackage avant).
- « Délimiteur personnalisé » → **« délimiteurs personnalisés »** ; « Point » → **« point »**.
- **« Types de champs »** n'existe pas comme rubrique : le type se règle dans la liste déroulante au-dessus de chaque colonne de l'**Échantillon de données**. Avec le .csvt à côté, siret et code_insee sont déjà en « Texte (chaîne de caractères) ».
- Les valeurs de famille sont **sans accents** dans le fichier (« Elevage », « Production vegetale », « Services a l'agriculture »), alors que le texte écrit « Élevage », « Production végétale ».
- **GroupStats** est une extension à installer (Extensions > Installer/Gérer les extensions) ; elle n'est pas dans QGIS de base : pas de capture. À signaler dans le texte, ou remplacer par « Statistics by categories » (non traduit en 4.4).
- Pas 7.2 « colorez les cercles selon la famille » : en mode Gradué > Taille, la couleur est unique. Pour colorer par famille il faut passer en Catégorisé sur famille et régler la taille par « Défini par les données » (Assistant… sur pac_2025, comme à l'analyse 7).
