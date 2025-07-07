<form action="<?php $_SERVER['PHP_SELF'];?>" method="POST" class="form-personalizzata">
    <div>
        <label for="codice">Codice</label>
        <input type="text" class="form-control" name="codicecat" maxlength="4" pattern="^C[A-Z0-9]{3}$" required placeholder="es: C12A" >
    </div>
    <div>
        <label for="nome">Nome</label>
        <input type="text" class="form-control" name="nomecat" maxlength="30" required>
    </div>

    <div class="justify-content-center d-flex mt-3">
        <button type="submit" class="btn btn-primary" name="aggiungicat">Aggiungi categoria</button>
    </div>
</form>