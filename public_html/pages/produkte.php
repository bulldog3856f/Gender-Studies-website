<?php
  require_once(__DIR__ . "/../pageElements/sessionStart.php");
?>
<!DOCTYPE html>
<html>

<head>
  <?php
  include(__DIR__ . "/../pageElements/metadata.php")
  ?>

  <style>
    .price {
      font-weight: bold;
      color: #0d6efd;
    }
  </style>

</head>

<body>
  <!--Header-inclusion-->


  <main>
    <section class="hero-section text-center">
      <div class="container" id='questionLine'>
        <h1 class="display-4" id="questionTitle"></h1>
      </div>
    </section>
    <div id="productlist" class="container py-3"></div>

    <?php
    include(__DIR__ . "/../pageContents/createProductCards.html");
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
      crossorigin="anonymous"></script>

  </main>
  <!-- Footer inclusion -->
  <?php
  include(__DIR__ . "/../pageElements/footer.html")
  ?>

</body>

</html>