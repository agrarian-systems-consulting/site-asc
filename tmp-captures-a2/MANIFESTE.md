# Captures QGIS 4.4 – Analyse 2 (15 décembre 2026)

Partie QGIS de l'analyse 2 « Exploitants et salariés : femmes et hommes, âge » rejouée dans QGIS 4.4.0 (interface en français, thème sombre du Mac), dans un profil QGIS temporaire, supprimé à la fin. Le profil QGIS de Hugo, les .docx et le site n'ont pas été modifiés.

- Données : `A2_donnees_organisees.xlsx` (zip de secours de la branche `a2-revision`, version du 15/12 08:58) et le projet de base du chapitre 5 (copie de travail temporaire). Couche cible « Communes de la zone d’étude » (champ INSEE_COM).
- Les captures ont été faites fenêtre par fenêtre, par script : pas de bureau, de notification, de chemin personnel ni d'autre application à l'image.
- Les intitulés QGIS sont recopiés tels qu'ils s'affichent (y compris les boutons restés en anglais : OK, Cancel, Help, Apply).

## 1. Ajouter la feuille et faire la jointure

| Capture | Ce qu'elle montre |
|---|---|
| `a01_jointure_code_insee_prefixe_vide.png` | Fenêtre « Ajouter une jointure vectorielle » réglée : « Joindre la couche » = `A2_donnees_organisees-Données organisées`, « Champ de jointure » = code_insee, « Champ dans la couche cible » = INSEE_COM, « Personnaliser le préfixe du nom du champ » coché et vide |

Intitulés et remarques :
- Menu de l'extension : Couche > Ajouter une couche > « Ajouter une couche feuille de calcul… » ; fenêtre « Créer une couche depuis un fichier feuille de calcul » (voir A1_15dec). La couche reçoit le nom `A2_donnees_organisees-Données organisées`. Types lus : code_insee et commune en String, toutes les autres colonnes en Integer.
- Propriétés de la couche > « Jointures » > bouton +. Cases de la fenêtre : « Mettre la couche jointe en cache dans la mémoire » (cochée par défaut), « Créer un index des attributs sur le champ de la jointure » (grisée), « Formulaire dynamique », « Table jointe modifiable », « Champs joints », « Personnaliser le préfixe du nom du champ ».
- Après la jointure, la couche a 60 champs (9 de la couche + commune + 50 colonnes de données).

## 2. Diagrammes en camembert femmes / hommes (cœur de l'analyse)

