<?php

require_once __DIR__ . "/controleur/ControleurConversation.php";
require_once __DIR__ . "/utils/APIUtils.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

//Preparation des variables utiles
//Préparation de APIUtils
$apiUtils = new APIUtils();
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
    $data = $_POST;
}
//Préparation du controleur
$controleur = new ControleurConversation();

// CAS D'ERREUR & VERIFICATION
$headers = getallheaders();
$authorization = $headers['Authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? null;
if ($authorization) {
    if ($apiUtils->checkError($authorization)) {
        return;
    }
} else {
    $apiUtils->deliver_response(401, "API Data | 401 - Token Introuvable");
    return;
}

//EXECUTION DE LA REQUÊTE
//Récupérer la méthode de la requête HTTP
$http_method = $_SERVER['REQUEST_METHOD'];

switch ($http_method) {
    case "POST":
        if ($parts[0] == "by_username") {
            process_find_conversation_by_username($data, $controleur, $apiUtils);
            return;
        } else if ($parts[0] == "create") {
            try {
                process_create_conversation($data, $controleur, $apiUtils);
                return;
            } catch (Exception $e) {
                $apiUtils->deliver_response(500, "API Data | 500 - Erreur de base de donnée");
            }
        } else {
            $apiUtils->deliver_response(404, "API Data | 404 - Ressource non trouvée");
        }
        break;
    default:
        header("Allow: POST");
        $apiUtils->deliver_response(405, "API Data | 405 - Méthode HTTP non autorisée");
        break;
}


//FONCTION LIÉE À L'API
function process_find_conversation_by_username($data, $controleur, $apiUtils): void
{
    if (isset($data["username"])) {
        $findData = $controleur->findConversationByUsername($data);
        if ($findData) {
            $apiUtils->deliver_response(200, "API Data [Conversation] | 200 - Données Conversation envoyées", $findData);
        } else {
            $apiUtils->deliver_response(404, "API Data [Conversation] | 404 - Aucune Données trouvé");
        }
    } else {
        $apiUtils->deliver_response(400, "API Data [Conversation] | 400 - Données incomplètes");
    }
}

/**
 * @throws Exception
 */
function process_create_conversation($data, $controleur, $apiUtils): void
{
    if (isset($data["user1"]) && isset($data["user2"]) && isset($data["id_user1"]) && isset($data["id_user2"])) {
        $idConversation = $controleur->createConversation($data);
        $apiUtils->deliver_response(201, "API Data [Conversation] | 201 - Conversation créée", [
            "idConversation" => $idConversation
        ]);
    } else {
        $apiUtils->deliver_response(400, "API Data [Conversation] | 400 - Données incomplètes");
    }
}
