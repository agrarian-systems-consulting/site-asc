// Chapitres du cours QGIS (option Systel, Institut Agro Montpellier).
// `html` = fragment généré depuis le .docx du chapitre (voir README du dossier).
export interface Chapitre {
  slug: string;
  numero: number;
  titre: string;
  resume: string;
  version: string;
  publie: boolean;
}

export const chapitres: Chapitre[] = [
  {
    slug: 'chapitre-1',
    numero: 1,
    titre: 'Systèmes de coordonnées et projections',
    resume: 'Coordonnées géographiques, projections cartographiques, première prise en main de QGIS et première carte du monde.',
    version: 'v3.2',
    publie: true,
  },
  { slug: 'chapitre-2', numero: 2, titre: 'Une première carte avec des vecteurs', resume: 'Données vecteur de la BD TOPO : départements, communes et rivières, étiquettes, symbologie, table attributaire et géotraitements.', version: 'v3.2', publie: true },
  { slug: 'chapitre-3', numero: 3, titre: 'Manipuler des rasters', resume: 'Carte de pluviométrie, découpage des rasters sur la zone d’étude, carte des altitudes et compléments avec QuickOSM.', version: 'v3.1', publie: true },
  { slug: 'chapitre-4', numero: 4, titre: 'Mettre en forme sa carte', resume: 'Mise en page d’une carte (titre, légende, échelle) et création d’un atlas, une carte par commune.', version: 'v3.2', publie: true },
  { slug: 'chapitre-5', numero: 5, titre: 'Analyses des dynamiques agricoles', resume: 'Vingt-quatre analyses guidées des dynamiques agricoles de la zone d’étude, et un projet QGIS de base à télécharger.', version: '', publie: true },
];
