<h3 class="text-center mb-4">Registrazione</h3>

<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" 
      class="container">

  <!-- Codice fiscale -->
  <div class="row mb-3">
    <label for="cf" class="col-sm-4 col-form-label">Codice fiscale</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="cf" name="cf" maxlength="16" required>
    </div>
  </div>

  <!-- Nome -->
  <div class="row mb-3">
    <label for="nome" class="col-sm-4 col-form-label">Nome</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="nome" name="nome" required>
    </div>
  </div>

  <!-- Cognome -->
  <div class="row mb-3">
    <label for="cognome" class="col-sm-4 col-form-label">Cognome</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="cognome" name="cognome" required>
    </div>
  </div>

  <!-- Via e civico -->
  <div class="row mb-3">
    <label for="via" class="col-sm-4 col-form-label">Via e civico</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="via" name="via" required>
    </div>
  </div>

  <!-- Città -->
  <div class="row mb-3">
    <label for="citta" class="col-sm-4 col-form-label">Città</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="citta" name="citta" required>
    </div>
  </div>

  <!-- Username -->
  <div class="row mb-3">
    <label for="usr" class="col-sm-4 col-form-label">Username</label>
    <div class="col-sm-8">
      <input type="text" class="form-control" id="usr" name="usr" required>
    </div>
  </div>

  <!-- Password -->
  <div class="row mb-4">
    <label for="psw" class="col-sm-4 col-form-label">Password</label>
    <div class="col-sm-8">
      <input type="password" class="form-control" id="psw" name="psw" required>
    </div>
  </div>

  <!-- Submit -->
  <div class="text-center">
    <button type="submit" class="btn btn-primary">Registrati</button>
  </div>
</form>
