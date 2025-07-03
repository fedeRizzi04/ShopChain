<div class="card p-3">

    <div class="mb-2">
        <p>Vuoi modificare la tua password?</p>
    </div>

    <div class="card-body text-center">
        <div class="mb-2">
            <input type="password" name="oldpsw" placeholder="Inserisci la tua password" required>
        </div>
        <div class="mb-2">
            <input type="password" name="newpsw" placeholder="Inserisci la tua nuova password" required>
        </div>
        <div class="scheda-pulsante-wrapper">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                <button type="submit" name="modale_indirizzo" class="btn btn-primary btn-sm">
                    Modifica indirizzo
                </button>
            </form>
        </div>
    </div>

</div>