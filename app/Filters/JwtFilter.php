<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JwtFilter implements FilterInterface
{
  public function before(RequestInterface $request, $arguments = null)
  {
    $header = $request->getHeaderLine('Authorization'); 
    
    if (empty($header)) {
      return service('response')
        ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
        ->setJSON(['status' => 'error', 'message' => 'Jeton d\'authentification manquant']);
    }

    if (preg_match('/Bearer\s(\S+)/', $header, $matches)) {
      $token = $matches[1]; 
      try {
        $key = getenv('JWT_SECRET'); 
        $retourDecodage = JWT::decode($token, new Key($key, 'HS256'));
        $request = $request->withAttribute('noclient', $retourDecodage->noclient);
        return $request;
      } catch (Exception $e) { 
        return service('response')
          ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
          ->setJSON(['status' => 'error', 'message' => 'Jeton invalide ou expiré : ' . $e->getMessage()]);
      }
    }

    return service('response') 
      ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
      ->setJSON(['status' => 'error', 'message' => 'Format de jeton incorrect']);
  }

  public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
  {
  }
}