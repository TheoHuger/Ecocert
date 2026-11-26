<?php

namespace App\Models\AjoutProduit;

use CodeIgniter\Model;
class ProduitModel extends Model {
    protected $table = 'produit';

    public function getProduits($id_produit,$pays,$departement,$ville){