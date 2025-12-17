<header class="navbar navbar-expand-lg navbar-light bg-light" style="z-index: 10;">
  <div class="container-fluid">
    <a class="navbar-brand text-primary text-bold fs-2" href="/">
      <img src="../../assets/images/logo.png" height="60" width="60" alt="logo" />
      WathTane
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">Accueil</a>
        </li>
        <?php if (!isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="/html/login.php">Se connecter</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/html/signup.php">S'inscrire</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="/html/messages/dashboard.php">Messages</a>
          </li>
          <li class="nav-item btn mx-auto bg-danger">
            <a class="nav-link text-white" href="/html/logout.php">Se déconecter</a>
          </li>
          <li class="nav-item mt-4">
            <a class="nav-link text-center" href="#">
              <kbd class="p-2 bg-primary"><?= $_SESSION['first_name'] ?? "Prénom" ?>
                <?= $_SESSION['last_name'] ?? "Nom" ?>
                <small><?= $_SESSION['tel'] ?></small>
              </kbd>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</header>
