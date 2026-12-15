# Captures QGIS 4.4 – Analyse 1 (15 décembre 2026)

Analyse 1 « Population agricole, exploitations agricoles » rejouée de bout en bout dans QGIS 4.4.0 (interface en français, thème sombre du Mac), dans un profil QGIS temporaire, supprimé à la fin.

- Données : `A1_donnees_organisees.xlsx` (zip de secours) et le projet de base du chapitre 5 (copie de travail temporaire). Les dossiers de supports, les .docx et le site n'ont pas été modifiés.
- Les captures ont été faites fenêtre par fenêtre, par script : pas de bureau, de notification ni d'autre application à l'image.
- Page de référence : https://agrarian-systems.org/qgis-systel-2026/chapitre-5/analyse-1/
- « Remplace » donne le nom de l'image de la page en ligne (imageNN.webp). Les phrases de la page sont résumées. Les intitulés QGIS sont recopiés tels qu'ils s'affichent.

## 5. Spatialiser : Importer un fichier Excel dans QGIS

| Capture | Ce qu'elle illustre (page) | Remplace |
|---|---|---|
| `05a_extensions_spreadsheet_layers.png` | Étapes 1 à 4 : Extensions > Installer/Gérer les extensions, rechercher « Spreadsheet Layers », bouton « Installer l'extension » | image27.webp |
| `05a2_extension_installee.png` | Même fenêtre après l'installation : la case est cochée, les boutons sont « Désinstaller » et « Réinstaller l'extension » | (nouvelle, facultative) |
| `05b_menu_ajouter_couche_feuille_calcul.png` | Le sous-menu ajouté par l'extension : Couche > Ajouter une couche > Ajouter une couche feuille de calcul… | image28.webp |
| `05c_spreadsheet_layers_types_colonnes.png` | Étapes 5 et 6 : choisir le fichier, vérifier le type de chaque colonne (String, Integer, Real), puis OK | image29.webp |

Intitulés QGIS 4.4 à vérifier dans le texte :
- La fenêtre s'appelle « Créer une couche depuis un fichier feuille de calcul ». Champs : « Fichier », « Parcourir... », « Feuille », « Nom de la couche ». Les types de colonnes restent en anglais (String, Integer, Real) : le texte de la page est juste.
- La couche reçoit le nom `A1_donnees_organisees-Données organisées` (nom du fichier, un tiret, puis nom de la feuille).
- La case « Entête en début de fichier » reste décochée, mais les en-têtes sont quand même bien lus (pilote XLSX).
- Le chemin du fichier a été raccourci dans la capture 05c, pour ne pas montrer le dossier temporaire.

## 5. Spatialiser : Réaliser une jointure dans QGIS

