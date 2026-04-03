<?php

require_once __DIR__ . '/utils/APIUtils.php';
require_once __DIR__ . '/utils/JWTUtils.php';
require_once __DIR__ . '/controleur/ControleurUtilisateur.php';
require_once __DIR__ . '/modele/objet/Utilisateur.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

//Preparation des variables utiles
//Préparation des utils
$apiUtils = new APIUtils();
$jwtUtils = new JWTUtils();
//Lecture des données dans l'URL
$path = $_SERVER['PATH_INFO'] ?? '';
$parts = explode('/', trim($path, '/'));
//Lecture des données dans le body
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$data = [];
if (strpos($contentType, 'application/json') !== false) {
    $postedData = file_get_contents('php://input');
    $data = json_decode($postedData, true);
} else {
    // Accepter form-urlencoded ($.post)
    $data = $_POST;
}
//Preparation du controleur
$controleur = new ControleurUtilisateur();

//Verification du nombre de paramètres dans l'URL
if (count($parts) < 1) {
    $apiUtils->deliver_response(404, "API Authentification | 404 - Ressource non trouvée");
    return;
}

//EXECUTION DE LA REQUÊTE
//Récupérer la méthode de la requête HTTP
$http_method = $_SERVER['REQUEST_METHOD'];
switch ($http_method) {
    case "POST":
        if($parts[0] == "authentification") {
            process_authentification($data, $controleur, $jwtUtils, $apiUtils);
        }
        else if($parts[0] == "verification") {
            process_verification_token($data, $jwtUtils, $apiUtils);
        }
        else if($parts[0] == "inscription") {
            process_inscription($data, $controleur, $apiUtils);
        }
        else if($parts[0] == "check_utilisateur") {
            process_check_user($data, $controleur, $apiUtils);
        }
        else if($parts[0] == "get_users") {
            process_get_users($data, $controleur, $jwtUtils, $apiUtils);
        }
        else if($parts[0] == "get_username") {
            process_get_username($data, $jwtUtils, $apiUtils);
        }
        else if($parts[0] == "get_user_id") {
            process_get_user_id($data, $jwtUtils, $controleur, $apiUtils);
        }
        else if($parts[0] == "get_user_by_username") {
            process_get_user_by_username($data, $controleur, $apiUtils);
        }
        else {
            $apiUtils->deliver_response(404, "API Authentification | 404 - Ressource non trouvée");
        }
        break;
    default:
        header("Allow: POST");
        $apiUtils->deliver_response(405, "API Authentification | 405 - Méthode HTTP non autorisée");
        break;
}


//FONCTION LIÉE À L'API
//Fonction d'authentification d'un utilisateur
function process_authentification($data, $controleur, $jwtUtils, $apiUtils): void
{
    if (isset($data['email']) && isset($data['password'])) {
        $user = $controleur->findUser($data['email']);
        if (!empty($user)) {
            if($user instanceof Utilisateur) {
                if (password_verify($data['password'], $user->getPassword())) {
                    $apiUtils->deliver_response(200, "API Authentification [Authentification] | 200 - Réussie", $jwtUtils->createToken($user));
                } else {
                    $apiUtils->deliver_response(401, "API Authentification [Authentification] | 401 - Échouée (Login ou Mot de passe incorrect)");
                }
            }
        } else {
            // Pas de 404 pour garder la confidentialité des username
            $apiUtils->deliver_response(401, "API Authentification [Authentification] | 401 - Échouée (Login ou Mot de passe incorrect)");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Authentification] | 400 - Échouée (Données incomplètes)");
    }
}

//Fonction de vérification d'un token
function process_verification_token($data, $jwtUtils, $apiUtils): void
{
    if (isset($data['token'])) {
        if ($jwtUtils->is_format_valid($data['token'])) {
            $apiUtils->deliver_response(200, "API Authentification [Vérification] | 200 - Réussie (Token d'authentification valide)");
        } else {
            $apiUtils->deliver_response(400, "API Authentification [Vérification] | 400 - Échouée (Token d'authentification invalide)");
        }
    }
    else {
        $apiUtils->deliver_response(400, "API Authentification [Vérification] | 400 - Échouée (Données incomplètes)");
    }
}

