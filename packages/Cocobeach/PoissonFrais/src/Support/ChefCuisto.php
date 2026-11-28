<?php

namespace Cocobeach\PoissonFrais\Support;

/**
 * Base de connaissances du Chef Cuisto : expert de la cuisine gabonaise et africaine.
 * Donne recettes, astuces de conservation, de cuisson et d'accompagnement
 * pour tirer le meilleur parti des poissons, fruits de mer et produits du terroir.
 */
class ChefCuisto
{
    public const QUICK_DEFAULT = [
        'Recette Mérou braisé',
        'Poisson à l\'étouffée',
        'Comment utiliser l\'odika ?',
        'Astuces anti-odeur de poisson',
        'Idées d\'accompagnements',
    ];

    /**
     * Retourne une réponse ['reply' => ..., 'quick_replies' => [...]] ou null si rien ne correspond.
     */
    public static function repondre(string $lower, string $prefixe = ''): ?array
    {
        return self::espece($lower, $prefixe) ?? self::sujet($lower, $prefixe);
    }

    /** Recette détaillée d'une espèce (poissons et fruits de mer du catalogue). */
    public static function espece(string $lower, string $prefixe = ''): ?array
    {
        foreach (self::especes() as $fiche) {
            if (self::contient($lower, $fiche['mots'])) {
                return self::formaterEspece($fiche, $prefixe);
            }
        }

        return null;
    }

    /** Conseil d'expert sur un produit du terroir, une technique ou une astuce de cuisine. */
    public static function sujet(string $lower, string $prefixe = ''): ?array
    {
        foreach (self::sujets() as $sujet) {
            if (self::contient($lower, $sujet['mots'])) {
                return [
                    'reply'         => $prefixe . "👨‍🍳 **Chef Cuisto · " . $sujet['titre'] . "**\n\n" . $sujet['texte'],
                    'quick_replies' => $sujet['suite'] ?? self::QUICK_DEFAULT,
                ];
            }
        }

        return null;
    }

    protected static function contient(string $lower, array $mots): bool
    {
        foreach ($mots as $m) {
            if (str_contains($lower, $m)) {
                return true;
            }
        }

        return false;
    }

    protected static function formaterEspece(array $f, string $prefixe): array
    {
        $texte = $prefixe . "👨‍🍳 **Chef Cuisto · " . $f['titre'] . "**\n\n"
            . "🐟 **Pourquoi cette méthode :**\n" . $f['pourquoi'] . "\n\n"
            . "🧂 **Ingrédients :**\n• " . implode("\n• ", $f['ingredients']) . "\n\n"
            . "🔥 **Préparation :**\n";

        foreach ($f['etapes'] as $i => $etape) {
            $texte .= ($i + 1) . '. ' . $etape . "\n";
        }

        $texte .= "\n🌟 **Le Secret du Chef :** " . $f['secret'] . "\n\n"
            . "🍌 **Accompagnements gabonais :** " . $f['accompagnements'];

        return ['reply' => $texte, 'quick_replies' => $f['suite'] ?? self::QUICK_DEFAULT];
    }

