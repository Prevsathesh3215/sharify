<?php $url = "http://localhost/practical-test/public/index.php"; ?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Bitcount+Prop+Single+Ink:wght,SZP1,SZP2@100..900,62,8&display=swap"
    rel="stylesheet">

  <style>
    body {
      font-family: "Bitcount Prop Single Ink", sans-serif;
      background-color: #212529;
      color: white;
    }

    h1 {
      font-weight: 700;
      font-size: 60px;
      color: white !important;
    }

    * {
      color: white !important;
    }

    .btn-icon {
      width: 60px;
      height: 60px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 28px;
    }

    .navbar {
      background-color: #2d3748 !important;
      border-bottom: 1px solid #4a5568;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-dark {
      background-color: #4a5568;
      border-color: #718096;
      color: white;
    }

    .btn-dark:hover {
      background-color: #718096;
      border-color: #a0aec0;
      color: white;
    }
  </style>

  <title>Star's Practical Test - Sharify</title>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <button class="btn btn-dark fw-bold m-1 mr-5">Sharify</button>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <div class="navbar-nav ms-auto">
          <button class="btn btn-dark fw-bold m-1" data-bs-toggle="modal" data-bs-target="#adminLoginModal">
            Admin Login
          </button>
          <button class="btn btn-dark fw-bold m-1">Login</button>
          <button class="btn btn-dark fw-bold m-1">Sign Up</button>
        </div>
      </div>
    </div>
  </nav>

  <div class="container" style="margin-top: 260px;">
    <h1 class="mb-3 text-white" style="font-size: 70px;">Share this page</h1>

    <div class="d-flex flex-wrap gap-2">
      <button onclick="share('facebook')" class="btn btn-primary rounded-circle btn-icon" style="background-color: #1877f2; border-color: #1877f2;">
        <i class="bi bi-facebook"></i>
      </button>

      <button class="btn btn-info rounded-circle btn-icon m-1" onclick="share('twitter')" style="background-color: #1da1f2; border-color: #1da1f2;">
        <i class="fa-brands fa-twitter"></i>
      </button>

      <button class="btn btn-success rounded-circle btn-icon m-1" onclick="share('whatsapp')" style="background-color: #25d366; border-color: #25d366;">
        <i class="fa-brands fa-whatsapp"></i>
      </button>

      <button class="btn rounded-circle btn-icon m-1" onclick="share('telegram')" style="background-color: #0088cc; border-color: #0088cc; color: white;">
        <i class="fa-brands fa-telegram"></i>
      </button>

      <button class="btn btn-dark rounded-circle btn-icon m-1" onclick="share('email')" style="background-color: #6c757d; border-color: #6c757d;">
        <i class="fa-solid fa-envelope"></i>
      </button>

      <img src="../assets/sharing.png" alt="Example image"
        style="position: absolute; top: 80px; right: 200px; width:700px; opacity: 0.8;">
    </div>
  </div>

  <div class="modal fade" id="adminLoginModal" tabindex="-1" aria-labelledby="adminLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-white">
        <div class="modal-header border-secondary">
          <h5 class="modal-title" id="adminLoginModalLabel">Admin Login</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="adminLoginForm" novalidate>
            <div class="mb-3">
              <label for="adminEmail" class="form-label text-white">Email address</label>
              <input type="email" class="form-control bg-dark text-white border-secondary" id="adminEmail" required>
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>

            <div class="mb-3">
              <label for="adminPassword" class="form-label text-white">Password</label>
              <input type="password" class="form-control bg-dark text-white border-secondary" id="adminPassword"
                minlength="6" required>
              <div class="invalid-feedback">Password must be at least 6 characters.</div>
            </div>

            <button type="submit" class="btn btn-light w-100 fw-bold">Login</button>
          </form>
        </div>
      </div>
    </div>
  </div>


  <script>

    document.getElementById('adminLoginForm').addEventListener('submit', function (event) {
      event.preventDefault();

      const form = event.target;
      if (!form.checkValidity()) {
        event.stopPropagation();
        form.classList.add('was-validated');
        return;
      }

      const email = document.getElementById('adminEmail').value.trim();
      const password = document.getElementById('adminPassword').value.trim();

      fetch('../admin/login.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ email: email, password: password })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Login successful!');
          const modal = bootstrap.Modal.getInstance(document.getElementById('adminLoginModal'));
          modal.hide();
          window.location.href = '../admin/dashboard.php';
        } else {
          alert(data.message);
        }
      })
      .catch(error => {
        alert('Login failed. Please try again.');
      });
    });


    function share(platform) {
      const pageUrl = "<?php echo $url; ?>";
      const pageTitle = "Check out this amazing page!";
      const shareText = pageTitle + " " + pageUrl;
      
      let shareUrl = "";
      
      switch(platform) {
        case "facebook":
          shareUrl = "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(pageUrl);
          break;
        case "twitter":
          shareUrl = "https://twitter.com/intent/tweet?text=" + encodeURIComponent(shareText);
          break;
        case "whatsapp":
          shareUrl = "https://wa.me/?text=" + encodeURIComponent(shareText);
          break;
        case "telegram":
          shareUrl = "https://t.me/share/url?url=" + encodeURIComponent(pageUrl) + "&text=" + encodeURIComponent(pageTitle);
          break;
        case "email":
          shareUrl = "mailto:?subject=" + encodeURIComponent(pageTitle) + "&body=" + encodeURIComponent(shareText);
          break;
        default:
          console.log("Unknown platform:", platform);
          return;
      }
      
      // Open sharing URL
      window.open(shareUrl, "_blank", "width=600,height=400");
      
      // Track the share
      fetch("track.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ pageUrl, platform })
      });
    }

  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>