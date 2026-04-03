<?php

class JWTUtils
{

    //FONCTION UTILE AU TOKEN JWT
    //Crée un Token valide
    private function generate_jwt($headers, $payload, $secret): string
    {
        $headers_encoded = $this->base64url_encode(json_encode($headers));
        $payload_encoded = $this->base64url_encode(json_encode($payload));
        $signature = hash_hmac('SHA256', "$headers_encoded.$payload_encoded", $secret, true);
        $signature_encoded = $this->base64url_encode($signature);
        return "$headers_encoded.$payload_encoded.$signature_encoded";
    }

    //Renvoie si le token est valide
    public function is_format_valid($jwt): bool
    {
        $tokenParts = explode('.', $jwt);
        if (count($tokenParts) != 3) {
            return false;
        }
        $payload = base64_decode($tokenParts[1]);
        $payload_decoded = json_decode($payload);
        if ($payload_decoded === null || $payload_decoded->exp === null || $payload_decoded->id === null || $payload_decoded->username === null) {
            return false;
        }
        return true;
    }

    //Encodage 64 via les données du token
    private function base64url_encode($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    //Créer un Token valide
    public function createToken(Utilisateur $user): string
    {
        $headers = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];
        $payload = [
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'exp' => time() + 3600
        ];
        $secret = "SU4JR:Y8%z8,!_9(1YmA";
        return $this->generate_jwt($headers, $payload, $secret);
    }

    //Décoder le token et retourner le username
    public function getUsername($jwt): ?string
    {
        $tokenParts = explode('.', $jwt);
        if (count($tokenParts) != 3) {
            return null;
        }
        $payload = base64_decode($tokenParts[1]);
        $payload_decoded = json_decode($payload);
        if ($payload_decoded === null || $payload_decoded->username === null) {
            return null;
        }
        return $payload_decoded->username;
    }
}