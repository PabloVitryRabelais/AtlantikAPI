<?php namespace App\Controllers;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ModeleReservation;

class Reservation extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        $modRes = new ModeleReservation();
        $donnees = $modRes->findAll();
        return $this->respond($donnees);
    }

    public function mesReservations()
    {
        $clientId = $this->request->getAttribute('noclient');
        $modRes = new ModeleReservation();
        $donnees = $modRes->mesReservations($clientId);
        return $this->respond($donnees);
    }

    public function show($id = null)
    {
        $modRes = new ModeleReservation();
        $donnees = $modRes->getWhere(['id' => $id])->getResult();
        if($donnees){
            return $this->respond($donnees);
        }else{
            return $this->failNotFound('Pas de réservation avec l\'ID '.$id);
        }
    }

    public function create()
    {
        $modRes = new ModeleReservation();
        $donnees = [
            'notraversee' => $this->request->getVar('notraversee'),
            'dateheure' => $this->request->getVar('dateheure'),
            'montanttotal' => $this->request->getVar('montanttotal'),
            'paye' => $this->request->getVar('paye'),
            'modereglement' => $this->request->getVar('modereglement')
        ];
        $modRes->insert($donnees);
        $response = [
            'status'   => 201,
            'error'    => null,
            'messages' => [
                'success' => 'Réservation créée.'
            ]
        ];
        return $this->respondCreated($response);
    }

    public function update($id = null)
    {
        $modRes = new ModeleReservation();
        $json = $this->request->getJSON(true);
        $donnees = [
            'notraversee' => $json["notraversee"],
            'dateheure' => $json["dateheure"],
            'montanttotal' => $json["montanttotal"],
            'paye' => $json["paye"],
            'modereglement' => $json["modereglement"]
        ];

        $modRes->update($id, $donnees);
        return $this->respond(['status' => 200, 'message' => 'Réservation mise à jour.']);
    }

    public function delete($id = null)
    {
        $modRes = new ModeleReservation();
        $donnees = $modRes->find($id);
        if($donnees){
            $modRes->delete($id);
            return $this->respondDeleted(['status' => 200, 'message' => 'Réservation supprimée.']);
        }else{
            return $this->failNotFound('Pas de réservation avec l\'ID '.$id);
        }
    }

}