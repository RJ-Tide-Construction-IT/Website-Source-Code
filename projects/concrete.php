<?php
$pageTitle = 'Concrete Projects';
$pageDescription = 'Photos of RJ Tide Construction concrete work, flatwork, foundations, site concrete, and industrial and structural concrete.';
$heroTitle = 'Concrete';
$heroImage = 'concrete/web/concrete-hero.webp';

// Section labels match the first four sub-service categories on
// services/concrete-services.php. Its other two, Specialty and Decorative
// Concrete, have their photos on projects/special-projects.php.
$sections = [
    [
        'label'  => 'Flatwork',
        'photos' => [
            ['img' => 'concrete/web/flatwork.webp', 'caption' => 'Finishing an interior concrete flatwork pour'],
            ['img' => 'concrete/web/interior-slab-pour.webp', 'caption' => 'Finishing an interior slab pour beside reinforced sections'],
        ],
    ],
    [
        'label'  => 'Foundations',
        'photos' => [
            ['img' => 'concrete/web/foundation.webp', 'caption' => 'Forming a concrete foundation on-site'],
        ],
    ],
    [
        'label'  => 'Site Concrete',
        'photos' => [
            ['img' => 'concrete/web/site-concrete.webp', 'caption' => 'Pouring site concrete paving'],
            ['img' => 'concrete/web/exterior-slab-placement.webp', 'caption' => 'Crew placing a large exterior slab at a commercial building'],
            ['img' => 'concrete/web/paving-at-dusk.webp', 'caption' => 'Fresh concrete paving placed beside a finished slab'],
        ],
    ],
    [
        'label'  => 'Industrial / Structural',
        'photos' => [
            ['img' => 'concrete/web/industrial.webp', 'caption' => 'Finishing an industrial concrete slab'],
        ],
    ],
];

require $_SERVER['DOCUMENT_ROOT'] . '/includes/photo-sections.php';