    /** Fiches des espèces du catalogue non couvertes par les recettes historiques. */
    protected static function especes(): array
    {
        return [
            [
                'mots' => ['mérou', 'merou'],
                'titre' => 'Mérou Braisé aux Aromates ou en Court-Bouillon',
                'pourquoi' => 'Le mérou est un poisson noble à la chair blanche, ferme et dense. Il supporte très bien la braise comme le mijotage : il ne se défait pas.',
                'ingredients' => ['1 mérou ou des tranches épaisses (1 kg)', '4 gousses d\'ail, gingembre frais, 1 oignon', 'Piment oiseau (entier ou pilé)', 'Citron vert, huile, sel, poivre', 'Tomates fraîches et persil ou ciboule'],
                'etapes' => ['Écaillez, videz et pratiquez des entailles profondes.', 'Frottez avec ail, gingembre, piment, sel et citron vert. Laissez mariner 30 à 45 minutes.', 'Braisez 10 à 12 minutes par face à feu doux, ou mijotez en court-bouillon avec tomates et oignon 20 minutes.'],
                'secret' => 'Chair ferme = marinade longue. Ne le retournez qu\'une seule fois pour garder la peau intacte.',
                'accompagnements' => 'Bananes plantains mûres frites, bobolo (bâton de manioc), riz blanc et sauce pimentée.',
            ],
            [
                'mots' => ['carangue', 'chinchard'],
                'titre' => 'Carangue Grillée à la Gabonaise',
                'pourquoi' => 'La carangue est un poisson semi-gras, savoureux et très économique. Elle est parfaite grillée entière ou en friture.',
                'ingredients' => ['Carangues entières (1 par personne)', 'Ail, gingembre, oignon, piment', 'Citron vert et un peu d\'huile', 'Sel et poivre'],
                'etapes' => ['Videz, écaillez et entaillez les flancs.', 'Marinez 20 minutes avec ail, gingembre, piment, citron et sel.', 'Grillez 7 à 8 minutes par face, en badigeonnant d\'huile.'],
                'secret' => 'Poisson gras = pas trop de matière grasse ajoutée. Sa propre graisse la rend juteuse sur la braise.',
                'accompagnements' => 'Manioc bouilli, alloco, sauce tomate piment pilée.',
            ],
            [
                'mots' => ['mulet'],
                'titre' => 'Mulet Braisé ou en Bouillon Épicé',
                'pourquoi' => 'Le mulet a une chair savoureuse, un peu grasse, qui adore les marinades relevées et la fumée de bois.',
                'ingredients' => ['Mulets entiers', 'Ail, gingembre, piment, oignon rouge', 'Citron vert, sel, huile', 'Persil ou ciboule'],
                'etapes' => ['Écaillez soigneusement (il a de grosses écailles) et videz.', 'Marinez 30 minutes avec les aromates et le citron.', 'Braisez 8 à 10 minutes par face, ou mijotez en bouillon 15 minutes.'],
                'secret' => 'Rincez-le au citron et au sel avant de le préparer pour effacer tout goût de vase.',
                'accompagnements' => 'Bananes plantains frites, bobolo, piment écrasé.',
            ],
            [
                'mots' => ['maquereau'],
                'titre' => 'Maquereau Grillé & Bien Relevé',
                'pourquoi' => 'Poisson bleu riche en oméga-3 : il se cuit vite, sur feu vif, avec des saveurs acides pour équilibrer sa richesse.',
                'ingredients' => ['Maquereaux frais', 'Ail, gingembre, piment', 'Citron vert, moutarde ou tomate', 'Huile, sel, poivre'],
                'etapes' => ['Videz et entaillez légèrement les flancs.', 'Marinez 15 minutes seulement (la chair est tendre).', 'Grillez 5 à 6 minutes par face à feu vif.'],
                'secret' => 'Mangez-le le jour même : le poisson bleu perd vite sa fraîcheur. Une pointe d\'acidité (citron, tomate) est indispensable.',
                'accompagnements' => 'Manioc, riz, salade de tomates et oignons.',
            ],
            [
                'mots' => ['alose', 'sardinelle'],
                'titre' => 'Alose Rôtie ou en Sauce Tomate Pimentée',
                'pourquoi' => 'L\'alose est un poisson gras et fin, riche en saveur mais plein d\'arêtes : on la cuit longtemps ou on la rôtit croustillante.',
                'ingredients' => ['Aloses entières', 'Oignon, tomates, ail, gingembre', 'Piment, sel, huile', 'Citron vert'],
                'etapes' => ['Écaillez, videz et salez 15 minutes.', 'Faites revenir oignon, ail et tomates 10 minutes pour la sauce.', 'Ajoutez l\'alose, couvrez et laissez mijoter 15 minutes, ou rôtissez-la au four 20 minutes.'],
                'secret' => 'Une cuisson longue et douce attendrit les petites arêtes. Servez avec du citron vert pour casser le gras.',
                'accompagnements' => 'Riz blanc, bananes plantains vapeur, manioc.',
            ],
            [
                'mots' => ['poisson-banane', 'poisson banane', 'marlot', 'éperlan', 'eperlan'],
                'titre' => 'Petits Poissons Frits Croustillants',
                'pourquoi' => 'Les petits poissons dorés se mangent entiers, avec les arêtes, après une friture très chaude qui les rend croquants.',
                'ingredients' => ['Petits poissons entiers', 'Farine ou semoule de maïs', 'Sel, poivre, piment en poudre', 'Huile de friture et citron vert'],
                'etapes' => ['Nettoyez, séchez très bien au papier absorbant.', 'Assaisonnez et roulez dans la farine.', 'Frites en bain chaud (180 °C) 3 à 4 minutes, jusqu\'à dorure.'],
                'secret' => 'Séchez-les parfaitement et n\'en mettez pas trop à la fois : l\'huile reste chaude et ils deviennent croustillants.',
                'accompagnements' => 'Alloco, sauce pimentée tomate-oignon, manioc.',
            ],
            [
                'mots' => ['mâchoiron', 'machoiron', 'machoir'],
                'titre' => 'Mâchoiron en Soupe ou au Court-Bouillon (spécialité de Cocobeach)',
                'pourquoi' => 'Le mâchoiron est un poisson-chat de lagune à la chair douce et riche : idéal en soupe pimentée ou en braisé.',
                'ingredients' => ['Mâchoiron en tronçons', 'Tomates, oignons, ail, gingembre', 'Piment entier (sans le percer)', 'Feuilles de basilic africain, citron vert, sel'],
                'etapes' => ['Rincez le mâchoiron au citron et au sel pour enlever le limon.', 'Faites revenir oignon, ail et tomates, mouillez d\'eau.', 'Plongez le poisson et le piment : 15 à 20 minutes à feu doux.'],
                'secret' => 'Le rinçage au citron et au sel est essentiel pour supprimer l\'odeur de vase. Évitez de remuer pour ne pas casser la chair.',
                'accompagnements' => 'Bobolo trempé dans le bouillon, plantains bouillis, manioc.',
            ],
            [
                'mots' => ['tilapia'],
                'titre' => 'Tilapia Braisé Façon Gabonaise',
                'pourquoi' => 'Le tilapia est un poisson d\'eau douce à la chair blanche et douce, classique du braisé africain.',
                'ingredients' => ['Tilapias entiers', 'Ail, gingembre, oignon, piment', 'Citron vert, huile, sel', 'Tomates et ciboule pour la farce'],
                'etapes' => ['Écaillez, videz et entaillez en losanges.', 'Marinez 30 minutes (ail, gingembre, piment, citron, sel).', 'Farcissez de tomates et d\'oignons, braisez 10 minutes par face.'],
                'secret' => 'Les entailles en losanges font pénétrer la marinade et évitent que la peau n\'éclate.',
                'accompagnements' => 'Bananes plantains frites, bobolo, piment écrasé.',
            ],
            [
                'mots' => ['carpe'],
                'titre' => 'Carpe en Sauce ou Braisée',
                'pourquoi' => 'La carpe a une chair tendre et douce. Elle est excellente en sauce mijotée ou braisée avec des aromates puissants.',
                'ingredients' => ['Carpe en tronçons ou entière', 'Oignons, tomates, ail, gingembre', 'Piment, citron vert', 'Sel et huile'],
                'etapes' => ['Rincez au citron et au sel pour enlever le goût de vase.', 'Faites revenir les aromates puis ajoutez le poisson.', 'Mijotez 20 minutes à feu doux sans trop remuer.'],
                'secret' => 'Le jus de citron, le gingembre et le piment masquent complètement le goût de vase des poissons d\'eau douce.',
                'accompagnements' => 'Riz, plantains bouillis, manioc.',
            ],
            [
                'mots' => ['pangasius'],
                'titre' => 'Pangasius Doux et Moelleux',
                'pourquoi' => 'Le pangasius est sans arêtes, très doux : il prend toutes les saveurs et cuit rapidement.',
                'ingredients' => ['Filets de pangasius', 'Ail, gingembre, curcuma ou piment doux', 'Citron vert, huile, sel', 'Tomates et oignons'],
                'etapes' => ['Séchez bien les filets et assaisonnez.', 'Saisissez 3 minutes par face dans l\'huile chaude.', 'Ajoutez une sauce tomate-oignon et laissez mijoter 5 minutes.'],
                'secret' => 'Chair neutre = marinade bien parfumée. Ne le surcuisez pas, il deviendrait pâteux.',
                'accompagnements' => 'Riz blanc, plantains vapeur, légumes sautés.',
            ],
            [
                'mots' => ['poisson fumé', 'poisson fume', 'sardine fumée', 'sardine fumee', 'fumé', 'fumage'],
                'titre' => 'Poisson Fumé : Le Parfum des Grandes Sauces Gabonaises',
                'pourquoi' => 'Le poisson fumé est la base aromatique de nombreuses sauces gabonaises : feuilles de manioc (saka-saka), gombo, odika, nyembwe.',
                'ingredients' => ['Poisson fumé (1 à 2 pièces)', 'Feuilles pilées (manioc, gombo, ou sauce choisie)', 'Oignon, ail, piment', 'Huile de palme ou arachide'],
                'etapes' => ['Trempez le poisson fumé 10 minutes dans l\'eau chaude pour le nettoyer et le ramollir.', 'Retirez la peau trop sèche et les arêtes les plus grosses.', 'Ajoutez-le à la sauce 20 minutes avant la fin pour que la saveur fumée infuse.'],
                'secret' => 'Ne le faites pas bouillir trop longtemps : il perdrait son parfum. Ajoutez-le en fin de cuisson.',
                'accompagnements' => 'Bobolo, manioc, plantains bouillis, riz.',
            ],
            [
                'mots' => ['langouste'],
                'titre' => 'Langouste Grillée au Beurre d\'Ail',
                'pourquoi' => 'La langouste est un mets de fête : sa chair ferme et sucrée se grille simplement pour exalter son goût de mer.',
                'ingredients' => ['Langoustes entières', 'Beurre ou huile', 'Ail, persil, citron vert', 'Piment doux, sel, poivre'],
                'etapes' => ['Fendez-les en deux dans la longueur.', 'Badigeonnez de beurre d\'ail et de citron.', 'Grillez 6 à 8 minutes chair vers le haut, puis 2 minutes côté carapace.'],
                'secret' => 'Ne dépassez jamais 10 minutes de cuisson : la chair devient caoutchouteuse.',
                'accompagnements' => 'Riz parfumé, plantain mûr grillé, salade de crudités.',
            ],
            [
                'mots' => ['huître', 'huitre'],
                'titre' => 'Huîtres Fraîches, Gratinées ou Pochées',
                'pourquoi' => 'Les huîtres se dégustent crues pour leur fraîcheur iodée, ou gratinées pour une version chaude très parfumée.',
                'ingredients' => ['Huîtres fraîches', 'Citron vert', 'Échalote, ail, persil', 'Chapelure ou fromage (optionnel), piment doux'],
                'etapes' => ['Ouvrez les huîtres juste avant de les servir.', 'Crues : un filet de citron vert et un peu d\'échalote.', 'Gratinées : garnissez d\'ail, persil et chapelure, 5 minutes sous le grill.'],
                'secret' => 'Une huître bien fermée et lourde est fraîche. Jetez toute huître ouverte avant cuisson.',
                'accompagnements' => 'Pain grillé, salade, vin blanc sec ou boisson fraîche.',
            ],
        ];
    }

