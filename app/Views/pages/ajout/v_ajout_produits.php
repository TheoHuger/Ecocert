<body>
    <div class="container mt-4 mb-5">

        <h2 class="mb-4">Enregistrement des produits du certificat</h2>

        <!-- TODO 1 : action du formulaire (vers ta route POST) -->
        <form action="<?= site_url('ajoutProduit') ?>" method="post">

            <!-- TODO 2 : champ caché qui transporte l'id du certificat -->
            <input type="hidden" name="idCertificat" value="<?= $idCertificat ?>">

            <div class="row">

                <!-- TODO 3 : ouvrir ici la boucle foreach sur les catégories -->
                <?php foreach ($lesCategories as $idCategorie => $categorie) { ?>

                    <div class="col-md-4 mb-3">
                        <h5 class="mb-3">Catégorie : <?= $categorie['libelle'] ?> </h5> <!-- TODO 4 : libellé de la catégorie -->

                        <!-- TODO 5 : ouvrir ici une boucle for qui répète 3 fois le select -->
                        <?php for ($i = 0; $i < 3; $i++) { ?>

                            <select class="form-select mb-2" name="produit"> <!-- TODO 6 : le name -->
                                <?php foreach ($categorie['produits'] as $unProduit) { ?>
                                    <option value="<?= $unProduit->id_produit ?>">
                                        <?= esc($unProduit->libelle_produit) ?>
                                    </option>
                                <?php } ?>
                                <!-- fin TODO 7 -->
                            </select>
                            <!-- fin TODO 5 -->
                        <?php } ?>

                    </div>
                    <!-- fin TODO 3 -->
                <?php } ?>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success px-4">Valider</button>
            </div>
        </form>
    </div>
</body>
</html>