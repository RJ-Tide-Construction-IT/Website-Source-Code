<?php
$pageTitle = 'Specialty Concrete';
$pageDescription = 'Photos of RJ Tide Construction decorative and specialty concrete work.';
$heroTitle = 'Specialty Concrete';
$heroImage = 'special-projects/web/chapel-facade.webp';

// 'location' (optional) isn't shown on the page yet, it's recorded here so
// it's ready if photo captions are ever added to the gallery.
$sections = [
    [
        'label'  => 'Specialty Concrete',
        'photos' => [
            ['img' => 'special-projects/web/chapel-facade.webp', 'caption' => 'Stone-veneer Chapel Facade with Decorative Concrete Detailing', 'location' => 'Trinity Heights'],
            ['img' => 'special-projects/web/chapel-polished-floor.webp', 'caption' => 'Polished Decorative Concrete Floor in a Stone Chapel'],
        ],
    ],
    [
        'label'  => 'Decorative Concrete',
        'photos' => [
            ['img' => 'special-projects/web/relief-panel.webp', 'caption' => 'Bronze Relief Panel of a Baptism Scene Set in a Decorative Concrete Monument', 'location' => 'Trinity Heights'],
            ['img' => 'special-projects/web/chapel-engraved-floor.webp', 'caption' => 'Engraved Decorative Concrete Floor Around a Baptismal Font'],
        ],
    ],
];

require $_SERVER['DOCUMENT_ROOT'] . '/includes/photo-sections.php';
