<?php

namespace App\Models\AjoutProduit;

use CodeIgniter\Model;

class ProduitCertificatModel extends Model {

    protected $table = 'produit_certificat';

    public function insertProduits($id_certificat, $id_produit) {
        $db = \Config\Database::connect();
            return $db->table($this->table)
                    ->insert([
                        'id_certificat' => $id_certificat,
                        'id_produit' => $id_produit,
                    ]);
                    
    }
}
