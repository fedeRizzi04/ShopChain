<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

  <div class="row mb-3">
    <label for="prodname" class="col-sm-4 col-form-label form-label">Cerca per nome del prodotto</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="prodname" name="prodname">
    </div>
  </div>

  <div class="text-center">
    <button type="submit" class="btn btn-primary">Cerca</button>
  </div>
</form>