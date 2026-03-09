<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>

  <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Viaggia</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('home')}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('chi-siamo')}}">Chi siamo</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('servizi')}}">Servizi</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    <div class="container my-5">
<h1 class="text-center mb-4">Servizi</h1>

<p class="text-center lead mb-5">
  Al momento offro solo due cose semplici legate ai viaggi.
</p>

<div class="row justify-content-center">
  <div class="col-md-5 mb-4">
    <div class="card shadow-sm border-0">
    <div class="card-body text-center">
<h4>Itinerario personalizzato</h4>
<p>Ti preparo un viaggio su misura.</p>
</div>
    </div>
  </div>
</div>


<div class="row justify-content-center">
  <div class="col-md-5 mb-4">
    <div class="card shadow-sm border-0">
    <div class="card-body text-center">
<h4>Consulenza veloce</h4>
<p>Chiamata o chat di 45 minuti per rispondere alle tue domande.</p>
</div>
    </div>
  </div>
</div>

    </div>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>