    /** Conseils d'expert sur les produits du terroir, techniques et astuces de cuisine. */
    protected static function sujets(): array
    {
        return [
            [
                'mots' => ['étouffée', 'etouffee', 'feuille de bananier', 'feuilles de bananier', 'papillote'],
                'titre' => 'Poisson à l\'Étouffée en Feuille de Bananier',
                'texte' => "🌿 **Principe :** le poisson cuit dans sa propre vapeur, enveloppé dans une feuille de bananier. C'est l'une des techniques africaines les plus savoureuses.\n\n"
                    . "🧂 **Ingrédients :** poisson entier ou en tronçons, oignon, tomate, ail, gingembre, piment, citron vert, huile, sel, feuilles de bananier (passées 30 secondes à la flamme pour les assouplir).\n\n"
                    . "🔥 **Étapes :**\n1. Marinez le poisson 30 minutes.\n2. Déposez-le sur la feuille avec oignons, tomates et piment.\n3. Fermez bien en papillote et ficelez.\n4. Cuisez 25 à 30 minutes sur braises douces ou au four.\n\n"
                    . "🌟 **Secret :** ne l'ouvrez qu'au moment de servir pour garder tout le parfum.",
                'suite' => ['Comment utiliser l\'odika ?', 'Recette Mérou braisé', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['odika', 'chocolat africain', 'mangue sauvage'],
                'titre' => 'L\'Odika : le Chocolat Africain',
                'texte' => "🥜 L'**odika** (ou chocolat africain) est une pâte épaisse issue des graines de mangue sauvage. C'est un trésor de la cuisine gabonaise.\n\n"
                    . "🍽️ **Comment l'utiliser :** diluez-en 2 à 3 cuillères dans un bouillon chaud pour obtenir une sauce onctueuse, à servir sur du poisson (surtout fumé ou braisé), du poulet ou des tubercules.\n\n"
                    . "🌟 **Conseils :**\n• Faites-la fondre doucement, sans bouillir fort.\n• Ajoutez-la en fin de cuisson pour garder son parfum.\n• Elle se marie très bien avec le poisson fumé et le piment.\n• Gardez-la dans un endroit frais et sec, bien emballée.",
                'suite' => ['Poisson à l\'étouffée', 'Poisson fumé aux sauces', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['nyembwe', 'nyemboué', 'nyembwé', 'noix de palme', 'huile de palme', 'moambé', 'moamba'],
                'titre' => 'Le Nyembwe : la Sauce à la Noix de Palme',
                'texte' => "🥥 Le **nyembwe** (ou nyemboué) est la sauce emblématique du Gabon, préparée à partir de la pulpe de noix de palme.\n\n"
                    . "🧂 **Base :** noix de palme (pulpe extraite et filtrée), ail, oignon, piment, sel. Souvent préparé avec du poulet, mais le poisson (capitaine, mâchoiron, poisson fumé) s'y marie très bien.\n\n"
                    . "🔥 **Conseils :**\n• Laissez mijoter doucement 30 à 45 minutes jusqu'à ce que l'huile remonte à la surface.\n• Ajoutez le poisson 15 minutes avant la fin pour ne pas qu'il se défasse.\n• Réchauffée, la sauce est encore meilleure le lendemain.\n\n"
                    . "🍌 **Service :** riz, bobolo, plantain ou manioc.",
                'suite' => ['Comment utiliser l\'odika ?', 'Poisson fumé aux sauces', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['saka', 'sakasaka', 'feuilles de manioc', 'feuille de manioc'],
                'titre' => 'Saka-Saka : Feuilles de Manioc Pilées',
                'texte' => "🌿 Le **saka-saka** est un plat de feuilles de manioc pilées, très répandu en Afrique centrale.\n\n"
                    . "🧂 **Ingrédients :** feuilles de manioc finement pilées, poisson fumé ou frais, oignon, ail, piment, huile de palme, sel.\n\n"
                    . "🔥 **Conseils :**\n• Faites cuire les feuilles longtemps (45 min à 1 h) : elles doivent être tendres et perdre leur amertume.\n• Ajoutez le poisson fumé en cours de cuisson pour qu'il parfume la sauce.\n• Terminez avec un filet d'huile de palme.\n\n"
                    . "🍌 **Service :** riz, bobolo ou plantain bouilli.",
                'suite' => ['Poisson fumé aux sauces', 'Comment utiliser l\'odika ?', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['bobolo', 'bâton de manioc', 'baton de manioc', 'chikwangue', 'manioc'],
                'titre' => 'Le Manioc et le Bobolo : Bien les Servir',
                'texte' => "🍠 Le **bobolo** (bâton de manioc) est l'accompagnement roi de la cuisine gabonaise.\n\n"
                    . "🌟 **Conseils :**\n• Servez-le tiède ou réchauffé à la vapeur, jamais sec.\n• Pour le réchauffer : 5 minutes à la vapeur dans sa feuille.\n• Il est parfait avec les sauces onctueuses et les bouillons de poisson.\n• Le manioc bouilli peut se déguster seul avec une sauce piment.\n• Le bobolo se conserve 2 à 3 jours au frais, bien enveloppé.\n\n"
                    . "🐟 **Accords idéaux :** poisson braisé, soupe de poisson, saka-saka, nyembwe.",
                'suite' => ['Idées d\'accompagnements', 'Recette Mérou braisé', 'Poisson fumé aux sauces'],
            ],
            [
                'mots' => ['plantain', 'alloco', 'banane'],
                'titre' => 'Plantains : Alloco, Bouilli ou Grillé',
                'texte' => "🍌 Le **plantain** se cuisine à toutes les maturités :\n\n"
                    . "• **Vert (ferme)** : bouilli ou en chips, goût neutre, parfait avec les sauces.\n• **Mi-mûr (jaune)** : frit en rondelles, croustillant et légèrement sucré.\n• **Très mûr (taches noires)** : alloco doré, sucré et fondant.\n\n"
                    . "🌟 **Astuces :**\n• Pour l'alloco, coupez en biais et frites à feu moyen pour une belle dorure.\n• Un peu de sel et de piment avant la cuisson relève le goût.\n• Les plantains bouillis se mangent chauds avec du poisson en sauce.",
                'suite' => ['Idées d\'accompagnements', 'Recette Mérou braisé', 'Poisson à l\'étouffée'],
            ],
            [
                'mots' => ['piment', 'épice', 'epice', 'épices', 'epices', 'assaisonn', 'poivre', 'gingembre', 'citronnelle'],
                'titre' => 'Piment, Gingembre & Épices du Gabon',
                'texte' => "🌶️ **Les épices clés de la cuisine gabonaise :**\n\n"
                    . "• **Piment oiseau :** très fort, à utiliser avec parcimonie. Laissez-le entier dans les bouillons pour parfumer sans brûler.\n• **Gingembre frais :** relève et adoucit l'odeur du poisson. Râpé dans les marinades.\n• **Ail & oignon :** la base de toutes les marinades.\n• **Citronnelle :** parfum frais pour les poissons blancs grillés.\n• **Poivre blanc / poivre de Penja :** élégant sur les poissons nobles.\n\n"
                    . "🌟 **Astuce :** pilez ail, gingembre et piment ensemble au mortier : la pâte obtenue pénètre mieux la chair.",
                'suite' => self::QUICK_DEFAULT,
            ],
            [
                'mots' => ['odeur', 'sent mauvais', 'goût de vase', 'gout de vase', 'vase'],
                'titre' => 'Éliminer l\'Odeur de Poisson et le Goût de Vase',
                'texte' => "🍋 **Astuces d'expert :**\n\n"
                    . "• **Citron vert + sel :** frottez le poisson 5 minutes, puis rincez : ça neutralise l'odeur.\n• **Gingembre et ail :** dans la marinade, ils couvrent les odeurs de vase.\n• **Poisson d'eau douce (tilapia, carpe, mâchoiron) :** rincez-le abondamment au citron et au sel avant la cuisson.\n• **Mains et planche :** frottez avec du citron ou du marc de café.\n• **Un poisson vraiment frais ne sent presque rien** : il a une odeur douce de mer.",
                'suite' => ['Comment conserver le poisson ?', 'Recette Mérou braisé', 'Poisson à l\'étouffée'],
            ],
            [
                'mots' => ['fraîcheur', 'fraicheur', 'reconnaître', 'reconnaitre', 'poisson frais ?', 'bien frais'],
                'titre' => 'Reconnaître un Poisson Frais',
                'texte' => "👀 **Les 5 signes d'un poisson frais :**\n\n"
                    . "1. **Œil** : brillant, bombé et clair (pas trouble ni enfoncé).\n2. **Branchies** : rouge vif, sans mucus.\n3. **Chair** : ferme, elle reprend sa forme quand on appuie dessus.\n4. **Odeur** : douce et marine, jamais forte ni ammoniaquée.\n5. **Écailles** : brillantes et bien adhérentes.\n\n"
                    . "🌟 Les poissons de Cocobeach sont mis sous glace dès l'accostage : cuisinez-les dans les 24 à 48 heures.",
                'suite' => ['Comment conserver le poisson ?', 'Astuces anti-odeur de poisson', 'Recette Mérou braisé'],
            ],
            [
                'mots' => ['conserv', 'congél', 'congel', 'décongel', 'decongel', 'garder', 'frigo', 'réfrigér', 'refriger'],
                'titre' => 'Bien Conserver et Décongeler le Poisson',
                'texte' => "🧊 **Conservation :**\n\n"
                    . "• **Frais** : sur glace pilée au réfrigérateur (0 à 2 °C), 24 à 48 heures maximum.\n• **Congélation** : videz, nettoyez, séchez, emballez bien serré. Jusqu'à 3 mois.\n• **Poisson cuit** : 24 heures au frais, dans une boîte fermée.\n• **Poisson fumé** : endroit sec et aéré, ou au frigo pour plus longtemps.\n\n"
                    . "🌡️ **Décongélation :** toujours au réfrigérateur, la veille, jamais à température ambiante. Ne recongelez jamais un poisson décongelé.",
                'suite' => ['Reconnaître un poisson frais', 'Astuces anti-odeur de poisson', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['accompagn', 'servir', 'avec quoi', 'garniture'],
                'titre' => 'Idées d\'Accompagnements Africains',
                'texte' => "🍽️ **Associer le poisson à la gabonaise :**\n\n"
                    . "• **Braisé / grillé** : alloco, bobolo, manioc, sauce piment-tomate pilée.\n• **En bouillon / soupe** : bâton de manioc, plantain bouilli, igname.\n• **En sauce (nyembwe, odika)** : riz blanc, bobolo, plantain.\n• **Frit** : alloco, piment écrasé, salade de tomates-oignons.\n• **Fruits de mer** : riz parfumé, plantain mûr grillé, salade fraîche.\n\n"
                    . "🌍 **Autres inspirations africaines :** attiéké (Côte d'Ivoire), riz au gras, sauce graine, yassa au citron et à l'oignon (Sénégal).",
                'suite' => self::QUICK_DEFAULT,
            ],
            [
                'mots' => ['marinade', 'mariner', 'mariné'],
                'titre' => 'La Marinade Gabonaise de Base',
                'texte' => "🧂 **Pour 1 kg de poisson :**\n\n"
                    . "• 4 gousses d'ail + 2 cm de gingembre\n• 1 piment oiseau\n• Jus de 2 citrons verts\n• 3 c. à soupe d'huile\n• Sel, poivre\n• 1 oignon et ciboule pour la farce\n\n"
                    . "🔥 **Méthode :** pilez ail, gingembre et piment, mélangez au citron, huile et sel. Frottez le poisson (entailles comprises) et laissez reposer **30 à 45 minutes au frais**.\n\n"
                    . "🌟 **Secret :** plus le poisson est ferme (mérou, capitaine, dorade), plus la marinade peut reposer longtemps. Les poissons fins (sole, maquereau) : 15 minutes maximum.",
                'suite' => ['Recette Mérou braisé', 'Poisson à l\'étouffée', 'Astuces anti-odeur de poisson'],
            ],
            [
                'mots' => ['gombo', 'aubergine', 'légume', 'legume', 'épinard', 'epinard'],
                'titre' => 'Légumes & Feuilles de la Cuisine Gabonaise',
                'texte' => "🥬 **À associer au poisson :**\n\n"
                    . "• **Gombo** : sauce liante, parfaite avec poisson fumé. Coupez-le en rondelles fines.\n• **Feuilles de manioc (saka-saka)** : pilées et mijotées longuement.\n• **Aubergines africaines** : sautées avec oignon et tomate.\n• **Oignons et tomates** : base de toutes les sauces.\n\n"
                    . "🌟 **Astuce :** ajoutez toujours un peu d'acidité (citron, tomate) pour équilibrer la richesse des sauces au poisson fumé.",
                'suite' => ['Poisson fumé aux sauces', 'Saka-saka', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['safou', 'atanga', 'arachide', 'cacahuète', 'cacahuete', 'pâte d\'arachide'],
                'titre' => 'Safou, Arachide & Produits du Terroir',
                'texte' => "🥜 **Quelques produits à connaître :**\n\n"
                    . "• **Safou (atanga)** : fruit de saison qu'on mange tiède, ramolli à l'eau chaude, souvent avec du maïs ou du manioc.\n• **Pâte d'arachide** : épaissit et parfume les sauces de poisson ou de poulet (mafé, sauce graine).\n• **Huile de palme** : donne couleur et goût aux sauces. À chauffer doucement pour ne pas l'altérer.\n\n"
                    . "🌟 **Astuce :** une cuillère de pâte d'arachide dans un bouillon de poisson le rend plus onctueux et plus profond en goût.",
                'suite' => self::QUICK_DEFAULT,
            ],
            [
                'mots' => ['bouillon', 'soupe', 'court-bouillon', 'court bouillon', 'pépé', 'pepe'],
                'titre' => 'Réussir un Bouillon ou une Soupe de Poisson',
                'texte' => "🍲 **Les règles d'or :**\n\n"
                    . "1. **Base aromatique** : oignon, ail, gingembre, tomate, revenus quelques minutes.\n2. **Eau frémissante** : jamais d'ébullition forte, qui trouble le bouillon et casse la chair.\n3. **Piment entier non percé** : il parfume sans brûler.\n4. **Le poisson en dernier** : 15 à 20 minutes seulement.\n5. **Citron vert** pressé dans le bol, au moment de servir.\n\n"
                    . "🐟 **Meilleurs poissons :** bossu, mâchoiron, capitaine, mérou (chairs fermes).",
                'suite' => ['Recette Bossu', 'Poisson à l\'étouffée', 'Idées d\'accompagnements'],
            ],
            [
                'mots' => ['végétar', 'vegetar', 'allerg', 'bébé', 'bebe', 'enfant', 'sans piment'],
                'titre' => 'Adapter les Recettes (Enfants, Piment, Allergies)',
                'texte' => "👶 **Conseils pratiques :**\n\n"
                    . "• **Pour les enfants :** remplacez le piment par du poivron doux ou du paprika, et retirez soigneusement les arêtes (pangasius, sole, capitaine sont idéaux).\n• **Sans piment :** gardez ail, gingembre et citron vert, très aromatiques.\n• **Allergies :** vérifiez toujours les crustacés (gambas, langoustes, crabes) et le poisson fumé selon les besoins.\n• **Plus léger :** préférez la cuisson à l'étouffée ou en papillote, avec peu d'huile.",
                'suite' => self::QUICK_DEFAULT,
            ],
        ];
    }
}
