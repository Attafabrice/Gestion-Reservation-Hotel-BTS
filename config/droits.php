<?php

/*
 * Catalogue des permissions de l'application, au format "module.action".
 * Pour ajouter un droit : ajouter une ligne ici, puis lancer `php artisan permissions:sync`
 * (ou simplement enregistrer un rôle depuis l'interface : les permissions manquantes sont créées).
 */

$crud = [
    'voir'      => 'Voir',
    'creer'     => 'Créer',
    'modifier'  => 'Modifier',
    'supprimer' => 'Supprimer',
];

return [
    'modules' => [
        'dashboard' => [
            'label'   => 'Tableau de bord',
            'actions' => ['voir' => 'Voir'],
        ],
        'reservations' => [
            'label'   => 'Réservations',
            'actions' => $crud + [
                'confirmer' => 'Confirmer',
                'annuler'   => 'Annuler',
                'terminer'  => 'Terminer',
            ],
        ],
        'paiements' => [
            'label'   => 'Paiements',
            'actions' => ['voir' => 'Voir'],
        ],
        'chambres' => [
            'label'   => 'Chambres',
            'actions' => $crud,
        ],
        'type_chambres' => [
            'label'   => 'Types de chambre',
            'actions' => $crud,
        ],
        'types_reservation' => [
            'label'   => 'Types de réservation',
            'actions' => $crud,
        ],
        'tarifs' => [
            'label'   => 'Tarifs',
            'actions' => $crud,
        ],
        'contacts' => [
            'label'   => 'Messages de contact',
            'actions' => ['voir' => 'Voir', 'supprimer' => 'Supprimer'],
        ],
        'utilisateurs' => [
            'label'   => 'Utilisateurs',
            'actions' => $crud,
        ],
        'roles' => [
            'label'   => 'Rôles et permissions',
            'actions' => $crud,
        ],
    ],
];
