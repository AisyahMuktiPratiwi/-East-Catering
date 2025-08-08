<?php
require_once 'backend/config.php';
?>
<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />


  <title> East Catering </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>

<body>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php if (isset($_SESSION['sukses'])): ?>
  <script>
    alert("<?= $_SESSION['sukses'] ?>");
  </script>
  <?php unset($_SESSION['sukses']); ?>
<?php endif; ?>

  <div class="hero_area">
    <div class="bg-box">
      <img src="images/cactering.jpg" alt="">
    </div>
    <!-- header section strats -->
    <header class="header_section">
  <div class="container">
    <nav class="navbar navbar-expand-lg custom_nav-container ">
      <a class="navbar-brand" href="index.php">
        <span>
          East Catering
        </span>
      </a>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class=""> </span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav  mx-auto ">
          <li class="nav-item active">
            <a class="nav-link" href="index.php">Beranda <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="menu.php">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">tentang kami</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="book.php">Reservasi </a>
          </li>
            <li class="nav-item"><a class="nav-link" href="add_testimonials.php">Testimoni <span class="sr-only">(current)</span></a></li>
            
          </ul>
        <div class="user_option">
              <a class="cart_link" href="cart.php">
              <i class="fa fa-shopping-cart" style="color:gold; font-size: 28px;margin-top: 12px"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
            </a>
          <a href="" class="Konsultasi_gratis">
            Konsultasi Gratis
          </a>
        </div>
      </div>
    </nav>
  </div>
</header>
    <!-- end header section -->
    <!-- slider section -->
    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      
                    </h1>
                    <p>
                      Jadikan setiap momen tak terlupakan dengan hidangan istimewa dari kami. Kami menyediakan solusi katering profesional yang elegan untuk segala jenis acara Anda. Kualitas terjamin, harga tetap bersahabat. Lihat pilihan paket kami sekarang.
                    </p>
                    <div class="btn-box">
                      <a href="" class="btn1">
                        Konsultasi Gratis
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item ">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      Katering Berkelas untuk Acara Spesial Anda
                    </h1>
                    <p>
                      Menyajikan hidangan premium dengan presentasi elegan dan harga bersahabat untuk segala jenis acara Anda.
                    </p>
                    <div class="btn-box">
                      <a href="" class="btn1">
                        Konsultasi Gratis
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>
                      Sempurnakan Hari Bahagia Anda
                    </h1>
                    <p>
                      Biarkan kami mengurus detail kuliner dengan menu pernikahan istimewa yang akan memukau setiap tamu di hari bahagia Anda.
                    </p>
                    <div class="btn-box">
                      <a href="" class="btn1">
                        Konsultasi Gratis
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <ol class="carousel-indicators">
            <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
            <li data-target="#customCarousel1" data-slide-to="1"></li>
            <li data-target="#customCarousel1" data-slide-to="2"></li>
          </ol>
        </div>
      </div>

    </section>
    <!-- end slider section -->
  </div>

  <!-- offer section -->

   <section class="about_section layout_padding">
    <div class="container  ">

      <div class="row">
        <div class="col-md-6 ">
          <div class="img-box">
            <img src="images/logo.png" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                East Catering
              </h2>
            </div>
            <p>
              East Catering, kami tidak hanya meracik bumbu, kami merangkai cerita. Setiap menu yang kami ciptakan adalah hasil dari dedikasi pada bahan baku segar terbaik dan penghormatan pada cita rasa otentik. Kami ingin setiap hidangan yang Anda cicipi tidak hanya lezat, tetapi juga mampu membangkitkan kenangan dan menciptakan momen yang tak terlupakan.
            </p>
            
          </div>
        </div>
      </div>
    </div>
  </section>

 <!-- Paket Kami -->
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
        foreach ($paket as $p) {
          $kategori = strtolower($p['category']);
          $id = $p['id'];
          $nama = htmlspecialchars($p['name']);
          $deskripsi = htmlspecialchars($p['description']);
          $harga = formatRupiah($p['price']) . ' / ' . htmlspecialchars($p['price_type']);
          $gambar = !empty($p['image_url']) ? $p['image_url'] : 'images/default.png';
          $detail = $p['item_details'];
          $collapseId = 'collapse' . $id;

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

<!-- Testimoni -->
<?php
$stmt = $conn->prepare("SELECT customer_name, comment FROM testimonials WHERE status = 'Sudah Dikonfirmasi' ORDER BY created_at DESC");
$stmt->execute();
$testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="client_section layout_padding-bottom">
  <div class="container">
    <div class="heading_container heading_center psudo_white_primary mb_45">
      <h2>Apa Kata Pelanggan Kami</h2>
    </div>
    <div class="carousel-wrap row">
      <div class="owl-carousel client_owl-carousel">
        <?php if (count($testimonials) > 0): ?>
          <?php foreach ($testimonials as $t): ?>
            <div class="item">
              <div class="box">
                <div class="detail-box">
                  <p><?= htmlspecialchars($t['comment']); ?></p>
                  <h6><?= htmlspecialchars($t['customer_name']); ?></h6>
                  <p>Customer</p>
                </div>
                <div class="img-box">
                  <div style="width:90px;height:90px;border-radius:50%;background-color:#eee;display:flex;align-items:center;justify-content:center;font-size:36px;">
                    <i class="fas fa-user"></i>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="item">
            <div class="box">
              <div class="detail-box">
                <p>Belum ada testimoni pelanggan yang dikonfirmasi.</p>
                <h6>Info</h6>
                <p>Admin</p>
              </div>
              <div class="img-box">
                <div style="width:90px;height:90px;border-radius:50%;background-color:#eee;display:flex;align-items:center;justify-content:center;font-size:36px;">
                  <i class="fas fa-user"></i>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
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
<!-- Scripts -->
<script src="js/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="js/bootstrap.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
<script src="js/custom.js"></script>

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

  $('.grid .collapse').on('shown.bs.collapse hidden.bs.collapse', function () {
    setTimeout(function () {
      $grid.isotope('layout');
    }, 400);
  });

  $(".client_owl-carousel").owlCarousel({
    loop: true,
    margin: 10,
    nav: false,
    autoplay: true,
    autoplayTimeout: 5000,
    responsive: {
      0: { items: 1 },
      600: { items: 1 },
      1000: { items: 2 }
    }
  });
});
</script>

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