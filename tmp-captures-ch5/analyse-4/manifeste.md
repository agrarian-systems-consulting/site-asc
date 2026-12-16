# Analyse 4 « Populations animales » – captures QGIS 4.4 (15/12/2026)

Rejouées dans QGIS 4.4.0 (français, mode sombre du Mac), profil QGIS temporaire, avec le zip de secours :
feuille « G_2141 UGB » → `A4_ugb_2010.csv` (code en texte, S laissés vides, 05020+05067 ajoutés à 05132,
05043+05141 ajoutés à 05039, total vide si une valeur additionnée est vide) + `.csvt` (String, String, Real, Real, Real),
joint à `zone_etude_30_communes.gpkg`. Images en 2× (Retina).

| Fichier | Ce qu'elle montre | Intitulés exacts dans QGIS 4.4 |
|---|---|---|
| a4_cap1_jointure.png | Fenêtre de jointure remplie : couche A4_ugb_2010, champ code, champ cible INSEE_COM, préfixe personnalisé coché et vide | Titre de la fenêtre : « Ajouter une jointure vectorielle » (ouverte par Propriétés de la couche > « Jointures » > bouton +). Champs : « Joindre la couche », « Champ de jointure », « Champ dans la couche cible », « Personnaliser le préfixe du nom du champ », « Champs joints », « Mettre la couche jointe en cache dans la mémoire ». Boutons OK / Cancel / Help (en anglais). |
| a4_cap2_calculatrice.png | Calculatrice : nouveau champ autres_ugb, Nombre décimal (réel), précision 2, expression et aperçu (Le Noyer : 6,42) | Titre : « Calculatrice de champ ». « Créer un nouveau champ », « Nom », « Type » = « Nombre décimal (réel) », « Précision », « Prévisualisation: », « Entité ». Message en bas : « Cette couche n'est pas en cours d'édition. Si vous cliquez sur OK, le mode édition sera automatiquement activé. » |
| a4_cap3_diagramme_attributs.png | Onglet Diagrammes, camembert activé, sous-onglet Attributs : bovins_ugb (#8c5a3c), ovins_ugb (#e8c25c), autres_ugb (#b8b8b8) | Onglet « Diagrammes » ; type « Diagramme en camembert » ; case « Activer le diagramme » (décochée par défaut !) ; sous-onglets « Attributs », « Rendu », « Taille », « Emplacement », « Options », « Légende » ; listes « Attributs disponibles » et « Attributs utilisés » (colonnes Attribut, Couleur, Légende) ; ajout par le bouton + vert. |
| a4_cap4_diagramme_taille.png | Sous-onglet Taille : taille variable selon herb_ugb, valeur maximale 2821,44 (Gap), taille 15 mm, échelle Surface | « Taille variable » (et non « Taille mise à l'échelle »), « Attribut », « Valeur maximale », bouton « Trouver » (et non « Rechercher »), « Taille », « Échelle » = « Surface » (l'autre choix : « Diamètre »), « Unités de taille » = « Millimètres ». J'ai décoché « Augmenter la taille des petits diagrammes » (cochée par défaut, taille minimale 0). |
| a4_cap5_carte_camemberts.png | Canevas : communes beige clair à contours blancs, camemberts (contour blanc, sur le centroïde), communes sans herb_ugb hachurées en gris | Sous-onglet « Légende » : « Montrer les entrées de légende des attributs de diagramme » et bouton « Entrées de la légende pour la taille du diagramme… ». Hachures : couche « Secret statistique » sous les communes, remplissage simple blanc + « Motif de lignes » gris (45°). Pour cette carte, la couche des communes est en « Ensemble de règles » ("herb_ugb" IS NOT NULL) pour laisser voir les hachures. |
| a4_cap6_gradue.png | Symbologie Gradué sur part_ovins, classes 0-25, 25-50, 50-75, 75-100, palette #fff7d6 → #8c5a3c | « Symbologie » > « Gradué » ; « Valeur », « Symbole », « Format de légende », « Précision », « Palette de couleur », onglets « Classes » / « Histogramme », colonnes « Symbole », « Valeurs », « Légende » ; « Mode », « Classes », « Classer », « Supprimer Tout », « Avancé », « Lier les limites de classe ». Il n'y a pas de mode « Manuel » : liste des modes = Intervalle fixé, Intervalle égal, Jolies ruptures, Nombre égal (Quantile), Ruptures naturelles (Jenks), Écart-type, Échelle logarithmique. Les bornes 0/25/50/75/100 se saisissent en double-cliquant dans la colonne « Valeurs » (le mode affiché reste « Intervalle égal », 4 classes). |
| a4_cap7_carte_part_ovins.png | Canevas : part des ovins en 4 classes, communes sans part_ovins hachurées (couche « Secret statistique » en dessous) | Remplissage « Motif de lignes » (gris #9a9a9a, 45°, espacement 1,6 mm) sur la couche du dessous. |
| a4_bonus_calculatrice_part_ovins.png | (en plus) Calculatrice : part_ovins = "ovins_ugb" / "herb_ugb" * 100, aperçu Le Noyer 77,06 | Mêmes libellés que la capture 2. |

## Écarts avec les formulations de l'énoncé / du brief
- « Taille mise à l'échelle » → dans QGIS 4.4 : **« Taille variable »**.
- « Rechercher » (valeur maximale) → **« Trouver »**.
- « mise à l'échelle de la surface » → liste **« Échelle »**, valeur **« Surface »**.
- « Onglet Légende : cochez la taille » → il n'y a pas de case « taille » : bouton **« Entrées de la légende pour la taille du diagramme… »** (la case « Montrer les entrées de légende des attributs de diagramme » sert aux couleurs).
- « classes manuelles » → pas de mode « Manuel » ; saisir les bornes dans la colonne « Valeurs ».
- Il faut cocher **« Activer le diagramme »** après avoir choisi « Diagramme en camembert ».
- « Diagramme en camembert », « Motif de lignes », « Gradué », « Calculatrice de champ », « Nombre décimal (réel) », « Jointures » : identiques.

## Remarques sur les données
- 05039 (Aubessagne / Chauffayer) et 05132 (Saint-Bonnet) : bovins et ovins vides après addition (un S dans les anciennes communes), donc autres_ugb = tout herb_ugb : leurs camemberts sont entièrement gris.
- Herbivores vides (hachurées sur la carte des camemberts) : Aspres-lès-Corps, Champoléon, Rabou, Saint-Jacques-en-Valgodemard, Saint-Léger-les-Mélèzes, Villar-Loubière, Saint-Maurice-en-Valgodemard (absente d'Agreste).
- Le Glaizil : autres_ugb = 2,8e-14 (arrondi flottant, en pratique 0).