//Fonction d'inscription d'un utilisateur
function process_inscription($data, $controleur, $apiUtils): void
{
    if (isset($data['email']) && isset($data['password']) && isset($data['username'])) {
        $user = $controleur->findUser($data['email']);
        if (empty($user)) {
            $user = new Utilisateur(null, $data['email'], $data['username'], $data['password']);
            $controleur->addUser($user);
            $apiUtils->deliver_response(201, "API Authentification [Inscription] | 201 - Réussie (Utilisateur créé)");
        } else {
            // Pas de 404 pour garder la confidentialité des username
            $apiUtils->deliver_response(401, "API Authentification [Inscription] | 401 - Échouée (Email déjà utilisé)");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Inscription] | 400 - Échouée (Données incomplètes)");
    }
}

function process_check_user($data, $controleur, $apiUtils): void
{
    if (isset($data['username'])) {
        $user = $controleur->findUserByUsername($data['username']);
        if (empty($user)) {
            $apiUtils->deliver_response(200, "API Authentification [Disponibilité Utilisateur] | 200 - Réussie (Utilisateur disponible)");
        } else {
            $apiUtils->deliver_response(401, "API Authentification [Disponibilité Utilisateur] | 401 - Échouée (Utilisateur déjà existant)");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Check Utilisateur] | 400 - Échouée (Données incomplètes)");
    }
}

function process_get_users($data, $controleur, $jwtUtils, $apiUtils): void
{
    if (isset($data['token'])) {
        $username = $jwtUtils->getUsername($data['token']);
        if ($jwtUtils->is_format_valid($data['token'])) {
            $apiUtils->deliver_response(200, "API Authentification [Utilisateurs] | 200 - Réussie", $controleur->findAllUsers());
        } else {
            $apiUtils->deliver_response(400, "API Authentification [Utilisateurs] | 400 - Échouée (Token d'authentification invalide)");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Utilisateurs] | 400 - Échouée (Données incomplètes)");
    }
}

function process_get_username($data, $jwtUtils, $apiUtils): void
{
    if (isset($data['token'])) {
        if ($jwtUtils->is_format_valid($data['token'])) {
            $username = $jwtUtils->getUsername($data['token']);
            if ($username !== null) {
                $apiUtils->deliver_response(200, "API Authentification [Get Username] | 200 - Réussie", $username);
            } else {
                $apiUtils->deliver_response(400, "API Authentification [Get Username] | 400 - Échouée (Impossible d'extraire le username)");
            }
        } else {
            $apiUtils->deliver_response(400, "API Authentification [Get Username] | 400 - Échouée (Token invalide)");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Get Username] | 400 - Échouée (Données incomplètes)");
    }
}

function process_get_user_id($data, $jwtUtils, $controleur, $apiUtils): void
{
    if (isset($data['token'])) {
        if ($jwtUtils->is_format_valid($data['token'])) {
            $username = $jwtUtils->getUsername($data['token']);
            if ($username !== null) {
                $user = $controleur->findUserByUsername($username);
                if ($user instanceof Utilisateur) {
                    $apiUtils->deliver_response(200, "API Authentification [Get User ID] | 200 - Réussie", $user->getId());
                } else {
                    $apiUtils->deliver_response(400, "API Authentification [Get User ID] | 400 - Échouée (Utilisateur non trouvé)");
                }
            } else {
                $apiUtils->deliver_response(400, "API Authentification [Get User ID] | 400 - Échouée (Impossible d'extraire le username)");
            }
        } else {
            $apiUtils->deliver_response(400, "API Authentification [Get User ID] | 400 - Échouée (Token invalide)");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Get User ID] | 400 - Échouée (Données incomplètes)");
    }
}

function process_get_user_by_username($data, $controleur, $apiUtils): void
{
    if (isset($data['username'])) {
        $user = $controleur->findUserByUsername($data['username']);
        if ($user instanceof Utilisateur) {
            $apiUtils->deliver_response(200, "API Authentification [Get User By Username] | 200 - Réussie", $user);
        } else {
            $apiUtils->deliver_response(404, "API Authentification [Get User By Username] | 404 - Utilisateur non trouvé");
        }
    } else {
        $apiUtils->deliver_response(400, "API Authentification [Get User By Username] | 400 - Échouée (Données incomplètes)");
    }
}