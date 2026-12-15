<?php

function get_derniers_articles() {
    return [
        [
            'id' => 1,
            'titre' => 'Comment structurer ses composants UI...',
            'categorie_id' => 1,
        ],
        [
            'id' => 2,
            'titre' => 'Maîtriser les micro-interactions UX...',
            'categorie_id' => 2,
        ]
    ];
}

function get_categories() {
    return [
        ['id' => 1, 'libelle' => 'Développement'],
        ['id' => 2, 'libelle' => 'Design UI/UX']
    ];
}