<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

  <label for="codice" class="form-label">Codice prodotto*</label>
  <input type="text" class="form-control" name="codice" placeholder="Es: P123AB" pattern="^P[A-Z0-9]{5}" maxlength="6" required>
  <small class="text-muted d-block mb-2">Il codice deve iniziare con 'P' e avere 6 caratteri in totale, lettere maiuscole o cifre.</small>

  <label for="nome" class="form-label">Nome prodotto*</label>
  <input type="text" class="form-control" id="nome" name="nome" placeholder="Nome del prodotto" maxlength="30" required>

  <label for="descrizione" class="form-label">Descrizione*</label>
  <textarea class="form-control" id="descrizione" name="descrizione" placeholder="Descrizione del prodotto" required></textarea>

  <label for="immagine" class="form-label">URL immagine</label>
  <input type="url" class="form-control" id="immagine" name="immagine" placeholder="https://esempio.com/immagine.jpg">

  <div class="d-flex justify-content-end mt-3">
    <button class="btn btn-primary" name="inserisci_prodotto" type="submit">Inserisci</button>
  </div>
</form>