<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Animal World</title>

<link rel="stylesheet" href="./css/bootstrap.css">
<link rel="stylesheet" href="./css/style.css">

</head>

<body>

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

<h1 class="mb-4">Animal World</h1>

<div class="row">

<div class="col-md-4">
<input
type="text"
class="form-control form-control-lg"
placeholder="Search Animals"
/>
</div>

<div class="col-md-8 d-flex justify-content-end align-items-center">

<ul class="nav">

<li class="nav-item">
<a href="#" class="nav-link">Home</a>
</li>

<li class="nav-item">
<a href="php/behavior.php" class="nav-link text-bg-primary rounded-3">Behavior</a>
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

<div class="row text-center g-4">

<div class="col-md-4">

<div class="card animal-card p-4">

<img
src="https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=800&q=80"
class="home-circle mx-auto"
alt="Lion"
>

<h5 class="mt-3">Lion</h5>

</div>

</div>

<div class="col-md-4">

<div class="card animal-card p-4">

<img
src="https://images.unsplash.com/photo-1557050543-4d5f4e07ef46?auto=format&fit=crop&w=800&q=80"
class="home-circle mx-auto"
alt="Elephant"
>

<h5 class="mt-3">Elephant</h5>

</div>

</div>

<div class="col-md-4">

<div class="card animal-card p-4">

<img
src="https://images.unsplash.com/photo-1570481662006-a3a1374699e8?auto=format&fit=crop&w=800&q=80"
class="home-circle mx-auto"
alt="Dolphin"
>

<h5 class="mt-3">Dolphin</h5>

</div>

</div>

</div>

</div>

</main>

<footer class="text-center mt-4">
<h5>&copy; 2025 Animal Behavior Project</h5>
</footer>

<script src="./js/bootstrap.bundle.min.js"></script>
<script src="./js/darkmodetoggle.js"></script>
<script src="./js/script.js"></script>

</body>
</html>