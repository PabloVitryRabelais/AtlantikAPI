<?php
namespace App\Models;
use CodeIgniter\Model;

class ModeleReservation extends Model
{
    protected $table = 'reservation';
    protected $primaryKey = 'noreservation';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $allowedFields = ['noreservation', 'notraversee', 'dateheure', 'montanttotal', 'paye', 'modereglement'];

    public function mesReservations($noclient) {
        return $this->join('traversee', 'reservation.notraversee = traversee.notraversee')
                    ->join('liaison', 'traversee.noliaison = liaison.noliaison')
                    ->join('port AS port_depart', 'liaison.noport_depart = port_depart.noport')
                    ->join('port AS port_arrivee', 'liaison.noport_arrivee = port_arrivee.noport')
                    ->where('reservation.noclient', $noclient)
                    ->select('reservation.noreservation AS no_reservation,
                            reservation.montanttotal AS montant_total,
                            traversee.dateheuredepart AS dateheure_depart, 
                            traversee.dateheurearrivee AS dateheure_arrivee, 
                            port_depart.nom AS nom_port_depart, 
                            port_arrivee.nom AS nom_port_arrive')
                    ->findAll();
    }
}
 