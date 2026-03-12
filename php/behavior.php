<?php
require('../includes/header.php');
?>

<header class="mb-5">
  <div class="container mt-5">

    <div class="d-flex justify-content-end">
      <div class="btn-group">
        <button class="btn btn-secondary btn-sm" data-bs-theme-value="dark">Dark</button>
      </div>
      <div class="btn-group ms-2">
        <button class="btn btn-light btn-sm border" data-bs-theme-value="light">Light</button>
      </div>
    </div>

    <h1 class="mb-4">Animal Behavior</h1>

    <div class="row align-items-center">
      <div class="col-md-4">
        <input
          type="text"
          class="form-control form-control-lg"
          placeholder="Search Animals"
        />
      </div>

      <div class="col-md-8 user-menu d-flex justify-content-end align-items-center">
        <ul class="nav">
          <li class="nav-item">
            <a href="../index.php" class="nav-link">Home</a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link text-bg-primary rounded-3">Behavior</a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">Habitat</a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">Species</a>
          </li>
        </ul>
      </div>
    </div>

  </div>
</header>

<main>
  <div class="container">
    <div class="content-box">

      <h2 class="mb-4 text-center">Behavior of Three Animals</h2>

      <div class="row g-4">

        <div class="col-md-4">
          <div class="card animal-card h-100">
            <div class="d-flex justify-content-center p-3">
              <img
                src="https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=800&q=80"
                class="img-fluid rounded picture-size2"
                alt="Lion"
              />
            </div>
            <div class="card-body">
              <h3 class="card-title">Lion</h3>
              <p class="card-text">
                Lions usually live in groups called prides. They protect their area,
                rest for long hours, and hunt mostly for food. They are strong and social animals.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card animal-card h-100">
            <div class="d-flex justify-content-center p-3">
              <img
                src="https://images.unsplash.com/photo-1557050543-4d5f4e07ef46?auto=format&fit=crop&w=800&q=80"
                class="img-fluid rounded picture-size2"
                alt="Elephant"
              />
            </div>
            <div class="card-body">
              <h3 class="card-title">Elephant</h3>
              <p class="card-text">
                Elephants are calm and intelligent animals. They move in herds,
                care for each other, and use sounds and body language to communicate.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card animal-card h-100">
            <div class="d-flex justify-content-center p-3">
              <img
                src="https://images.unsplash.com/photo-1570481662006-a3a1374699e8?auto=format&fit=crop&w=800&q=80"
                class="img-fluid rounded picture-size2"
                alt="Dolphin"
              />
            </div>
            <div class="card-body">
              <h3 class="card-title">Dolphin</h3>
              <p class="card-text">
                Dolphins are playful and very smart. They live in groups,
                help each other, and use sounds to communicate while swimming together.
              </p>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</main>

<?php
require('../includes/footer.php');
?>