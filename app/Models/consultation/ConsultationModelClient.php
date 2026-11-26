<?php

namespace App\Models\consultation;

use CodeIgniter\Model;
class ConsultationModelClient extends Model {
    protected $table = 'client';

    public function getClient($nom,$pays,$departement,$ville){
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);
        $builder->select('client.id_client AS id_client, client.nom_commercial AS nom_client, ville.nom_ville AS ville_client, ville.code_postal AS cp_client');
                
        $builder->join('ville','ville.id = client.id_ville','left');
        $builder->join('departement','departement.code_departement = ville.code_departement','left');
        $builder->join('pays','pays.id = ville.id_pays','left');
        
        if (!empty($nom)) {
            $builder->like('client.nom_commercial', $nom);
        }

        if (!empty($pays)) {
            $builder->where('pays.nom_pays', $pays); 
        }

        if (!empty($departement) && $departement !== 'Tous' && $departement !== 'Hors France') {
            $builder->where('departement.nom_departement', $departement);
        }

        if (!empty($ville)) {
            $builder->like('ville.nom_ville', $ville);
        }
        
        $builder->orderBy('client.nom_commercial');

        
        return $builder->get()->getResult();
    }
 
}