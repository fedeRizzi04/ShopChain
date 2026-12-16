<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

    <label for="codice">Codice:</label>
    <input type="text" id="codice" name="codice" maxlength="6" pattern="^N[0-9]{4}[A-Z]$" placeholder="es: N1234A" required>

    <label for="via_civico">Via e civico:</label>
    <input type="text" id="via_civico" name="via_civico" maxlength="100" required>

    <label for="citta">Città:</label>
    <input type="text" id="citta" name="citta" maxlength="30" required>

    <label for="attivo">Attivo:</label>
    <select id="attivo" name="attivo" required>
        <option value="1" selected>Sì</option>
        <option value="0">No</option>
    </select>

    <label for="responsabile">Responsabile:</label>
    <input type="text" id="responsabile" name="responsabile" maxlength="50" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="50" pattern="^[a-zA-Z0-9._%-]+@shopchain\.com$" placeholder="esempio@shopchain.com" required>
    
    <div class="justify-content-center d-flex mt-3">
        <button type="submit" class="btn btn-primary" name="inserisci_negozio">Aggiungi Negozio</button>
    </div>
</form>