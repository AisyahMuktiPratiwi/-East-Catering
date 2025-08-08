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
  <link rel="shortcut icon" href="images/cactering.jpg" type="">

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

<body class="sub_page">
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/cactering.jpg" alt="">
    </div>
    <!-- header section -->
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
            <ul class="navbar-nav mx-auto">
              <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
              <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
              <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
              <li class="nav-item active"><a class="nav-link" href="book.php">Reservasi <span class="sr-only">(current)</span></a></li>
                <li class="nav-item"><a class="nav-link" href="add_testimonials.php">Testimoni <span class="sr-only">(current)</span></a></li>
            </ul>
          
          </div>
        </nav>
      </div>
    </header>
  </div>

  <!-- book section -->
  <section class="book_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>Rencanakan Acara Anda</h2>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form_container">
            <form id="booking-form" action="simpan_booking.php" method="POST">
              <input type="hidden" name="cart_data" id="cart-data-hidden">

              <div><input name="full_name" type="text" class="form-control" placeholder="Nama Lengkap Anda" required /></div>
              <div><input name="whatsapp_number" type="tel" class="form-control" placeholder="Nomor WhatsApp Aktif" required /></div>
              <div>
                <select name="event_type" class="form-control nice-select wide" required>
                  <option value="" disabled selected>Pilih Jenis Acara</option>
                  <option value="Pernikahan">Pernikahan</option>
                  <option value="Ulang Tahun">Ulang Tahun</option>
                  <option value="Rapat Kantor">Rapat Kantor / Seminar</option>
                  <option value="Syukuran">Syukuran / Acara Keluarga</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>
              <div class="form-row">
                <div class="col-md-6">
                  <input name="guest_count" type="number" class="form-control" min="20" placeholder="Jumlah Tamu (Pax)" required />
                </div>
                <div class="col-md-6">
                  <input name="event_date" type="date" class="form-control" required />
                </div>
              </div>
              <div><textarea name="address" class="form-control" rows="3" placeholder="Alamat Lengkap Lokasi Acara" required></textarea></div>
            
              <input type="hidden" name="cart_data" id="cart_data" />
              <div class="btn_box"><button type="submit">Kirim Permintaan</button></div>
              <div class="form_info text-black mt-3 text-center">
                <small>Tim kami akan segera menghubungi Anda untuk detail penawaran.</small>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map_container">
            <iframe src="https://www.google.com/maps/embed?..." style="border:0; width: 100%; height: 100%; min-height: 450px;" allowfullscreen loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- footer section -->
  <footer class="footer_section">...</footer>

  <!-- Scripts -->
  <script src="js/jquery-3.4.1.min.js"></script>
<script>
  document.getElementById("booking-form").addEventListener("submit", function (e) {
    let cart = localStorage.getItem("cart");

    // 1. Cek apakah keranjang kosong
    if (!cart || JSON.parse(cart).length === 0) {
      e.preventDefault();
      alert("Keranjang Anda kosong. Silakan pilih menu terlebih dahulu.");
      window.location.href = "menu.php"; // Arahkan user kembali ke menu
    } else {
      // 2. Konfirmasi sebelum kirim
      let confirmSubmit = confirm("Anda yakin ingin melakukan pemesanan dengan detail paket ini?");
      if (!confirmSubmit) {
        e.preventDefault();
        return;
      }

      // 3. Masukkan data ke input hidden
      document.getElementById("cart_data").value = cart;

      // 4. Kosongkan localStorage setelah submit (boleh disini)
      localStorage.removeItem("cart");
    }
  });
</script>

 

</body>
</html>
