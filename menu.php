<?php
session_start();
require_once 'backend/config.php';
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>East Catering</title>
  <link rel="shortcut icon" href="images/favicon.png" type="">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">

<?php
if (isset($_SESSION['success'])) {
  echo '<div class="alert alert-success" role="alert">' . $_SESSION['success'] . '</div>';
  unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
  echo '<div class="alert alert-danger" role="alert">' . $_SESSION['error'] . '</div>';
  unset($_SESSION['error']);
}
?>

<div class="hero_area">
  <div class="bg-box">
    <img src="images/cactering.jpg" alt="">
  </div>
  <header class="header_section">
    <div class="container">
      <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand" href="index.php">
          <span>East Catering</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
          <span class=""></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav  mx-auto ">
            <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
            <li class="nav-item active"><a class="nav-link" href="menu.php">Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
            <li class="nav-item"><a class="nav-link" href="book.php">Reservasi</a></li>
            <li class="nav-item"><a class="nav-link" href="add_testimonials.php">Testimoni</a></li>
          </ul>
          <div class="user_option">
            <a class="cart_link" href="cart.php">
              <i class="fa fa-shopping-cart" style="color:gold; font-size: 28px;margin-top: 12px"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
            </a>
            <a href="#" class="Konsultasi_gratis">Konsultasikan sekarang</a>
          </div>
        </div>
      </nav>
    </div>
  </header>
</div>

<section class="food_section layout_padding-bottom" style="margin-top: 50px;">
  <div class="container">
    <div class="heading_container heading_center">
      <h2>Paket Kami</h2>
    </div>
    <ul class="filters_menu">
      <li class="active" data-filter="*">Semua</li>
      <li data-filter=".catering">Catering</li>
      <li data-filter=".gubukan">Gubukan</li>
      <li data-filter=".souvenir">Souvenir</li>
    </ul>
    <div class="filters-content">
      <div class="row grid">
        <?php
        function formatRupiah($angka) {
          return 'Rp ' . number_format($angka, 0, ',', '.');
        }
        $paket = $conn->query("SELECT * FROM packages ORDER BY category, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $collapseIndex = 0;
        foreach ($paket as $p) {
          $kategori = strtolower($p['category']);
          $nama = htmlspecialchars($p['name']);
          $deskripsi = htmlspecialchars($p['description']);
          $harga = formatRupiah($p['price']) . ' / ' . htmlspecialchars($p['price_type']);
          $gambar = !empty($p['image_url']) ? $p['image_url'] : 'images/default.png';
          $detail = $p['item_details'];
          $collapseId = $kategori . 'Detail' . $collapseIndex++;
          echo '<div class="col-sm-6 col-lg-4 all ' . $kategori . '">
                  <div class="box">
                    <div class="img-box">
                      <img src="' . htmlspecialchars($gambar) . '" alt="Gambar ' . $nama . '">
                    </div>
                    <div class="detail-box">
                      <div class="detail-content">
                        <h5 class="d-flex justify-content-between align-items-center">'
                          . $nama . '
                          <button class="btn btn-sm add-to-cart ml-2" data-nama="' . $nama . '" data-harga="' . $p['price'] . '">
                            <i class="fas fa-shopping-cart" style="color:gold;"></i>
                          </button>
                        </h5>
                        <p>' . $deskripsi . '</p>
                      </div>
                      <div class="options">
                        <h6 class="price">' . $harga . '</h6>';
          if (!empty($detail)) {
            echo '<button class="btn btn-detail" type="button" data-toggle="collapse" data-target="#' . $collapseId . '" aria-expanded="false" aria-controls="' . $collapseId . '">Lihat Isi</button>';
          }
          echo '</div>';
          if (!empty($detail)) {
            echo '<div class="collapse mt-2" id="' . $collapseId . '"><ul>';
            $items = explode(',', $detail);
            foreach ($items as $item) {
              echo '<li>' . htmlspecialchars(trim($item)) . '</li>';
            }
            echo '</ul></div>';
          }
          echo '</div></div></div>';
        }
        ?>
      </div>
    </div>
  </div>
</section>

<footer class="footer_section">
  <div class="container">
    <div class="row">
      <div class="col-md-4 footer-col">
        <div class="footer_contact">
          <h4>Contact Us</h4>
          <div class="contact_link_box">
            <a href="#"><i class="fa fa-map-marker"></i><span>Location</span></a>
            <a href="#"><i class="fa fa-phone"></i><span>Call +62 85183136675</span></a>
            <a href="#"><i class="fa fa-instagram"></i><span>@eastcatering_</span></a>
          </div>
        </div>
      </div>
      <div class="col-md-4 footer-col">
        <div class="footer_detail">
          <a href="#" class="footer-logo">East Catering</a>
          <p>Necessary, making this the first true generator on the Internet.</p>
        </div>
      </div>
      <div class="col-md-4 footer-col">
        <h4>Jam Operasional</h4>
        <p>Setiap Hari</p>
        <p>08.00 Am -10.00 Pm</p>
      </div>
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script>
  $(document).ready(function () {
    var $grid = $('.grid').isotope({
      itemSelector: '.all',
      layoutMode: 'fitRows',
      transitionDuration: '0.6s'
    });
    $('.filters_menu li').on('click', function () {
      $('.filters_menu li').removeClass('active');
      $(this).addClass('active');
      var filterValue = $(this).attr('data-filter');
      $grid.isotope({ filter: filterValue });
    });
    $('.collapse').on('shown.bs.collapse hidden.bs.collapse', function () {
      $grid.isotope('layout');
    });
  });
</script>
<script>
  function loadCartCount() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    $('#cart-count').text(cart.length);
  }
  $(document).ready(function () {
    loadCartCount();
    $('.add-to-cart').click(function () {
      const nama = $(this).data('nama');
      const harga = $(this).data('harga');
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      const index = cart.findIndex(item => item.nama === nama);
      if (index >= 0) {
        cart[index].qty += 1;
      } else {
        cart.push({ nama: nama, harga: harga, qty: 1 });
      }
      localStorage.setItem("cart", JSON.stringify(cart));
      $('#cart-count').text(cart.length);
    });
  });
</script>
</body>
</html>