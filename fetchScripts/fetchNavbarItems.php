<?php
session_start();
$navbar = [
    'homepage' => [
        'name' => 'Home',
        'link' => '../pages/homepage.php'
    ],
    'products' => [
        'name' => 'Produkte',
        'link' => '../pages/produkte.php'
    ],
    'cart' => [
        'name' => 'Warenkorb',
        'link' => '../pages/warenkorb.php'
    ]
];
if ($_SESSION["admin"] == false) {
    if ($_SESSION["loggedIn"] == false) {
        $navbar = array_merge($navbar, [
            'login' => [
                'name' => 'Login',
                'link' => '../pages/login.php'
            ]
        ]);
    } else if ($_SESSION["loggedIn"] == true) {
        $navbar = array_merge($navbar, [
            'profil' => [
                'name' => 'Kundenkonto',
                'link' => '../pages/kundenProfil.php'
            ],
            'logout' => [
                'name' => 'Logout',
                'link' => '../backend/logout.php'
            ]
        ]);
    }
} else {
    $navbar = [
        'homepage' => [
            'name' => 'Home',
            'link' => '../pages/homepage.php'
        ],
        'productmanager' => [
            'name' => 'Produkte bearbeiten',
            'link' => '../pages/manageProducts.php'
        ],
        'usermanager' => [
            'name' => 'Kunden bearbeiten',
            'link' => '../pages/manageCustomers.php'
        ],
        'logout' => [
            'name' => 'Logout',
            'link' => '../backend/logout.php'
        ]
    ];
}

header('Content-Type: application/json');
echo json_encode($navbar);
