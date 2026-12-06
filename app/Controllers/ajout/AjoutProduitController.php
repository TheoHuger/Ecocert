<?php

namespace App\Controllers\ajout;

use App\Controllers\BaseController;

class AjoutProduitController extends BaseController {

    public function ajoutProduits(int $id): string {
        $m_produits = model('App\Models\AjoutProduit\ProduitModel');
        $lesProduits = $m_produits->getProduits();
        $entete['titre'] = "Enregistrement des produits";
        parent::initPage($entete);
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
        $data['lesCategories'] = $liste;
        $data['idCertificat'] = $id;
        return view('pages/ajout/v_ajout_produits', $data);
    }

    public function enregistrerProduits() {
        $post = $this->request;
        $id = $post->getPost('idCertificat');
        $choix = $post->getPost('produits');

        $resultat = [];                                // la liste vide au départ
        foreach ($choix as $unchoix) {              // 1re boucle : chaque choix
            foreach ($unchoix as $unElement) {        // 2e boucle : chaque elements des choix
                if ($unElement !== '') {                 // si l'element n'est pas vide
                    $resultat[] = $unElement;            // on l'ajoute à la fin de la liste
                }
            }
        }

        // 2. Enregistrer chaque produit choisi pour ce certificat
        $m_produitCertificat = model('App\Models\AjoutProduit\ProduitCertificatModel');
        foreach ($resultat as $unProduit) {
            $m_produitCertificat->insertProduits($id, $unProduit);
        }

        // 3. Retour à la page de saisie d'un certificat
        return redirect()->to('ajoutCertificat')->with('succes', 'Produits du certificat enregistrer avec succés');
    }
}
