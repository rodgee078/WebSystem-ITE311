<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Web System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .nav-link {
            color: #007bff !important;
            font-weight: 500;
            margin-left: 20px;
        }
        .nav-link:hover {
            color: #0056b3 !important;
        }
        .nav-link.active {
            color: #0056b3 !important;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <span class="navbar-brand text-primary fw-bold">My Web System</span>
            <div class="navbar-nav flex-row">
                <a href="http://localhost/ITE311-CORPUZ" class="nav-link <?= $page === 'home' ? 'active' : '' ?>">Home</a>
                <a href="http://localhost/ITE311-CORPUZ/about" class="nav-link <?= $page === 'about' ? 'active' : '' ?>">About</a>
                <a href="http://localhost/ITE311-CORPUZ/contact" class="nav-link <?= $page === 'contact' ? 'active' : '' ?>">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <p class="card-text text-muted">This is my web</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>