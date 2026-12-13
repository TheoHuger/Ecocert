<?php

namespace App\Models\AjoutProduit;

use CodeIgniter\Model;

class ProduitModel extends Model {

    protected $table = 'produit';

    public function getProduits() {
        $db = \Config\Database::connect();
        return $db->table($this->table)
                        ->select('id_produit, libelle_produit, categorie.id_categorie, libelle_categorie')
                        ->join('categorie', 'produit.id_categorie=categorie.id_categorie')
                        ->orderBy('id_categorie, libelle_produit')
                        ->get()
                        ->getResult();
    }
}