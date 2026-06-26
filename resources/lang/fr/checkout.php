<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Traductions de la Page de Paiement (Checkout Translation Strings)
    |--------------------------------------------------------------------------
    */

    'gateway_status' => 'Passerelle de paiement sécurisée cryptée SSL',

    // Ligne de temps / Étapes du plan d'activation
    'timeline' => [
        'title' => 'Votre Plan d\'Activation',
        'step_1' => [
            'title' => '1. Offre Choisie',
            'status' => 'Terminé',
        ],
        'step_2' => [
            'title' => '2. Paiement de l\'Accès',
            'status' => 'Étape Actuelle',
        ],
        'step_3' => [
            'title' => '3. Livraison Rapide',
            'status' => 'E-mail Instantané',
        ],
        'step_4' => [
            'title' => '4. Streaming en Direct',
            'status' => 'Prêt à Diffuser',
        ],
    ],

    // Informations sur le produit / forfait
    'product' => [
        'title' => 'Forfait d\'Abonnement (:duration Mois)',
        'description' => 'Déploiement instantané envoyé directement à votre adresse e-mail de contact. Serveurs haute vitesse avec une simplicité d\'installation absolue.',
    ],

    // Détails de la facture / Tarifs
    'invoice' => [
        'package_label' => 'Forfait d\'Abonnement (:duration Mois)',
        'delivery_label' => 'Frais de Livraison Numérique',
        'free_badge' => 'Gratuit',
        'guarantee_label' => 'Garantie de Traitement Sécurisé',
        'total_label' => 'Prix Total',
        'tax_inclusive_notice' => 'Toutes taxes et TVA comprises',
    ],

    // Formulaire et bouton d'action
    'form' => [
        'email_label' => 'Votre Adresse E-mail',
        'email_placeholder' => 'nom@exemple.fr',
        'submit_button' => 'Commencer le Paiement Maintenant',
        'security_notice' => '<b>Vérification Budget Sécurisé :</b> Vos données de paiement sont isolées et traitées en toute sécurité. Aucun frais secondaire ni renouvellement d\'abonnement automatique ne s\'appliquera jamais.',
    ],'badges' => [
    'fast_activation' => 'Activation rapide',
    'secure_payment'  => 'Paiement sécurisé',
],'purchase_now' => 'Acheter maintenant',
'fac_live_details' => 'Page de paiement',
];
