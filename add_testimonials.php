<?php require_once 'backend/config.php'; ?>
<!DOCTYPE html>
<html>

<head>
  <!-- (head section seperti sebelumnya) -->
  <link rel="shortcut icon" href="images/cactering.jpg" type="">
  <title> East Catering | Testimoni </title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">

  <!-- ✅ ALERT setelah submit -->
  <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <script>
      alert("Terima kasih! Testimoni Anda berhasil dikirim.\nAdmin akan mengonfirmasi testimoni Anda untuk menghindari spam.");
    </script>
  <?php endif; ?>

  <div class="hero_area">
    <div class="bg-box"><img src="images/cactering.jpg" alt=""></div>
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.php"><span>East Catering</span></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class=""></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
              <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
              <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
              <li class="nav-item"><a class="nav-link" href="book.php">Reservasi</a></li>
              <li class="nav-item"><a class="nav-link" href="testimonials_form.php">Testimoni <span class="sr-only">(current)</span></a></li>
            </ul>
          </div>
        </nav>
      </div>
    </header>
  </div>

  <!-- testimonial form section -->
  <section class="book_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>Kirim Testimoni Anda</h2>
        <p>Masukan Anda sangat berarti bagi kami.</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="form_container">
            <form action="process_add_testimonial.php" method="POST">
              <div class="form-group">
                <input type="text" name="customer_name" class="form-control" placeholder="Nama Anda" required>
              </div>
              <div class="form-group">
                <textarea name="comment" class="form-control" rows="5" placeholder="Tulis testimoni Anda di sini..." required></textarea>
              </div>
              <div class="btn_box text-center">
              <button type="submit" name="submit" class="btn btn-success px-5">Kirim Testimoni</button>

              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </section>

 <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <h4>
              Kontak Kami
            </h4>
            <div class="contact_link_box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Location
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  Call +62 85183136675
                </span>
              </a>
              <a href="">
                <i class="fa fa-instagram" aria-hidden="true"></i>
                <span>
                  @eastcatering_
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo">
              East Catering
            </a>
            <p>
              Necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with
            </p>
            <div class="footer_social">
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4>
            Jam Operasional
          </h4>
          <p>
            Setiap Hari
          </p>
          <p>
            08.00 Am -10.00 Pm
          </p>
        </div>
      </div>
      <div class="footer-info">
      
      </div>
    </div>
  </footer>
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
</body>
</html>
