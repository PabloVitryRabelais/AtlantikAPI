<?php
namespace App\Models;
use CodeIgniter\Model;

class ModeleProduit extends Model
{
    protected $table = 'produit';
    protected $primaryKey = 'reference'; 
    protected $useAutoIncrement = false;
    protected $returnType = 'object'; 
    protected $allowedFields = ['reference', 'libelle', 'prixht', 'quantiteenstock', 'image'];
}