| Capture | Ce qu'elle montre |
|---|---|
| `a02_diagramme_attributs_hommes_femmes.png` | Propriétés > « Diagrammes » > « Diagramme en camembert », case « Activer le diagramme » cochée, page « Attributs » : hommes_2010 (violet #5e3c99, légende « Hommes ») et femmes_2010 (orange #e66101, légende « Femmes ») dans « Attributs utilisés » |
| `a03_diagramme_rendu.png` | Page « Rendu » : « Couleur de ligne » blanche, « Largeur de ligne » 0,3 mm, « Angle de départ » Haut, « Direction » Sens horaire, « Afficher tous les diagrammes » coché (facultative) |
| `a04_diagramme_taille_variable.png` | Page « Taille » : « Taille variable », « Attribut » exploitants_2010, « Valeur maximale » 115 après le bouton « Trouver », « Taille » 14 mm, « Échelle » Surface |
| `a05_diagramme_emplacement.png` | Page « Emplacement » : « Sur le centroïde » |
| `a06_diagramme_legende.png` | Page « Légende » : « Montrer les entrées de légende des attributs de diagramme » coché, bouton « Entrées de la légende pour la taille du diagramme… » |
| `a07_legende_taille_diagramme_repliee.png` | Fenêtre ouverte par ce bouton (« Légende pour la Taille définie par des données ») : « Légende repliée », titre « Nombre d'exploitants en 2010 », « Taille manuelle des classes » 10, 50 et 100, cercles gris clair |
| `a07b_diagramme_legende_apres.png` | La page Légende après fermeture de cette fenêtre (facultative) |
| `a08_panneau_couches_legende_diagramme.png` | Panneau Couches : sous « Communes de la zone d’étude », Hommes / Femmes puis les cercles emboîtés |
| `a09_carte_camemberts_hommes_femmes_2010.png` | La carte : un camembert par commune, surface proportionnelle au nombre d'exploitants (Gap 115 au plus grand) |
| `a17_legende_diagramme_dans_mise_en_page.png` | La même légende dans la mise en page (fond blanc) |

Intitulés exacts dans QGIS 4.4 (à reprendre dans le texte) :
- Liste du haut : « Aucun diagramme », « Diagramme en camembert », « Diagramme texte », « Histogramme », « Barres empilées », « Barres empilées » (deux entrées portent le même nom : la seconde est le diagramme empilé, traduction erronée).
- Pages à gauche : « Attributs », « Rendu », « Taille », « Emplacement » (et non « Placement »), « Options », « Légende ».
- Page Attributs : « Attributs disponibles » (colonne « Attribute », en anglais), boutons ε / + / −, « Attributs utilisés » (colonnes « Attribut », « Couleur », « Légende »). On double-clique sur la couleur pour la changer, et sur la case Légende pour écrire « Femmes », « Hommes ».
- Page Taille : « Unités de taille » (Millimètres), « Taille fixe » / « Taille variable » (pas « Taille proportionnelle » ni « Scaled size »), phrase « Mettre à l'échelle linéairement entre 0 et la valeur suivante / taille du diagramme : », « Attribut », « Valeur maximale » + bouton « Trouver », « Taille », « Échelle » (« Surface » ou « Diamètre »), groupe « Augmenter la taille des petits diagrammes » (« Taille minimale »).
- Page Emplacement (polygones) : « Dans le polygone », « Autour du centroïde », « Sur le centroïde », « Utilisation du périmètre ».
- Page Légende : « Montrer les entrées de légende des attributs de diagramme » ; bouton « Entrées de la légende pour la taille du diagramme… ». La fenêtre ouverte reprend la même légende que pour les cercles de l'analyse 1 : « Légende non activée », « Éléments de légende séparés », « Légende repliée », « Symbole de légende », « Titre », « Taille manuelle des classes » (+ ouvre « Ajouter une classe de taille » : « Entrer une valeur pour une nouvelle classe »), « Aligner les symboles », « Symbole de ligne ». L'aperçu s'appelle « Preview » (non traduit).

Pièges rencontrés :
- La case « Activer le diagramme » est décochée quand on choisit « Diagramme en camembert » : sans elle, rien ne s'affiche.
- « Valeur maximale » reste à 0 tant qu'on n'a pas cliqué sur « Trouver » : tous les camemberts ont alors la taille maximale.
- « Échelle » vaut « Surface » par défaut : c'est la bonne option (surface proportionnelle) ; « Diamètre » exagère les grandes communes.
- Le symbole de la légende de taille est un cercle rouge par défaut : le changer par « Symbole de légende » (ici gris clair, bord gris foncé) pour qu'il ne se confonde pas avec une catégorie.
- Avec le thème sombre, les chiffres 10 / 50 / 100 sont noirs sur fond sombre dans le panneau Couches et l'aperçu ; ils sont lisibles dans la mise en page.
- Les noms des communes du projet de base disparaissent dès que les camemberts sont affichés (ils servent d'obstacles), sauf pour la commune sans diagramme (Saint-Maurice-en-Valgodemard, 0 exploitant). J'ai désactivé les étiquettes de la couche pour ces cartes ; à signaler dans le texte.
- Saint-Maurice-en-Valgodemard a 0 exploitant en 2010 dans le fichier : pas de camembert.

## 3. Camemberts de l'âge en 2010

| Capture | Ce qu'elle montre |
|---|---|
| `a10_diagramme_attributs_age.png` | Page « Attributs » : moins40_2010 (« Moins de 40 ans », #fed98e), de40a60_2010 (« De 40 à 60 ans », #fe9929), plus60_2010 (« 60 ans ou plus », #993404) ; taille toujours sur exploitants_2010 |
| `a11_carte_camemberts_age_2010.png` | La carte obtenue |
| `a11b_panneau_couches_legende_age.png` | La légende dans le panneau Couches (facultative) |

Remarque : pour changer d'attributs, sélectionner les deux lignes de « Attributs utilisés » et cliquer sur −, puis ajouter les trois classes d'âge. Les réglages Taille / Emplacement / Légende sont conservés. Couleurs choisies en dégradé (du clair au foncé avec l'âge).

## 4. Calculatrice de champ et carte en Gradué

| Capture | Ce qu'elle montre |
|---|---|
| `a12_calculatrice_part_femmes.png` | « Calculatrice de champ » : « Créer un nouveau champ », « Nom » part_femmes_2010, « Type » « Nombre décimal (réel) », « Précision » 1, expression `"femmes_2010" / "exploitants_2010" * 100`, « Prévisualisation: 50 » (Le Noyer) |
| `a13_calculatrice_part_plus60.png` | Même chose pour part_plus60_2010 = `"plus60_2010" / "exploitants_2010" * 100` |
| `a14_symbologie_graduee_part_plus60.png` | Symbologie « Gradué » sur part_plus60_2010, palette YlOrBr, mode « Jolies ruptures », 5 classes : 0 à 20, 20 à 40, 40 à 60, 60 à 80, 80 à 100 % |
| `a15_carte_part_plus60_2010.png` | La carte en Gradué |

Intitulés et remarques :
- Types proposés : « Entier (32bit) », « Entier (64bit) », « Nombre décimal (réel) », « Texte (chaîne de caractères) », « JSON (chaîne de caractères) », « Date », « Date et heure », « Objet binaire (BLOB) », « Booléen ».
- Message en bas : « Cette couche n'est pas en cours d'édition. Si vous cliquez sur OK, le mode édition sera automatiquement activé. » Penser à enregistrer les modifications. Les champs joints ne sont pas modifiables, mais le nouveau champ s'ajoute bien à la couche des communes.
- Saint-Maurice-en-Valgodemard (0 exploitant) donne NULL : la division par 0 ne plante pas.
- Avec « Nombre égal (Quantile) », 5 classes donnent « 0 à 0 % » (beaucoup de communes à 0) : « Jolies ruptures » est plus lisible ici.

Valeurs observées (2010) : part de femmes de 0 % (Aspres-lès-Corps) à 50 % (Le Noyer), 22 % à Gap, 28 % à Chorges ; part des 60 ans ou plus de 0 % (6 communes) à 30 % (Ancelle), 21 % à Gap.

## 5. Mise en page

| Capture | Ce qu'elle montre |
|---|---|
| `a16_mise_en_page_legende_selectionnee.png` | Mise en page dupliquée du projet de base, légende sélectionnée, onglet « Propriétés de l'objet » > « Éléments de la légende » en « Manuel » |
| `a18_mise_en_page_exportee.png` | Export image (150 dpi) : titre « Les femmes parmi les chefs d'exploitation et coexploitants en 2010 », carte des camemberts, légende (Hommes, Femmes, cercles emboîtés), barre d'échelle, nord, sources « Agreste, recensements agricoles 1970 à 2010 (G_2006) ; IGN BD TOPO ; © contributeurs OpenStreetMap » |

## Attention : valeurs à 1 dans le fichier organisé (à vérifier avant publication)

En 2010, plusieurs communes ont des valeurs secrètes remplacées par 1, ce qui donne des camemberts et des parts trompeurs :
- `exploitants_2010` vaut 1 alors que les détails sont plus grands : Saint-Firmin (hommes_2010 = 7), Buissard (hommes 7, de40a60 6), Saint-Léger-les-Mélèzes (hommes 3). Le total devrait être recalculé (somme hommes + femmes, ou somme des classes d'âge) plutôt que mis à 1.
- Pour ces communes et pour Saint-Jacques-en-Valgodemard, Aspres-lès-Corps et Villar-Loubière (exploitants = 1), part_plus60_2010 vaut 100 % (ou part_femmes 100 %), ce qui colore fortement la carte en Gradué.
- Hommes = 1 et femmes = 1 (deux S) pour Saint-Jean-Saint-Nicolas (20 exploitants), Chabottes (15), Saint-Michel-de-Chaillol (12), Laye, Poligny, Champoléon, La Chapelle-en-Valgaudémar… : leur camembert est moitié-moitié et minuscule par rapport au total. Le diagramme ne montre pas la réalité dans ces communes.
Conseil : le dire dans « À vous d'interpréter », ou corriger le fichier (total = somme des détails quand il est secret ; laisser vide plutôt que 1 quand hommes et femmes sont tous deux secrets).

## Non capturé

- La fenêtre Spreadsheet Layers et le menu de l'extension (identiques à A1_15dec, captures 05b et 05c).
