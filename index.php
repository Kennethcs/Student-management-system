<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BUSED</title>
    <link rel="stylesheet" href="./main.css" />
    <script type="text/javascript" src="./propiedades.js"></script>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <header class="container-fluid bg-white d-flex justify-content-center">
      <div class="d-flex justify-content-center align-items-center">
        <img src="./imagenes/bused4.png" alt="BUSED Logo" class="img-fluid" id="logoPrincipal">
      </div>
    </header>

    <nav class="navbar navbar-expand-lg bg-body-tertiary p-3" id="menu">
      <div class="container-fluid">
        <a class="navbar-brand" href="#"
          ><span class="text-primary fs-5 fw-bold">Menú</span>
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.html"
                >Inicio</a
              >
            </li>
            <li>
              <a class="nav-link" href="#">Empresas</a>
            </li>
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Ingreso
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Estudiante</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li><a class="dropdown-item" href="#">Administrador</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li><a class="dropdown-item" href="#">Profesor</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Cursos
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="./agregarContabilidad.html">Contabilidad básica</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li><a class="dropdown-item" href="#">Excel para principiantes</a></li>
                <li><hr class="dropdown-divider" /></li>
                <li><a class="dropdown-item" href="#">Marketing digital</a></li>

              </ul>
            </li>
          </ul>
          <div>
            <button id="btnLogin" type="button" class="btn btn-secondary ps-5 pe-5" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Log in</button>
          </div>
        </div>
      </div>
    </nav>
    <div id="carouselExampleInterval" class="carousel slide justify-content-center" data-bs-ride="carousel">
      <div class="carousel-inner opacity-75">
        <div class="carousel-item active" data-bs-interval="10000">
          <img src="./imagenes/kindle-1867751_1280.jpg" class="d-block w-100" alt="slide1">
          <div class="card-img-overlay row align-items-center justify-content-center" >
            <div class="col-sm-6 text-center bg-primary-subtle opacity-75 p-4 rounded-4">
              <h5 class="fs-1 text-uppercase fw-bolder">CONTABILIDAD</h5>
              <p class="fs-1 fw-medium text-primary">Obtenga conocimientos básicos en contabilidad</p>
              <img class="imgCarrusel" src="./imagenes/contabilidad.png" alt="">
            </div>
          </div>
        </div>
        <div class="carousel-item" data-bs-interval="10000">
          <img src="./imagenes/office-620822_1280.jpg" class="d-block w-100" alt="slide2">
          <div class="card-img-overlay row align-items-center justify-content-center" >
            <div class="col-sm-6 text-center bg-primary-subtle opacity-75 p-4 rounded-4">
              <h5 class="fs-1 text-uppercase fw-bolder">EXCEL PARA PRINCIPIANTES</h5>
              <p class="fs-1 fw-medium text-primary">Conviértase en un experto en Excel</p>
              <img class="imgCarrusel" src="./imagenes/excel.png" alt="">
            </div>
          </div>
        </div>
        <div class="carousel-item" data-bs-interval="10000">
          <img src="./imagenes/student-849822_1280.jpg" class="d-block w-100" alt="slide3">
          <div class="card-img-overlay row align-items-center justify-content-center" >
            <div class="col-sm-6 text-center bg-primary-subtle opacity-75 p-4 rounded-4">
              <h5 class="fs-1 text-uppercase fw-bolder">MARKETING DIGITAL</h5>
              <p class="fs-1 fw-medium text-primary">Sea un experto en posicionamiento digital</p>
              <img class="imgCarrusel" src="./imagenes/marketing.png" alt="">
            </div>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>


<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content bg-primary">
      <div class="modal-header">
        <h1 class="modal-title text-center" id="staticBackdropLabel">ACCESO</h1>
        <button type="button" class="btn-close me-4" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="login.php" class="bg-primary my-auto">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label fs-3 text-light fw-bold">Correo electrónico:</label>
            <input type="email" name="correoElectronico" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
          </div>
          <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label fs-3 text-light fw-bold">Contraseña:</label>
            <input type="password" name="contrasena" class="form-control" id="exampleInputPassword1">
          </div>
          <div>
            <label for="exampleInputPassword1" class="form-label fs-3 text-light fw-bold">*Rol:</label>
            <input type="text" name="rol" class="form-control" id="exampleInputPassword1">
            <span class="text-light">*Debe ingresar 'estudiante' o 'profesor' solamente</span>
          </div>
          <div class="mx-auto p-2" style="width: 100px;">
            <button type="submit" value="Insertar" name="aceptar" class="btn btn-light">Aceptar</button>
          </div>
        </form>
      </div>
      <div class="modal-footer mx-auto p-2" style="width: 100px;">
        <button type="button" class="btn btn-outline-light mb-5 mt-3" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="text-center text-lg-start bg-body-tertiary text-muted">
  <!-- Section: Social media -->
  <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
    <!-- Left -->
    <div class="me-5 d-none d-lg-block">
      <span>Mantente conectado con nosotros:</span>
    </div>
    <!-- Left -->

    <!-- Right -->
    <div>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-facebook-f"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-twitter"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-google"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-linkedin"></i>
      </a>
      <a href="" class="me-4 text-reset">
        <i class="fab fa-github"></i>
      </a>
    </div>
    <!-- Right -->
  </section>
  <!-- Section: Social media -->

  <!-- Section: Links  -->
  <section class="">
    <div class="container text-center text-md-start mt-5">
      <!-- Grid row -->
      <div class="row mt-3">
        <!-- Grid column -->
        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
          <!-- Content -->
          <h6 class="text-uppercase fw-bold mb-4">
            <i class="fas fa-gem me-3"></i>Bussines Education
          </h6>
          <p>
            En nuestro sitio web de capacitaciones empresariales, te invitamos a embarcarte en un viaje de crecimiento y éxito. Nuestro lema es simple pero poderoso: Potencia tu éxito empresarial. Aquí, encontrarás una amplia gama de recursos y cursos diseñados para impulsar tu desarrollo profesional y el de tu equipo.
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">
            Productos
          </h6>
          <p>
            <a href="#!" class="text-reset">Angular</a>
          </p>
          <p>
            <a href="#!" class="text-reset">React</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Vue</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Laravel</a>
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">
            Nuestros links
          </h6>
          <p>
            <a href="#!" class="text-reset">Pricing</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Settings</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Orders</a>
          </p>
          <p>
            <a href="#!" class="text-reset">Help</a>
          </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
          <!-- Links -->
          <h6 class="text-uppercase fw-bold mb-4">Contacto</h6>
          <p><i class="fas fa-home me-3"></i> San José, Costa Rica</p>
          <p>
            <i class="fas fa-envelope me-3"></i>
            info@example.com
          </p>
          <p><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
          <p><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
        </div>
        <!-- Grid column -->
      </div>
      <!-- Grid row -->
    </div>
  </section>
  <!-- Section: Links  -->

  <!-- Copyright -->
  <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2024 Copyright:
    <a class="text-reset fw-bold" href="https://www.google.com/">Bused.com</a>
  </div>
  <!-- Copyright -->
</footer>
<!-- Footer -->
    

    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
      integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
      crossorigin="anonymous"
    ></script>

    
  </body>
</html>
