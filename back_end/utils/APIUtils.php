<?php

class APIUtils
{

//Vérifie les erreurs ou interdictions possibles
    function checkError($authorization): bool
    {
        //Verification du token
        if (preg_match('/Bearer\s(\S+)/', $authorization, $match)) {
            $token = $match[1];
            // Appeler AUTH pour vérifier le token - envoyer en JSON POST
            $ch = curl_init('https://messagerieiut3auth.alwaysdata.net/authentification.php/verification');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['token' => $token]));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($ch);
            $code_statut = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($code_statut === 200) {
                return false; // Token valide
            } else {
                $this->deliver_response(401, "API Data | 401 - Token Invalide");
                return true;
            }
        } else {
            $this->deliver_response(401, "API Data | 401 - Token Introuvable (Header Authorization manquant)");
            return true;
        }
        return false;
    }

//Permet d'envoyer une réponse a l'utilisateur
    function deliver_response($status_code, $status_message, $data = null): void
    {
        http_response_code($status_code);
        header("Content-Type:application/json; charset=utf-8");
        $response['status_code'] = $status_code;
        $response['status_message'] = $status_message;
        $response['data'] = $data;
        $json_response = json_encode($response);
        if ($json_response === false)
            die('json encode ERROR : ' . json_last_error_msg());
        echo $json_response;
    }

}