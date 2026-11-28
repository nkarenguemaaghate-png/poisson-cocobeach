<?php

namespace Cocobeach\PoissonFrais\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';
    protected $guarded = [];

    /**
     * Les espèces « supprimées » mais liées à des commandes passées sont archivées
     * (archive = true) : elles disparaissent du catalogue et de la boutique,
     * mais l'historique des commandes reste intact.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('actif', function ($query) {
            $query->where('produits.archive', false);
        });
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function arrivages()
    {
        return $this->hasMany(Arrivage::class, 'produit_id');
    }

    public function arrivagesActifs()
    {
        return $this->hasMany(Arrivage::class, 'produit_id')
            ->whereIn('statut', ['disponible', 'annoncé'])
            ->where('quantite_disponible', '>', 0)
            ->orderByRaw(" CASE WHEN statut = 'disponible' THEN 0 ELSE 1 END ")
            ->orderByDesc('arrive_le');
    }

    public function getArrivagePrincipalAttribute(): ?Arrivage
    {
        if ($this->relationLoaded('arrivagesActifs')) {
            return $this->arrivagesActifs->first();
        }

        return $this->arrivagesActifs()->first();
    }

    /**
     * Dictionnaire complet des caractéristiques et fiches détaillées des 13 espèces de Cocobeach.
     */
    public static function specsDictionnaire(): array
    {
        return [
            'Capitaine' => [
                'nom_scientifique'      => 'Polydactylus quadrifilis (Barbu géant d\'Afrique)',
                'surnom'                => 'Le roi noble des poissons du Gabon',
                'description'           => 'Le Capitaine est le poisson le plus prestigieux et recherché des tables gabonaises. Capturé au large de Cocobeach, sa chair blanche nacrée est reconnue pour sa texture feuilletée exceptionnelle et son absence totale d\'arêtes gênantes.',
                'texture_chair'         => 'Blanche, ferme, floconneuse, d\'une grande délicatesse en bouche.',
                'zone_peche'            => 'Baie de Corisco et estuaire de la Mondah (Cocobeach, Gabon)',
                'methode_peche'         => 'Pêche artisanale en pirogue locale, filets maillants et palangre côtière.',
                'conseils_cuisson'      => 'Braisé au charbon de bois avec marinade locale (ail, gingembre, piment oiseau, tomate et citron), en médaillons au four, en carpaccio très frais ou au court-bouillon.',
                'accompagnements'       => 'Bâton de manioc (chikwangue), bananes plantains frites (alloco) et sauce pimentée.',
                'options_preparation'   => ['Entier éviscéré', 'Vidé, écaillé et paré', 'Découpé en épaisses darnes prêtes à braiser'],
                'conservation'          => 'Glace pilée alimentaire (0°C à +2°C). À consommer sous 48h ou congeler dès réception.'
            ],
            'Sole' => [
                'nom_scientifique'      => 'Cynoglossus senegalensis (Sole tigrée du Golfe de Guinée)',
                'surnom'                => 'La finesse et la douceur des fonds sableux',
                'description'           => 'La Sole de Cocobeach est pêchée sur les fonds sableux propres de l\'Atlantique. Sa chair fine et très tendre se détache d\'un seul geste de son arête dorsale, ce qui en fait le poisson préféré des enfants et des gourmets.',
                'texture_chair'         => 'Très fine, blanche, fondante, délicate et sans arêtes secondaires.',
                'zone_peche'            => 'Bancs de sable côtiers de Cocobeach (Gabon)',
                'methode_peche'         => 'Filets trémails artisanaux sélectifs posés par les pêcheurs de marée.',
                'conseils_cuisson'      => 'À la poêle au beurre doux persillé et citronné (Sole meunière), roulée en filets à la vapeur douce, ou grillée légèrement sur plaque chaude.',
                'accompagnements'       => 'Pommes de terre sautées, riz blanc parfumé, purée d\'igname.',
                'options_preparation'   => ['Entière avec peau', 'Dépecée et éviscérée prête à cuire', 'Filets levés'],
                'conservation'          => 'Maintenue au frais entre 0°C et +2°C. Cuisson recommandée dans les 48h.'
            ],
            'Dorade' => [
                'nom_scientifique'      => 'Spondyliosoma cantharus / Sparus aurata (Dorade de mer)',
                'surnom'                => 'La reine argentée de l\'Atlantique',
                'description'           => 'Reconnaissable à ses écailles scintillantes et son regard vif, la Dorade de Cocobeach est capturée aux abords des récifs rocheux. C\'est un poisson noble, charnu et extrêmement savoureux.',
                'texture_chair'         => 'Nacrée, juteuse, dense et naturellement parfumée.',
                'zone_peche'            => 'Récifs marins et passes de Cocobeach (Gabon)',
                'methode_peche'         => 'Ligne de fond traditionnelle et filets côtiers sélectifs.',
                'conseils_cuisson'      => 'Braisée entière au barbecue au charbon de bois incisée avec marinade gabonaise, ou rôtie au four en croûte de gros sel.',
                'accompagnements'       => 'Riz cantonnais local, bananes bouillies, frites de patate douce.',
                'options_preparation'   => ['Entière écaillée et vidée', 'Incisions faites pour le barbecue', 'En darnes'],
                'conservation'          => 'Sous chaîne du froid contrôlée (0°C à +2°C) avec glace pilée.'
            ],
            'Bossu' => [
                'nom_scientifique'      => 'Pseudotolithus elongatus (Otolithe bossu / Courbine)',
                'surnom'                => 'Le grand classique des familles gabonaises',
                'description'           => 'Le Bossu est le poisson le plus populaire et convivial de Libreville. Débarqué frais chaque matin à Cocobeach, il se prête à toutes les sauces et marinades grâce à sa chair tendre qui s\'imprègne à merveille des épices.',
                'texture_chair'         => 'Moelleuse, floconneuse, généreuse et très savoureuse.',
                'zone_peche'            => 'Eaux côtières et estuaire de la Mondah (Cocobeach)',
                'methode_peche'         => 'Pirogues côtières artisanales à filet dérivant.',
                'conseils_cuisson'      => 'Idéal pour le bouillon de poisson traditionnel (ail, gingembre, piment, tomate fraîche), frit croustillant à l\'huile chaude, ou braisé.',
                'accompagnements'       => 'Manioc trempé, bouillie de manioc, bananes mûres frites.',
                'options_preparation'   => ['Entier écaillé et vidé', 'Tronçonné pour bouillon', 'Tranché pour friture'],
                'conservation'          => 'Glacière isotherme (0°C à +2°C). Préparation le jour même conseillée.'
            ],
            'Bar' => [
                'nom_scientifique'      => 'Dicentrarchus punctatus (Bar tacheté / Loup de mer)',
                'surnom'                => 'Le poisson noble des grandes réceptions',
                'description'           => 'Poisson prédateur aux formes fuselées, le Bar de Cocobeach offre une chair blanche très pure, d\'une texture délicate et raffinée, idéale pour les repas gastronomiques.',
                'texture_chair'         => 'Blanche, ferme, floconneuse et très peu grasse.',
                'zone_peche'            => 'Zones de ressac et roches côtières de Cocobeach',
                'methode_peche'         => 'Pêche à la ligne et palangres côtières artisanales.',
                'conseils_cuisson'      => 'En papillote au four avec fines herbes et rondelles de citron vert, rôti entier au four à l\'huile d\'olive, ou grillé sur braises douces.',
                'accompagnements'       => 'Riz basmati parfumé, légumes vapeur au beurre, alloco.',
                'options_preparation'   => ['Entier écaillé et vidé', 'Levé en filets avec peau', 'Prêt à braiser'],
                'conservation'          => 'Conserver au frais entre 0°C et +2°C.'
            ],
            'Béquine' => [
                'nom_scientifique'      => 'Sphyraena barracuda (Bécune / Grand Barracuda)',
                'surnom'                => 'Le steak musclé de l\'océan',
                'description'           => 'La Béquine est un poisson vigoureux à la silhouette élancée. Sa chair très dense et compacte rappelle la texture d\'un filet de viande blanche, offrant une excellente tenue à la braise.',
                'texture_chair'         => 'Très ferme, musclée, compacte, sans arêtes intérieures gênantes.',
                'zone_peche'            => 'Plateaux marins et hauturier de Cocobeach',
                'methode_peche'         => 'Pêche artisanale à la traîne en pirogue rapide.',
                'conseils_cuisson'      => 'En darnes épaisses braisées au charbon de bois avec sauce piquante, en brochettes marinées avec poivrons et oignons, ou panée.',
                'accompagnements'       => 'Manioc pilé, alloco croustillant et sauce moutarde oignons.',
                'options_preparation'   => ['Darnes épaisses (steaks)', 'Tronçons pour barbecue', 'Entière vidée'],
                'conservation'          => 'Glacière isotherme hermétique (0°C à +2°C).'
            ],
            'Crabes de mer' => [
                'nom_scientifique'      => 'Cardisoma armatum / Callinectes amnicola',
                'surnom'                => 'Les délices iodés des mangroves de Cocobeach',
                'description'           => 'Nos crabes sont capturés dans les mangroves et criques salées de Cocobeach. Sélectionnés vivants pour garantir des pinces pleines de chair et un corail très parfumé.',
                'texture_chair'         => 'Charnue, filandreuse, naturellement sucrée et profondément iodée.',
                'zone_peche'            => 'Mangroves et chenaux côtiers de Cocobeach',
                'methode_peche'         => 'Casiers et nasses en bois tressé traditionnels.',
                'conseils_cuisson'      => 'En soupe traditionnelle épicée au piment vert, en sauce arachide onctueuse, ou cuits à la vapeur d\'eau de mer avec citron vert.',
                'accompagnements'       => 'Riz blanc, bâton de manioc, igname bouillie.',
                'options_preparation'   => ['Vivants triés', 'Brossés et nettoyés prêts à cuire'],
                'conservation'          => 'Maintenus vivants en caissettes humides aérées jusqu\'à la livraison.'
            ],
            'Crabes farcis' => [
                'nom_scientifique'      => 'Spécialité culinaire artisanale de Cocobeach',
                'surnom'                => 'L\'entrée de fête par excellence',
                'description'           => 'Confectionnés à la main par les femmes du débarcadère de Cocobeach avec la chair de crabes frais décortiquée le matin même, rehaussée de cives, oignons doux, piment végétarien et aromates du terroir.',
                'texture_chair'         => 'Farce moelleuse, juteuse, dorée et croustillante en surface.',
                'zone_peche'            => 'Préparation artisanale fraîche du débarcadère de Cocobeach',
                'methode_peche'         => 'Crabes issus de la pêche côtière locale.',
                'conseils_cuisson'      => 'Prêt à réchauffer : 10 à 12 minutes au four préchauffé à 180°C. Servir brûlant avec un trait de jus de citron vert frais.',
                'accompagnements'       => 'Salade croquante, pain toasté, vin blanc frais ou jus de gingembre.',
                'options_preparation'   => ['En carapaces naturelles prêtes à gratiner'],
                'conservation'          => 'Glacière isotherme (0°C à +3°C). À cuire le jour même ou le lendemain.'
            ],
            'Petites crevettes de mer' => [
                'nom_scientifique'      => 'Parapenaeopsis atlantica (Crevettes côtières)',
                'surnom'                => 'La fraîcheur rose de la marée',
                'description'           => 'Débarquées au lever du jour à Cocobeach, ces crevettes fraîches non traitées possèdent une carapace brillante et translucide. Leur saveur marine pure relève tous vos plats.',
                'texture_chair'         => 'Croquante, élastique et délicatement juteuse.',
                'zone_peche'            => 'Estuaire de la Mondah et littoral de Cocobeach',
                'methode_peche'         => 'Filets côtiers fins de marée basse.',
                'conseils_cuisson'      => 'Sautées vives 3 minutes à la poêle avec huile, ail pilé, persil et piment, dans un riz sauté au poisson ou dans un court-bouillon marin.',
                'accompagnements'       => 'Riz blanc parfumé, nouilles sautées, alloco.',
                'options_preparation'   => ['Entières fraîches avec tête', 'Étêtées prêtes à sauter'],
                'conservation'          => 'Sous lit de glace pilée (0°C à +2°C).'
            ],
            'Gambas' => [
                'nom_scientifique'      => 'Penaeus monodon (Crevette géante tigrée de mer)',
                'surnom'                => 'Les reines géantes de la Baie de Corisco',
                'description'           => 'Capturées au large de Cocobeach, ces gambas de taille royale se remarquent par leur stature imposante et leur chair volumineuse, digne des plus grands buffets de fruits de mer.',
                'texture_chair'         => 'Dense, très charnue, ferme et fondante à la fois.',
                'zone_peche'            => 'Eaux profondes du littoral de Cocobeach et Baie de Corisco',
                'methode_peche'         => 'Filets sélectifs par pirogues de haute mer.',
                'conseils_cuisson'      => 'Fendues sur le dos et grillées au charbon arrosées de beurre à l\'ail, flambées au rhum à la poêle, ou en brochettes géantes.',
                'accompagnements'       => 'Riz créole safrané, bananes plantains rôties, salade d\'avocat.',
                'options_preparation'   => ['Entières crues', 'Fendues en papillon prêtes à griller'],
                'conservation'          => 'Glacière hermétique sous zéro (0°C à +2°C).'
            ],
            'Langoustes' => [
                'nom_scientifique'      => 'Panulirus regius (Langouste royale verte)',
                'surnom'                => 'Le joyau suprême de l\'océan',
                'description'           => 'Le produit d\'exception de Cocobeach. Pêchée sur les fonds rocheux marins, la Langouste royale offre une queue charnue d\'une texture sublime, réservée aux moments inoubliables.',
                'texture_chair'         => 'Très dense, noble, généreuse et profondément raffinée.',
                'zone_peche'            => 'Plateaux rocheux sous-marins au large de Cocobeach',
                'methode_peche'         => 'Pêche artisanale en plongée et casiers profonds.',
                'conseils_cuisson'      => 'Fendue en deux dans la longueur, badigeonnée d\'un beurre aillé épicé et passée sous le gril du four ou sur les braises 8 minutes côté carapace puis 2 minutes côté chair.',
                'accompagnements'       => 'Riz jasmin, légumes glacés, mousseline de patate douce.',
                'options_preparation'   => ['Entière sous glace', 'Fendue en deux prête à cuire'],
                'conservation'          => 'Glace pilée constante (0°C à +2°C).'
            ],
            'Sardine fraîche' => [
                'nom_scientifique'      => 'Sardinella maderensis (Grande sardine côtière)',
                'surnom'                => 'L\'argent étincelant du débarcadère',
                'description'           => 'Débarquée à l\'aube par les filets tournants des pirogues de Cocobeach, la Sardine fraîche brille comme un miroir. Gorgée d\'Oméga-3, elle apporte vitalité et saveur authentique.',
                'texture_chair'         => 'Grasse, tendre, fondante et très savoureuse.',
                'zone_peche'            => 'Eaux de surface côtières de Cocobeach',
                'methode_peche'         => 'Sennes et filets tournants artisanaux.',
                'conseils_cuisson'      => 'Grillée sur charbon vif avec une simple pincée de gros sel, frite croustillante avec marinade citron-piment, ou marinée en escabèche.',
                'accompagnements'       => 'Pain croustillant, bâton de manioc, sauce piment-oignon.',
                'options_preparation'   => ['Entières fraîches (pour gril au sel)', 'Étêtées et éviscérées'],
                'conservation'          => 'Glace pilée abondante (0°C à +2°C). Cuisiner dans les 24-48h.'
            ],
            'Sardine fumée' => [
                'nom_scientifique'      => 'Sardinella maderensis fumée au bois noble',
                'surnom'                => 'L\'or brun des fumoirs traditionnels',
                'description'           => 'Fumée à chaud sur des claies traditionnelles au port de Cocobeach avec des bois nobles locaux. Sa saveur fumée profonde et envoûtante est la base aromatique des plus grandes sauces gabonaises.',
                'texture_chair'         => 'Dense, sèche en surface, moelleuse à cœur après mijotage.',
                'zone_peche'            => 'Fumage artisanal immédiat après débarquement à Cocobeach',
                'methode_peche'         => 'Pêche côtière traditionnelle.',
                'conseils_cuisson'      => 'Ingrédient star de la sauce Odika (chocolat du Gabon), de la sauce Nyembwé (noix de palme) et des feuilles de manioc pilées (sakasaka). Laisser mijoter pour diffuser tout l\'arôme boisé.',
                'accompagnements'       => 'Manioc sous toutes ses formes, tarot bouilli, banane verte.',
                'options_preparation'   => ['En tas traditionnels prêts à cuisiner', 'Au kilo en sachet kraft aéré'],
                'conservation'          => 'Endroit sec et aéré ou au réfrigérateur. Longue conservation naturelle.'
            ],
        ];
    }

    /**
     * Retourne la fiche détaillée enrichie du produit.
     */
    public function getDetailsAttribute(): array
    {
        $all = self::specsDictionnaire();
        $nom = trim($this->nom);

        // Correspondance directe ou recherche par mot-clé
        if (isset($all[$nom])) {
            return $all[$nom];
        }

        foreach ($all as $key => $specs) {
            if (stripos($nom, $key) !== false || stripos($key, $nom) !== false) {
                return $specs;
            }
        }

        // Fiche par défaut élégante si poisson sur-mesure ajouté par l'admin
        return [
            'nom_scientifique'      => $this->nom . ' de mer (Cocobeach)',
            'surnom'                => 'Poisson frais artisanal du littoral',
            'description'           => $this->description ?: 'Poisson frais du jour capturé artisanalement par les pirogues de Cocobeach. Qualité débarcadère garantie avec conservation immédiate sous glace pilée.',
            'texture_chair'         => 'Chair fraîche, ferme et savoureuse.',
            'zone_peche'            => 'Eaux côtières de Cocobeach (Estuaire de la Mondah / Baie de Corisco)',
            'methode_peche'         => 'Pêche artisanale côtière au filet et à la ligne.',
            'conseils_cuisson'      => 'Braisé au charbon avec marinade gabonaise, au four en papillote ou en bouillon pimenté.',
            'accompagnements'       => 'Bâtons de manioc, bananes plantains frites (alloco), riz blanc.',
            'options_preparation'   => ['Entier éviscéré', 'Vidé et écaillé', 'En darnes'],
            'conservation'          => 'Glacière isotherme (0°C à +2°C).'
        ];
    }
}
