<?php
if (session_status() === PHP_SESSION_NONE) {
        session_start();
}
?>

<div class="container mt-5">
    <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>
    <nav class="navbar navbar-expand-lg bg-body-tertiary navbar-personalizzata">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="/manager/home.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Gestisci negozi
                  </a>
                  <ul class="dropdown-menu">
                    <li>
                      <a class="dropdown-item" href="/manager/home.php">
                        <i class="bi bi-shop"></i> Negozi attivi
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/manager/closedstores.php">
                        <i class="bi bi-door-closed"></i> Negozi chiusi
                      </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="/manager/addshop.php">    
                            <i class="bi bi-plus-circle-fill"></i> Aggiungi negozio
                        </a>                    
                    </li>
                  </ul>
                </li>
              
                <li class="nav-item">
                  <a class="nav-link" href="/manager/manageproducts.php">Gestisci prodotti</a>
                </li>
   
                <li class="nav-item">
                  <a class="nav-link" href="/manager/managecustomers.php">Gestisci clienti</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="/manager/showsuppliers.php">Fornitori e fatture</a>
                </li>

            </ul>

          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

            <li class="nav-item">
                <a class="nav-link" href="/manager/manager_account.php">
                  <i class="bi bi-person-circle icona-account"></i>
                </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/index.php?log=del"><i class="bi bi-box-arrow-right icona-account"></i></a>
            </li>

          

        </ul>
      </div>
    </nav>
</div> 