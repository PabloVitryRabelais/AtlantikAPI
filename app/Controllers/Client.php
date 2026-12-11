<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ModeleClient;
use Firebase\JWT\JWT;

class Client extends ResourceController
{
  use ResponseTrait;

  public function login()
  {
    $json = $this->request->getJSON();
    $identifiant = $json->identifiant ?? '';
    $motDePasse = $json->motdepasse ?? '';
    $modClient = new ModeleClient();
    $client = $modClient->retournerClient($identifiant, $motDePasse);
 
    if ($client) {
      if ($client['profil'] === 'Administrateur' || $client['profil'] === 'SuperAdministrateur') {
        return $this->respond([
          'success' => true,
          'message' => 'Connexion réussie',
          'client' => [
            'noclient' => $client['noclient'],
            'identifiant' => $client['identifiant'],
            'profil' => $client['profil']
          ]
        ]);
      } else {
        return $this->respond(['success' => false, 'message' => 'Accès refusé : profil non autorisé'], 403);
      }
    }

    return $this->respond(['success' => false, 'message' => 'Identifiants incorrects'], 401);
  }

  public function login_jwt() {
    $json = $this->request->getJSON();
    $identifiant = $json->identifiant ?? '';
    $motDePasse = $json->motdepasse ?? '';
    $modClient = new ModeleClient();
    $client = $modClient->retournerClient($identifiant, $motDePasse);

    if ($client) {
        $key = getenv('JWT_SECRET'); 
        $payload = [
          'iss' => 'eRabelais-API',  
          'noclient' => (string) $client['noclient'],
          'iat' => time(),          
          'exp' => time() + 172800,
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        return $this->respond([
          'success' => true,
          'message' => 'Connexion réussie',
          'token' => $token, 
          'client' => [
            'nom' => $client['nom'],
            'prenom' => $client['prenom'],
            'mel' => $client['mel'],
            'ville' => $client['ville'],
            'codepostal' => $client['codepostal'],
            'telephonefixe' => $client['telephonefixe'],
            'telephonemobile' => $client['telephonemobile'],
            'noclient' => $client['noclient'],
          ]
        ]);
    }
    return $this->respond(['success' => false, 'message' => 'Identifiants incorrects'], 401);
  }
}