<?php

return [
    'meta' => [
        'title'               => 'FAQ — :company | Cloaking publicitaire & protection du trafic',
        'description'         => 'Réponses sur :company : cloaking, filtrage des bots/VPN, règles de routage, intégrations, facturation, paiements crypto, délais d’activation, etc.',
        'keywords'            => 'faq cloaking publicitaire, aide cloaker, filtrage bots, détection vpn/proxy, routage par règles, protection du trafic, support :company_lc',
        'og_locale'           => 'fr_FR',
        'og_title'            => 'FAQ — :company',
        'og_description'      => 'Tout savoir sur le cloaking, le filtrage, les intégrations, la facturation et la configuration.',
        'twitter_title'       => 'FAQ — :company',
        'twitter_description' => 'Réponses rapides sur le cloaking & le filtrage du trafic par :company.',
    ],

    'breadcrumb' => [
        'title_html' => 'FAQ <span>Cloaking</span>',
        'kicker'     => 'Tout sur le cloaking, le filtrage & le setup',
        'home'       => 'Accueil',
        'current'    => 'FAQ',
    ],

    'section' => [
        'badge'      => 'faq',
        'title_html' => '<span>Foire</span> aux questions',
        'subtitle'   => 'Réponses rapides sur :company — cloaking publicitaire, filtrage bots/VPN, règles de routage, intégrations, facturation, essai gratuit et plus.',
    ],

    'items' => [
        [
            'q' => 'Qu’est-ce que :company et comment fonctionne le cloaking ?',
            'a' => ':company est une plateforme de routage consciente des politiques et de filtrage du trafic. Nous évaluons IP/ASN, usage VPN/proxy, géo, appareil/OS, langue, user-agent et comportements pour segmenter les visiteurs et les diriger vers la bonne expérience—réduction de la fraude et protection du ROAS.',
        ],
        [
            'q' => 'Le cloaking est-il conforme aux politiques des plateformes ?',
            'a' => 'Nos outils aident à filtrer le trafic invalide et à router les visiteurs. Vous êtes responsable du respect des politiques de Meta, Google, TikTok, ainsi que des lois locales. :company ne doit pas servir à tromper les examinateurs ni à enfreindre les règles publicitaires.',
        ],
        [
            'q' => 'Quelles plateformes et sources sont prises en charge ?',
            'a' => 'Agnostique source : Facebook/Instagram, Google Ads, TikTok, YouTube, réseaux natifs, programmatique/DSP, affiliés, achats directs. Si c’est du trafic web, vous pouvez le filtrer et le router avec :company.',
        ],
        [
            'q' => 'Comment intégrer :company ?',
            'a' => 'Ajoutez un snippet JS/PHP léger ou utilisez des redirections serveur-à-serveur et notre API REST. Snippets WordPress et middleware d’exemple fournis. Notre équipe aide au setup.',
        ],
        [
            'q' => 'Quels signaux filtrez-vous ?',
            'a' => 'Réputation IP & ASN/ISP, usage VPN/proxy/TOR, appareil/OS, navigateur/user-agent, langue/locale, contrôles géo & vélocité, temps sur page, schémas comportementaux de base. Mélangez presets et règles propres.',
        ],
        [
            'q' => 'Le filtrage ralentira-t-il mes pages ?',
            'a' => 'Décisions mises en cache et prises à l’edge avec faible latence. Typiquement < 50 ms de bout en bout. Contrôles asynchrones plus stricts disponibles.',
        ],
        [
            'q' => 'Quel délai d’activation après l’inscription ?',
            'a' => 'Instantané. Créez un workspace, collez le snippet et commencez à router. Add-ons entreprise ou règles custom activables le jour même.',
        ],
        [
            'q' => 'Acceptez-vous les paiements en cryptomonnaies ?',
            'a' => 'Oui. Principales cryptos pour les offres mensuelles/annuelles. Après création du compte, contactez le support pour une adresse ou une facture dans la devise souhaitée.',
        ],
        [
            'q' => 'Proposez-vous un essai gratuit ? Comment fonctionne la facturation ?',
            'a' => 'Oui—démarrez gratuitement pour valider la précision du filtrage et les dashboards. Mensuel ou annuel (réduction à l’année). Résiliable à tout moment.',
        ],
        [
            'q' => 'Comment :company se compare-t-il aux autres cloakers ?',
            'a' => ':company se concentre sur le routage conforme, un fingerprinting fiable et des analyses transparentes. Intelligence IP/ASN + signaux appareil/comportement, logs exportables et support réactif. Beaucoup d’outils sont des “boîtes noires” — nous expliquons chaque décision.',
        ],
        [
            'q' => 'Puis-je utiliser mes propres domaines et landing pages ?',
            'a' => 'Absolument. Pointez vos (sous-)domaines et routez vers toute URL, variante de test A/B ou page spécifique géo/appareil.',
        ],
        [
            'q' => 'Stockez-vous des données utilisateurs ? DPA disponible ?',
            'a' => 'Journaux minimaux pour sécurité & analyses (ex. IP, user-agent, résultat). Rétention configurable selon l’offre. DPA sur demande.',
        ],
        [
            'q' => 'Que se passe-t-il si un examinateur tombe sur mon lien ?',
            'a' => 'Vos règles décident. P. ex., afficher une page conforme ou un soft-404 aux examinateurs marqués, tandis que les vrais utilisateurs voient votre offre principale.',
        ],
        [
            'q' => 'Puis-je exporter les logs et intégrer des outils BI ?',
            'a' => 'Oui. Export CSV, webhooks ou API vers votre data warehouse / dashboards BI.',
        ],
        [
            'q' => 'Fournissez-vous un support 24/7 ?',
            'a' => 'Oui. Support chat/e-mail 24/7 pour les offres payantes, SLA optionnels pour l’Enterprise.',
        ],
    ],
];
