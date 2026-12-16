# Analyse 18 « Signes de qualité (IGP, AOP) » – captures QGIS 4.4 (16/12/2026)

Rejouée dans QGIS 4.4.0 (français, mode sombre), profil temporaire, projet de base du chapitre 5 + zip de l'analyse 18. Images en 2×. L'étape 3 (tableur) n'est pas faite dans QGIS : j'ai chargé les CSV du zip directement (le .csvt garde CI en texte).

| Fichier | Étape | À placer à côté de… | Ce qu'elle montre |
|---|---|---|---|
| a18_cap1_filtrer_agneau_sisteron.png | 5, pas 1 | « Charger le CSV des IGP dans QGIS, puis clic droit > Filtrer… et saisir : "Aire géographique" = 'Agneau de Sisteron' » | Constructeur de requête |
| a18_cap2_jointure_agneau_sisteron.png | 5, pas 2 | « Couche à joindre : le CSV filtré. Champ de jointure : CI. Champ cible : INSEE_COM. » | Jointure, préfixe sisteron_ |
| a18_cap3_carte_aire_agneau_sisteron.png | 5, pas 3 | « l'aire de l'IGP Agneau de Sisteron déborde-t-elle de notre zone d'étude ? » | Communes de l'aire en rouge (règles : jointure non vide / ELSE) |
| a18_cap4_statistiques_nb_aires_commune.png | 6, pas 1 | « rechercher Statistiques par catégories (Statistics by categories). Couche : le CSV. Champ de catégorie : CI. » | Fenêtre de l'outil (couche IG filtrée sur HAUTES-ALPES et ISERE) |
| a18_cap5_gradue_nb_signes_qualite.png | 6, pas 3 | « faire une carte du nombre de signes de qualité par commune (symbologie Graduée) » | Gradué sur l'expression coalesce("ig_count", 0) + coalesce("ao_count", 0), Intervalle égal, 3 classes |
| a18_cap6_carte_nb_signes_qualite.png | 6, pas 3 | après le pas 3 | Carte du nombre d'aires IG + AO par commune |

## Écarts avec le texte
- **Encodage** : le texte dit que inao_communes_aires_IG.csv est en Latin-1 ; celui du zip a été **réenregistré en UTF-8** (le LISEZMOI le dit). Les consignes « Europe occidentale (Windows-1252) » ne valent que pour le fichier original de l'INAO.
- **5.3 « Dézoomez … chargez la couche des départements pour voir jusqu'où elle va »** : impossible avec les seules 30 communes : la jointure ne colore que les communes de la zone (toutes sont dans l'aire). Pour voir l'étendue de l'aire il faut une couche des communes des départements voisins (ADMIN EXPRESS), ou compter les communes de l'aire par département dans la table.
- Le zip ne contient pas de couche des communes hors zone ; la couche departements_paca_et_voisins.gpkg ne suffit pas pour cette question.
- **6.3** : deux jointures (IG et AO) donnent deux champs count ; pour un seul « nombre de signes » il faut une expression (coalesce(...) + coalesce(...)) dans Valeur, ou un champ calculé. Avec 7 à 10 aires par commune, Jenks donne des classes vides : préférer Intervalle égal ou Catégorisé.
- Statistiques par catégories : le libellé est bien « Statistics by categories » en 4.4 (le texte le dit déjà).
