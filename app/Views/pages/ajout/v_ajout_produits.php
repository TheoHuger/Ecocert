<body>
    <div class="container mt-4 mb-5">

        <h2 class="mb-4">Enregistrement des produits du certificat</h2>

        <form action="<?= site_url('ajoutProduit') ?>" method="post">

            <input type="hidden" name="idCertificat" value="<?= $idCertificat ?>">

            <div class="row">

                <?php foreach ($lesCategories as $idCategorie => $categorie) { ?>

                    <div class="col-md-4 mb-3">
                        <h5 class="mb-3">Catégorie : <?= $categorie['libelle'] ?> </h5> 
                        <?php for ($i = 0; $i < 3; $i++) { ?>

                            <select class="form-select mb-2" name="produits[<?= $idCategorie ?>][]"> 
                                <option value="">Sélectionner...</option>
                                <?php foreach ($categorie['produits'] as $unProduit) { ?>
                                    <option value="<?= $unProduit->id_produit ?>">
                                        <?= esc($unProduit->libelle_produit) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        <?php } ?>

                    </div>
                <?php } ?>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success px-4">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>