| Capture | Ce qu'elle illustre (page) | Remplace |
|---|---|---|
| `06a_proprietes_jointures.png` | Étape 2 : onglet Jointures des propriétés, encore vide, avec le bouton + en bas | image31.webp |
| `06b_ajouter_jointure_code_insee.png` | Étape 3 : configurer la jointure (« Joindre la couche » = la feuille, « Champ de jointure » = code_insee, « Champ dans la couche cible » = INSEE_COM, préfixe vide) | image32.webp |
| `06c_jointure_ajoutee.png` | Étape 4 : après OK, la jointure apparaît dans la liste (« Joindre la couche A1_donnees_organisees-Données organisées ») | image33.webp (si c'est bien la vue de la liste ; sinon capture nouvelle) |
| `06d_table_attributs_colonnes_jointes.png` | Étape 5 : Ouvrir la table d'attributs. Les colonnes de la feuille (commune, exploit_1970 … pbs_2020) sont à droite | (nouvelle) |

Intitulés et remarques :
- Dans le projet de base du chapitre 5, la couche à joindre s'appelle « Communes de la zone d'étude ». « Zone d'étude (contour) » n'est que le contour. La page dit « clic droit sur la couche Zone d'étude » : préciser le nom de la couche du projet de base.
- La fenêtre s'appelle « Ajouter une jointure vectorielle ». Ses champs : « Joindre la couche », « Champ de jointure », « Champ dans la couche cible ».
- Je conseille d'ajouter une phrase à la page : cocher « Personnaliser le préfixe du nom du champ » et vider la case. Sinon les colonnes jointes s'appellent `A1_donnees_organisees-Données organisées_exploit_1970`, ce qui gêne ensuite dans l'Assistant et dans la calculatrice. Les captures suivantes utilisent ce préfixe vide.
- L'entrée du menu contextuel est « Ouvrir la Table d'Attributs ».
- Il y a des valeurs vides : une commune n'a pas de valeur exploit_2010 (NULL, ligne 7 de la capture 06d). Rabou n'a pas de valeur exploit_1970 ni exploit_1979, et son nom dans le fichier est « Rabou ** ».

## 5. Spatialiser : Représenter la population agricole avec des points de taille différente

| Capture | Ce qu'elle illustre (page) | Remplace |
|---|---|---|
| `07a_menu_vecteur_outils_geometrie_centroides.png` | Étapes 1 à 3 : Vecteur > Outils de géométrie > Centroïdes… | image34.webp |
| `07b_centroides_dialogue.png` | Étapes 4 et 5 : la fenêtre de l'outil, la couche source, la sortie « Centroïdes » et le bouton « … » pour l'enregistrer | image35.webp |
| `07c0_symbologie_symbole_unique.png` | Étapes 6 et 7 : Propriétés > Symbologie de la couche Centroïdes (Symbole Unique, ligne « Taille ») | (nouvelle, facultative) |
| `07c_symbologie_taille_menu_assistant.png` | Étape 8 : le bouton à droite de « Taille » ouvre un menu, en bas duquel se trouve « Assistant… » | image37.webp |
| `07d_assistant_taille_exploit_1970.png` | Étapes 9 à 13 : Source exploit_1970, bouton de calcul du min et du max, « Valeurs depuis » 0 à 324, « Taille depuis » 1 à 20, méthode de calcul Flannery | (nouvelle ; la page n'a pas d'image de l'Assistant) |
| `07e_symbologie_taille_definie.png` | Retour à la Symbologie après OK : la taille est définie par les données | (facultative) |
| `07e_carte_bulles_exploitations_1970.png` | Le résultat sur la carte (cercles semi-transparents à bord blanc) | image24.webp |

Intitulés et remarques :
- Le menu s'écrit « Outils de géométrie » (g minuscule ; la page écrit « Outils de Géométrie »). L'entrée est « Centroïdes… ».
- Dans la fenêtre de l'outil, le bouton s'appelle « Run » et non « Exécuter » (il n'est pas traduit dans QGIS 4.4). Après le calcul, les boutons sont « Close » et « Change Parameters ». La page dit « cliquer sur Exécuter » : écrire « Run (Exécuter) ».
- La ligne « Taille » n'apparaît que si l'on clique sur « Marker » en haut de l'arbre du symbole, et non sur « Symbole simple ».
- La fenêtre de l'Assistant s'appelle « Taille du symbole ». Ses intitulés : « Source », « Valeurs depuis … à », « Taille depuis … à », « Méthode de calcul », « Exposant », « Taille quand la valeur est NULL ». Les méthodes proposées sont « Flannery » (par défaut), « Surface », « Rayon » et « Exponentiel ». Flannery est une surface proportionnelle avec une correction de perception. « Surface » correspond à la surface strictement proportionnelle.
- À l'étape 9, la page dit de choisir « Exploitations 1970 » : avec le fichier organisé, le champ s'appelle `exploit_1970`.
- Les cercles ont été mis à 75 % d'opacité avec un bord blanc, pour que les grands cercles (Gap) ne cachent pas les petits. Ce conseil peut s'ajouter à la page.

## 5 (suite). Légende des cercles emboîtés (nouveau)

| Capture | Ce qu'elle illustre | Remplace |
|---|---|---|
| `07f_avance_legende_taille_menu.png` | En bas de l'onglet Symbologie : Avancé > Légende pour la Taille définie par des données | (nouvelle) |
| `07g_legende_taille_repliee.png` | La fenêtre réglée : « Légende repliée », titre « Nombre d'exploitations en 1970 », « Taille manuelle des classes » 25, 100 et 300, aperçu à droite | (nouvelle) |
| `07g2_symbologie_apres_legende.png` | L'onglet Symbologie après avoir fermé cette fenêtre | (facultative) |
| `07h_panneau_couches_legende_repliee.png` | La légende obtenue dans le panneau Couches : cercles emboîtés sous « Centroïdes » | (nouvelle) |
| `07i_legende_taille_dans_mise_en_page.png` | La même légende dans la mise en page (cercles emboîtés et classes de la carte en %) | (nouvelle) |

Intitulés exacts dans QGIS 4.4 (à reprendre dans le texte) :
- L'entrée du menu Avancé s'appelle « Légende pour la Taille définie par des données », et non « Légende de taille définie par les données ».
- Le mode des cercles emboîtés s'appelle « Légende repliée », et non « Réduite ». Les autres choix sont « Légende non activée » et « Éléments de légende séparés ».
- Les autres réglages s'appellent « Titre », « Taille manuelle des classes » (+ ouvre « Ajouter une classe de taille »), « Aligner les symboles » (« En bas » ou « Au centre ») et « Symbole de ligne ».
- Sans classes manuelles, QGIS choisit 100, 200, 300 et 324 : les cercles se chevauchent et les chiffres se touchent. Je conseille 3 classes rondes (ici 25, 100 et 300).
- Avec le thème sombre, les chiffres de la légende sont noirs sur fond sombre dans le panneau Couches et dans l'aperçu. Ils sont bien lisibles dans la mise en page (fond blanc).
- Dans la mise en page, le titre de la couche Centroïdes a été masqué (style « Caché »), pour ne pas répéter le titre de la légende de taille.

## 6. Analyser : calculer la baisse du nombre d'exploitations

| Capture | Ce qu'elle illustre (page) | Remplace |
|---|---|---|
| `08a_calculatrice_baisse_nombre.png` | Calculatrice de champ : nouveau champ `baisse_exploitations`, Entier (32bit), expression `"exploit_1970" - "exploit_2020"` | image39.webp |
| `08b_calculatrice_baisse_pourcentage.png` | Variante en pourcentage : `baisse_pct`, Nombre décimal (réel), précision 1, `("exploit_1970" - "exploit_2020") / "exploit_1970" * 100` | (nouvelle) |
| `08c_symbologie_graduee_baisse_pct.png` | Symbologie Gradué sur baisse_pct (mode Jolies ruptures, 5 classes, palette OrRd) | (nouvelle) |
| `08d_carte_baisse_pourcentage.png` | La carte en pourcentage, de 53 % (Chorges, La Rochette) à 95 % (Saint-Jacques-en-Valgodemard) | image26.webp |

Intitulés et remarques :
- La fenêtre s'appelle « Calculatrice de champ ». On y trouve « Créer un nouveau champ », « Créer un champ virtuel », « Nom », « Type » (« Entier (32bit) », « Nombre décimal (réel) »…), « Précision », l'onglet « Expression » et « Prévisualisation ».
- La page ne donne pas les formules : je propose d'ajouter les deux expressions ci-dessus. QGIS passe la couche en mode édition : penser à enregistrer les modifications.
- Rabou reste vide (NULL), faute de donnée en 1970 : il faudrait le dire, ou la classer à part dans la légende (« pas de donnée »).

## 8. Publier la carte

| Capture | Ce qu'elle illustre (page) | Remplace |
|---|---|---|
| `09a_mise_en_page_legende_selectionnee.png` | La mise en page dupliquée du projet de base (Projet > Mises en page), avec la légende sélectionnée et l'onglet « Propriétés de l'objet » | (nouvelle ; la section 8 n'a pas d'image) |
| `09b_mise_en_page_exportee.png` | L'export en image (150 dpi) : titre, carte, légende, échelle, nord et sources | (nouvelle) |

Intitulés et remarques :
- La légende se règle dans « Propriétés de l'objet » > « Éléments de la légende ». Pour retirer des couches, il faut choisir « Manuel » au lieu de la mise à jour automatique.
- La source de la carte : « Sources : Agreste, recensements agricoles 1970, 1979, 1988, 2000, 2010 et 2020 ; IGN, BD TOPO (communes 2026) et BD ALTI 25 m ; © contributeurs OpenStreetMap. »

## Non capturé

- Les sections 2 à 4 (Agreste, tableur) et le bonus DataPlotly ne font pas partie de cette série.
- `07b2` (journal de l'outil Centroïdes) n'a pas été gardée : elle affichait le chemin du dossier temporaire.
