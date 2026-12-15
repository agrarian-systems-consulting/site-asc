// Analyses du chapitre 5 (une page chacune, fragment dans analyses/analyse-N.html)
export interface Analyse { numero: number; titre: string; version: string }

export const analyses: Analyse[] = [
  { numero: 1, titre: "Population agricole, exploitations agricoles", version: 'v3.6' },
  { numero: 2, titre: "Exploitants et salariés agricoles", version: 'v3.5' },
  { numero: 3, titre: "Taille des exploitations agricoles", version: 'v3.5' },
  { numero: 4, titre: "Populations animales", version: 'v3.5' },
  { numero: 5, titre: "Géologie et pédologie", version: 'v3.4' },
  { numero: 6, titre: "Agriculture biologique", version: 'v3.4' },
  { numero: 7, titre: "Aides PAC", version: 'v3.5' },
  { numero: 8, titre: "Transactions foncières", version: 'v3.3' },
  { numero: 9, titre: "Cultures et prairies", version: 'v3.3' },
  { numero: 10, titre: "Forêt et haies", version: 'v3.3' },
  { numero: 11, titre: "Changement climatique", version: 'v3.3' },
  { numero: 12, titre: "Exploitations, coopératives et filières", version: 'v3.4' },
  { numero: 13, titre: "Qualité de l’eau", version: 'v3.5' },
  { numero: 14, titre: "Santé animale", version: 'v3.4' },
  { numero: 15, titre: "Pastoralisme et loup", version: 'v3.3' },
  { numero: 16, titre: "Incendies de forêt", version: 'v3.4' },
  { numero: 17, titre: "Sécheresse et irrigation", version: 'v3.4' },
  { numero: 18, titre: "Signes officiels de qualité", version: 'v3.5' },
  { numero: 19, titre: "Espaces naturels protégés", version: 'v3.3' },
  // Analyse 20 (Autonomie alimentaire) retirée temporairement à la demande de Hugo (15/12)
  // { numero: 20, titre: "Autonomie alimentaire", version: 'v3.3' },
  { numero: 21, titre: "Adret et ubac", version: 'v3.3' },
  { numero: 22, titre: "Élevages et altitude", version: 'v3.3' },
  { numero: 23, titre: "Enfrichement et haies", version: 'v3.3' },
  { numero: 24, titre: "Irrigation : héritage gravitaire et évolution", version: 'v3.3' },
  { numero: 25, titre: "Ensoleillement et pousse de l’herbe", version: 'v1.0' },
  { numero: 26, titre: "Images satellites : couleurs réelles et fausses couleurs", version: 'v1.0' },
  { numero: 27, titre: "NDVI et suivi de la pousse de l’herbe", version: 'v1.0' },
  { numero: 28, titre: "Un modèle simple de production d’herbe", version: 'v1.0' },
];
