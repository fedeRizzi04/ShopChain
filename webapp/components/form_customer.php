<h3 class="text-center mb-4">Registrazione</h3>
<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
    <!-- Codice fiscale -->
    <div class="mb-3">
    <label for="cf" class="form-label">Codice fiscale</label>
    <input type="text" class="form-control" id="cf" name="cf" maxlength="16" required>
    </div>

    <!-- Nome -->
    <div class="mb-3">
    <label for="nome" class="form-label">Nome</label>
    <input type="text" class="form-control" id="nome" name="nome" required>
    </div>

    <!-- Cognome -->
    <div class="mb-3">
    <label for="cognome" class="form-label">Cognome</label>
    <input type="text" class="form-control" id="cognome" name="cognome" required>
    </div>

    <!-- Via con civico -->
    <div class="mb-3">
    <label for="indirizzo" class="form-label">Via e civico</label>
    <input type="text" class="form-control" id="via" name="via" required>
    </div>

    <!-- Città -->
    <div class="mb-3">
    <label for="citta" class="form-label">Città</label>
    <input type="text" class="form-control" id="citta" name="citta" required>
    </div>

    <!-- Username -->
    <div class="mb-3">
    <label for="usr" class="form-label">Username</label>
    <input type="text" class="form-control" id="usr" name="usr" required>
    </div>

    <!-- Password -->
    <div class="mb-3">
    <label for="psw" class="form-label">Password</label>
    <input type="password" class="form-control" id="psw" name="psw" required>
    </div>

    <!-- Submit -->
    <div class="text-center">
    <button type="submit" class="btn btn-success">Registrati</button>
    </div>
</form>

