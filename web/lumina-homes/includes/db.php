<?php
// Configuración de base de datos
// Para desarrollo real con MS Access o MySQL, configurar aquí.
// Ejemplo PDO para MySQL/MariaDB o SQL Server:
// $dsn = "mysql:host=localhost;dbname=lumina_homes;charset=utf8mb4";
// $username = "root";
// $password = "";

// try {
//     $pdo = new PDO($dsn, $username, $password);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     die("Error de conexión: " . $e->getMessage());
// }

// Datos Mock para demostración (mientras no hay BD conectada)
$mock_properties = [
    [
        "id" => 1,
        "title" => "Villa Serenity",
        "category" => "casas",
        "status" => "En Venta",
        "price" => "$2,450,000",
        "location" => "Cap Cana, Punta Cana",
        "image" => "https://images.unsplash.com/photo-1613490908578-8316dfa996df?q=80&w=1600&auto=format&fit=crop",
        "beds" => 4,
        "baths" => 5
    ],
    [
        "id" => 2,
        "title" => "Skyline Penthouse",
        "category" => "apartamentos",
        "status" => "Alquiler",
        "price" => "$15,000 / mes",
        "location" => "Naco, Santo Domingo",
        "image" => "https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?q=80&w=1600&auto=format&fit=crop",
        "beds" => 3,
        "baths" => 3
    ],
    [
        "id" => 3,
        "title" => "Oceanfront Estate",
        "category" => "casas",
        "status" => "En Venta",
        "price" => "$4,850,000",
        "location" => "Casa de Campo, La Romana",
        "image" => "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1600&auto=format&fit=crop",
        "beds" => 5,
        "baths" => 4
    ],
    [
        "id" => 4,
        "title" => "Centro Comercial Alpha",
        "category" => "negocios",
        "status" => "En Venta",
        "price" => "$5,200,000",
        "location" => "Piantini, Santo Domingo",
        "image" => "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1600&auto=format&fit=crop",
        "beds" => "-",
        "baths" => "-"
    ],
    [
        "id" => 5,
        "title" => "Lote Vista Hermosa",
        "category" => "terrenos",
        "status" => "En Venta",
        "price" => "$450,000",
        "location" => "Jarabacoa, La Vega",
        "image" => "https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=1600&auto=format&fit=crop",
        "beds" => "-",
        "baths" => "-"
    ],
    [
        "id" => 6,
        "title" => "The Glass Penthouse",
        "category" => "casas",
        "status" => "Exclusivo",
        "price" => "$3,100,000",
        "location" => "Piantini, Santo Domingo",
        "image" => "https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=1600&auto=format&fit=crop",
        "beds" => 4,
        "baths" => 4
    ]
];
?>
