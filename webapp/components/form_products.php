<?php
// ini_set ("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);
include_once("../lib/query_functions.php");
?>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

  <div class="row mb-3">
    <label for="prodname" class="col-sm-4 col-form-label form-label">Cerca per nome del prodotto</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="prodname" name="prodname">
    </div>
  </div>

  <div class="row mb-3">
      <label for="negozio" class="col-sm-4 col-form-label form-label">Filtra per negozio</label>
      <div class="col-sm-8">
          <select name="negozio" id="negozio" class="form-select">
          <option value="">Tutti i negozi</option>
          <?php option_negozio(false); ?>
          </select>
      </div>
  </div>

    <div class="row mb-3">
    <label for="sort" class="col-sm-4 col-form-label form-label">Ordina per</label>
    <div class="col-sm-8">
        <select name="sort" id="sort" class="form-select">
        <option value="">Nessun ordinamento</option>
        <option value="prezzo asc">Prezzo crescente</option>
        <option value="prezzo desc">Prezzo decrescente</option>
        <option value="pezzi asc">Numero pezzi crescente</option>
        <option value="pezzi desc">Numero pezzi decrescente</option>
        </select>
    </div>
    </div>

    <div class="row mb-3">
    <label for="sort" class="col-sm-4 col-form-label form-label">Filtra per categoria:</label>
    <div class="col-sm-8">
        <select name="filtro_cat" class="form-select">
          <option value="">Tutte le categorie</option>
          <?php option_categoria();?>
        </select>
    </div>
    </div>

  

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Cerca</button>
  </div>
</form>
