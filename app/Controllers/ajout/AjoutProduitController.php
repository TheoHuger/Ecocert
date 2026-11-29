<?php

namespace App\Controllers\ajout;

use App\Controllers\BaseController;

class AjoutProduitController extends BaseController {

    public function ajoutProduits() {
        $m_produits = model('App\Models\AjoutProduit\ProduitModel');
        $lesProduits = $m_produits->getProduits();
        $liste = [];
        foreach ($lesProduits as $unProduit) {
            if (!isset($liste[$unProduit->id_categorie])) { 
                $liste[$unProduit->id_categorie] = [
                    'libelle' => $unProduit->libelle_categorie,
                    'produits' => [],
                ];
            }
            $liste[$unProduit->id_categorie]['produits'][] = $unProduit;

        }


        echo '<pre>';
        print_r($liste);
        echo '</pre>';
    }

    # public function enregistrerProduits{
    #}
}
