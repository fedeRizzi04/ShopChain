<?php
if (session_status() === PHP_SESSION_NONE) {
        session_start();
}
?>

<div class="container mt-5">
    <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo $_SESSION['user']?></h1>
    <nav class="navbar navbar-expand-lg bg-body-tertiary navbar-personalizzata">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                  <a class="nav-link" href="/customer/home.php">Home</a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="/customer/addproducts.php">Aggiungi prodotti</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="viewcart.php">Visualizza carrello</a>
                </li>
 
                <li class="nav-item">
                  <a class="nav-link" href="vieworders.php">Visualizza ordini</a>
                </li>
            </ul>

          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

            <li class="nav-item">
                <a class="nav-link" href="customer_account.php">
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