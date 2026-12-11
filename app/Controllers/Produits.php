<?php namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ModeleProduit;

class Produits extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        $modProd = new ModeleProduit();
        $donnees = $modProd->findAll();
        return $this->respond($donnees);
    }

    public function show($reference = null)
    {
        $modProd = new ModeleProduit();
        $donnees = $modProd->getWhere(['reference' => $reference])->getResult();
        if($donnees){
            return $this->respond($donnees);
        }else{
            return $this->failNotFound('Pas de produit avec la référence '.$reference);
        }
    }

    public function create()
    {
        $modProd = new ModeleProduit();
        $donnees = [
            'reference' => $this->request->getVar('reference'), // ne pas mettre si serial
            'libelle' => $this->request->getVar('libelle'),
            'prixht' => $this->request->getVar('prixht'),
            'quantiteenstock' => $this->request->getVar('quantiteenstock'),
            'image' => $this->request->getVar('image')
        ];
        $modProd->insert($donnees);
        $response = [
            'status'   => 201,
            'error'    => null,
            'messages' => [
            'success' => 'Produit créé.'
            ]
        ];
        return $this->respondCreated($response);
    }

    public function update($reference = null)
    {
        $modProd = new ModeleProduit();
        $json = $this->request->getJSON(true);
        $donnees = [
            'libelle' => $json["libelle"],
            'prixht' => $json["prixht"],
            'quantiteenstock' => $json["quantiteenstock"],
            'image' => $json["image"]
        ];

        $modProd->update($reference, $donnees);

        $response = [
            'status'   => 200,
            'error'    => null,
            'messages' => [
                'success' => 'Produit mis a jour.'
            ]
        ];
        return $this->respond($response);
    }

    public function delete($reference = null)
    {
        $modProd = new ModeleProduit();
        $donnees = $modProd->find($reference);
        if ($donnees) {
            $modProd->delete($reference);
            $response = [
                'status'   => 200,
                'error'    => null,
                'messages' => [
                'success' => 'Produit supprimé'
                ]
            ];
            return $this->respondDeleted($response);
        } else {
            return $this->failNotFound('Pas de produit avec la référence '.$reference);
        }
    }
} 