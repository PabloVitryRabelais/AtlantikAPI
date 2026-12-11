<?php
namespace App\Models;
use CodeIgniter\Model;

class ModeleClient extends Model
{
    protected $table = 'client';
    protected $primaryKey = 'noclient';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $allowedFields = [
        'noclient', 
        'nom', 
        'prenom', 
        'adresse', 
        'codepostal', 
        'ville', 
        'telephonefixe', 
        'telephonemobile',
        'mel',
        'motdepasse'];

    public function retournerClient($mel, $mdp) {
        return $this->where('mel', $mel)
                    ->where('motdepasse', $mdp)
                    ->first();
    }    
}