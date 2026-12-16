<h3 class="text-center mb-4">Registrazione nuovo cliente</h3>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" 
      class="container form-personalizzata">


    <label for="cf" class="col-sm-4 col-form-label">Codice fiscale</label> <br>
    <input type="text" class="form-control" id="cf" name="cf" maxlength="16" required>


    <label for="nome" class="col-sm-4 col-form-label">Nome</label> <br>
    <input type="text" class="form-control" id="nome" name="nome" required>


    <label for="cognome" class="col-sm-4 col-form-label">Cognome</label> <br>
    <input type="text" class="form-control" id="cognome" name="cognome" required>


    <label for="via" class="col-sm-4 col-form-label">Via e civico</label> <br>
    <input type="text" class="form-control" id="via" name="via" required>


    <label for="citta" class="col-sm-4 col-form-label">Città</label> <br>
    <input type="text" class="form-control" id="citta" name="citta" required>


    <label for="usr" class="col-sm-4 col-form-label">Username</label> <br>
    <input type="text" class="form-control" id="usr" name="usr" required>


    <label for="psw" class="col-sm-4 col-form-label">Password</label> <br>
    <input type="password" class="form-control" id="psw" name="psw" required>
   

  <div class="text-center">
    <button type="submit" name="reg_cust" class="btn btn-primary">Registrati</button>
  </div>
</form>
