<!DOCTYPE html>
<html>
<head>
  <title>Keranjang Belanja</title>
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <link href="css/responsive.css" rel="stylesheet" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
</head>
<body class="sub_page">
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/cactering.jpg" alt="">
    </div>

    <!-- header -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.php">
            <span>East Catering</span>
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  mx-auto ">
              <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
              <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
              <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
              <li class="nav-item"><a class="nav-link" href="book.php">Reservasi</a></li>
               </li>
                <li class="nav-item"><a class="nav-link" href="add_testimonials.php">Testimoni <span class="sr-only">(current)</span></a></li>
            </ul>
            <div class="user_option">
              <a class="cart_link" href="cart.php"><i class="fa fa-shopping-cart" style="color:gold; font-size: 28px;margin-top: 12px"></i></a>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">0</span>
              </a>

                  <a href="" class="Konsultasi_gratis">


           
                Konsultasikan sekarang
              </a>
            </div>
          </div>
        </nav>
      </div>
    </header>
  </div>

  <!-- Cart Table -->
  <div class="container mt-5 mb-5">
    <h2 class="mb-4">Detail Keranjang</h2>
    <table class="table table-bordered" id="cart-table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Harga</th>
          <th>Qty</th>
          <th>Subtotal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody></tbody>
      <tfoot>
        <tr>
          <td colspan="3" class="text-right"><strong>Total</strong></td>
          <td id="cart-total">Rp 0</td>
          <td></td>
        </tr>
      </tfoot>
    </table>

    <div class="d-flex justify-content-between mt-4">
      <a href="menu.php" class="btn btn-secondary">&#8592; Kembali ke Menu</a>
      <button id="checkout-btn" class="btn btn-success">Checkout</button>
    </div>
  </div>

  <!-- Script -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    function formatRupiah(angka) {
      return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function renderCart() {
      let cart = JSON.parse(localStorage.getItem("cart")) || [];
      let tbody = $('#cart-table tbody');
      tbody.empty();
      let total = 0;

      cart.forEach((item, i) => {
        let subtotal = item.harga * item.qty;
        total += subtotal;

        tbody.append(`
          <tr>
            <td>${item.nama}</td>
            <td>${formatRupiah(item.harga)}</td>
            <td>
              <input type="number" min="1" class="form-control form-control-sm qty-input" data-index="${i}" value="${item.qty}" style="width: 80px;">
            </td>
            <td>${formatRupiah(subtotal)}</td>
            <td><button class="btn btn-sm btn-danger delete" data-index="${i}">Hapus</button></td>
          </tr>
        `);
      });

      $('#cart-total').text(formatRupiah(total));
      $('#cart-count').text(cart.length);
    }

    $(document).ready(function () {
      renderCart();

      $('#cart-table').on('change', '.qty-input', function () {
        let cart = JSON.parse(localStorage.getItem("cart"));
        let index = $(this).data('index');
        let newQty = parseInt($(this).val());

        if (!isNaN(newQty) && newQty > 0) {
          cart[index].qty = newQty;
          localStorage.setItem("cart", JSON.stringify(cart));
          renderCart();
        } else {
          alert("Qty harus lebih dari 0.");
          $(this).val(cart[index].qty);
        }
      });

      $('#cart-table').on('click', '.delete', function () {
        let cart = JSON.parse(localStorage.getItem("cart"));
        cart.splice($(this).data('index'), 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCart();
      });

      $('#checkout-btn').click(function () {
        let cart = JSON.parse(localStorage.getItem("cart")) || [];

        // Cek item tertentu harus minimal 300 pax
        for (let item of cart) {
          let name = item.nama.toLowerCase();
          if ((name.includes("bronze") || name.includes("silver") || name.includes("gold")) && item.qty < 300) {
            alert("Paket " + item.nama + " minimal harus 300 pax!");
            return;
          }
        }

        if (cart.length === 0) {
          alert("Keranjang masih kosong.");
          return;
        }

        if (confirm('Anda yakin ingin melakukan pemesanan dengan detail paket ini?')) {
          window.location.href = "book.php";
        }
      });
    });
  </script>
</body>
</html>
