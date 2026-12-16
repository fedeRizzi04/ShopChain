<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

  <div class="row mb-3">
    <label for="prodname" class="col-sm-4 col-form-label form-label">Cerca per nome del cliente</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="nomecliente">
    </div>
  </div>

  <div class="row mb-3">
    <label for="prodname" class="col-sm-4 col-form-label form-label">Cerca per cognome del cliente</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" name="cognomecliente">
    </div>
  </div>

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Cerca</button>
  </div>
</form>