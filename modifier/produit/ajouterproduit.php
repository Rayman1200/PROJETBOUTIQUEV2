  <?php
// Connexion à la base de données PostgreSQL
$host = 'localhost';
$port = '5432'; // port par défaut de PostgreSQL
$dbname = 'sitedevente';
$user = 'postgres'; // ou le nom de ton utilisateur PostgreSQL
$password = 'raymond2008'; // ton mot de passe PostgreSQL

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

// Vérifier la connexion
if (!$conn) {
    die("Échec de la connexion à PostgreSQL : " . pg_last_error());
}
?>
<form method="POST" action="http://localhost/projetboutiqueV2/codephp/produit/ajouter.php" class="tm-edit-product-form">
                  <div class="form-group mb-3">
                    <label
                      for="name"
                      >Product Name
                    </label>
                    <input
                      id="name"
                      name="name"
                      type="text"
                      class="form-control validate"
                      required
                    />
                  </div>
                  <div class="form-group mb-3">
                    <label
                      for="description"
                      >Description</label
                    >
                    <textarea
                      class="form-control validate"
                      rows="3"
                      name="description"
                      required
                    ></textarea>
                  </div>
                  <div class="form-group mb-3">
                    <label
                      for="category"
                      >Category</label
                    >
                    <select
                      class="custom-select tm-select-accounts"
                      id="category"
                      name="category"
                    >
                  <?php $sql = "SELECT idcategorie, nom FROM categories ORDER BY nom";
                   $result = pg_query($conn, $sql);

            if ($result) {
                while ($row = pg_fetch_assoc($result)) {
                    echo '<option value="' . htmlspecialchars($row['idcategorie']) . '">' . htmlspecialchars($row['nom']) . '</option>';
                }
            } ?>
                    </select>
                  </div>
                  <div class="row">
                      <div class="form-group mb-3 col-xs-12 col-sm-6">
                          <label
                            for="expire_date"
                            >PRIX
                          </label>
                          <input
                            id="stock"
                            name="prix"
                            type="number"
                            class="form-control validate"
                            required
                            min="1"
                          />
                        </div>
                        <div class="form-group mb-3 col-xs-12 col-sm-6">
                          <label
                            for="stock"
                            >Units In Stock
                          </label>
                          <input
                            id="stock"
                            name="stock"
                            type="number"
                            class="form-control validate"
                            required
                            min="1"
                          />
                        </div>
                  </div>
                  
              </div>
              <div class="col-xl-6 col-lg-6 col-md-12 mx-auto mb-4">
                <div class="tm-product-img-dummy mx-auto">
                  <img
                    href=""
                    onclick="document.getElementById('fileInput').click();"
                  >
                </div>
                <div class="custom-file mt-3 mb-3">
                  <input id="fileInput" name="fileInput" type="file" style="display:none;" />
                  <input
                    type="button"
                    class="btn btn-primary btn-block mx-auto"
                    value="UPLOAD PRODUCT IMAGE"
                    onclick="document.getElementById('fileInput').click();"
                  />
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block text-uppercase">Add Product Now</button>
              </div>
            </form>