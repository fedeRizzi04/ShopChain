<div class="card p-3">
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

        <div class="mb-2">
            <label >Vuoi modificare la tua password?</label>
        </div>

        <div class="card-body text-center">
            <div class="mb-2">
                <input type="password" name="oldpsw" class="form-control" placeholder="Inserisci la tua password" required>
            </div>
            <div class="mb-2">
                <input type="password" name="newpsw" class="form-control" placeholder="Inserisci la tua nuova password" required>
            </div>
            <div class="scheda-pulsante-wrapper">
                    <button type="submit" name="cambia_password" class="btn btn-primary btn-sm">
                        Modifica password
                    </button>
            </div>
        </form>
    </div>

</div>