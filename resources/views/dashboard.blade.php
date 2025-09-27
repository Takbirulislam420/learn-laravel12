<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">MyApp</a>
      <div class="d-flex">
        <form method="POST" action="/logout">
          @csrf
          <button type="submit" class="btn btn-outline-danger">Log Out</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="text-center">
      <h1>Welcome, {{$name}}</h1>
      <p class="lead">You are now logged in to your dashboard.</p>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
