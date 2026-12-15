<?php

/*
 * Liens des réseaux sociaux affichés dans les boutons flottants.
 * À renseigner dans .env ; un bouton sans URL n'est pas affiché.
 */
return [
    'facebook' => env('SOCIAL_FACEBOOK_URL'),
    'linkedin' => env('SOCIAL_LINKEDIN_URL'),
];
