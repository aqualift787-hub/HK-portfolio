<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET — public
if ($method === 'GET') {
    $records = db_read('about');
    $about   = $records[0] ?? default_about();
    send($about);
}

// PUT — admin only
if ($method === 'PUT') {
    require_admin();
    $body  = body();
    $about = db_upsert_one('about', $body);
    send($about, 'About updated');
}

error('Method not allowed', 405);

function default_about(): array {
    $default = [
        '_id'          => uniqid('', true),
        'name'         => 'Hammad Ali Khan',
        'headline'     => 'Entrepreneur & Tech Founder | Amazon PPC & Digital Growth',
        'bio'          => 'I help Amazon sellers eliminate wasted ad spend and scale profitably.',
        'location'     => 'Multan, Punjab, Pakistan',
        'email'        => 'hammadalikhan6455@gmail.com',
        'linkedin'     => 'https://www.linkedin.com/in/hammad-alikhan-b313692bb',
        'availability' => 'available',
        'resumeUrl'    => '',
        'stats'        => [
            ['label' => 'Monthly Ad Budget', 'value' => '$50K', 'suffix' => '/mo'],
            ['label' => 'ACoS Reduction',    'value' => '40%',  'suffix' => ''],
            ['label' => 'PPC Accounts',      'value' => '15+',  'suffix' => ''],
            ['label' => 'First-Month Sales', 'value' => '£10K+','suffix' => ''],
        ],
        'createdAt'    => date('c'),
        'updatedAt'    => date('c'),
    ];
    db_write('about', [$default]);
    return $default;
}
