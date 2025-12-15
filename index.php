<?php
// --- Autoload des dépendances ---

require __DIR__ . '/vendor/autoload.php';

// pour le fichier env
use Dotenv\Dotenv;

// ✅ Si ton .env est dans C:\laragon
$laragonPath = 'C:\laragon';
if (file_exists($laragonPath . '/.env.local')) {
    $dotenv = Dotenv::createImmutable($laragonPath, '.env.local');
} else {
    $dotenv = Dotenv::createImmutable($laragonPath, '.env');
}
$dotenv->load();

// --- Initialisation du framework Fat-Free ---
$f3 = \Base::instance();

// --- Configuration principale ---
$f3->set('DEBUG', max(0, min(3, (int)($_ENV['DEBUG_LEVEL'] ?? 3))));
$f3->set('UI', __DIR__ . '/ui/');
$f3->set('AUTOLOAD', __DIR__ . '/app/');

// --- Connexion à la base de données ---
$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$dsn = trim($_ENV['DB_DSN'] ?? '');
$user = $_ENV['DB_USER'] ?? '';
$pass = $_ENV['DB_PASS'] ?? '';

try {
    $db = new DB\SQL($dsn, $user, $pass, $pdoOptions);
} catch (Throwable $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Erreur de connexion à la base de données.');
}
$f3->set('DB', $db);

// Autoload des classes (Controllers, Models, ...)

// --- ROUTES PRINCIPALES ---
$f3->route('GET /', 'Controllers\Page->home');
$f3->route('GET /about', 'Controllers\Page->about');
$f3->route('GET /services', 'Controllers\Page->services');
$f3->route('GET /tarifs', 'Controllers\Page->tarifs');
$f3->route('GET /contact', 'Controllers\Page->contact');
$f3->route('GET /connexion', 'Controllers\Page->connexion');
$f3->route('GET /inscription', 'Controllers\Page->inscription');
$f3->route('POST /commande', 'Controllers\Commandes->creer');
$f3->route('GET /commande', 'Controllers\Commandes->afficher');



$f3->set('ONERROR', 'app\Controllers\Error->handle');

// --- Lancer l’application ---
$f3->run();
