export const sectionsByLocale = {
    fr: {
        sections: [
            {
                id: 'north',
                label: 'Nord',
                title: 'Nord de Madagascar',
                intro: 'Une région idéale pour combiner plages, archipels, nature tropicale et expériences marines.',
                packs: [
                    { id: 'nosy-be', title: 'Nosy Be', subtitle: 'Îles et eaux turquoise', theme: 'Ocean', meta: ['Plage', 'Mer', 'Luxe insulaire'] },
                    { id: 'diego', title: 'Diego Suarez', subtitle: 'Baies spectaculaires', theme: 'Grand Nord', meta: ['Nature', 'Baies', 'Aventure'] },
                ],
            },
            {
                id: 'east',
                label: 'Est',
                title: 'Est de Madagascar',
                intro: 'Forêts humides, îles et réserves côtières.',
                packs: [
                    { id: 'andasibe', title: 'Andasibe-Mantadia', subtitle: 'Parc national', theme: 'Nature', meta: ['Forêt', 'Lémuriens'] },
                    { id: 'sainte-marie', title: 'Sainte Marie', subtitle: 'Île paradisiaque', theme: 'Île', meta: ['Plage', 'Maritime'] },
                ],
            },
            {
                id: 'highlands',
                label: 'Hautes Terres',
                title: 'Hautes Terres',
                intro: 'Culture, patrimoine et villes historiques.',
                packs: [
                    { id: 'tana', title: 'Antananarivo', subtitle: 'Capitale et patrimoine', theme: 'Ville', meta: ['Histoire'] },
                    { id: 'fianar', title: 'Fianarantsoa', subtitle: 'Ville historique', theme: 'Culture', meta: ['Culture'] },
                ],
            },
            {
                id: 'south-west',
                label: 'Sud & Ouest',
                title: 'Sud & Ouest',
                intro: 'Paysages minéraux, baobabs et plages sauvages.',
                packs: [
                    { id: 'isalo', title: 'Isalo', subtitle: 'Parc national', theme: 'Nature', meta: ['Randonnée'] },
                    { id: 'baobabs', title: 'Allée des Baobabs', subtitle: 'Paysage emblématique', theme: 'Signature', meta: ['Photographie'] },
                ],
            },
        ],
    },
    en: {
        sections: [
            {
                id: 'north',
                label: 'North',
                title: 'Northern Madagascar',
                intro: 'An ideal region to combine islands, beaches and tropical nature.',
                packs: [
                    { id: 'nosy-be', title: 'Nosy Be', subtitle: 'Islands and turquoise waters', theme: 'Ocean', meta: ['Beach', 'Sea', 'Island luxury'] },
                    { id: 'diego', title: 'Diego Suarez', subtitle: 'Spectacular bays', theme: 'Great North', meta: ['Nature', 'Bays', 'Adventure'] },
                ],
            },
            {
                id: 'east',
                label: 'East',
                title: 'Eastern Madagascar',
                intro: 'Rainforests, islands and coastal reserves.',
                packs: [
                    { id: 'andasibe', title: 'Andasibe-Mantadia', subtitle: 'National Park', theme: 'Nature', meta: ['Forest', 'Lemurs'] },
                    { id: 'sainte-marie', title: 'Sainte Marie', subtitle: 'Paradise island', theme: 'Island', meta: ['Beach', 'Marine'] },
                ],
            },
            {
                id: 'highlands',
                label: 'Highlands',
                title: 'Highlands',
                intro: 'Culture, heritage and historic towns.',
                packs: [
                    { id: 'tana', title: 'Antananarivo', subtitle: 'Capital and heritage', theme: 'City', meta: ['History'] },
                    { id: 'fianar', title: 'Fianarantsoa', subtitle: 'Historic town', theme: 'Culture', meta: ['Culture'] },
                ],
            },
            {
                id: 'south-west',
                label: 'South & West',
                title: 'South & Western Madagascar',
                intro: 'Mineral landscapes, baobabs and wild beaches.',
                packs: [
                    { id: 'isalo', title: 'Isalo', subtitle: 'National Park', theme: 'Nature', meta: ['Hiking'] },
                    { id: 'baobabs', title: 'Avenue of the Baobabs', subtitle: 'Iconic landscape', theme: 'Signature', meta: ['Photography'] },
                ],
            },
        ],
    },
};

export default sectionsByLocale;
