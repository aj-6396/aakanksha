<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us - AAKANKSHA 2026</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="img/logo.png" rel="icon">
  <link href="img/logo.png" rel="logo">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <link href="styles.css" rel="stylesheet">

  <style>
    .contact-hero {
      padding: 160px 0 80px;
      background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(142, 68, 173, 0.9)), url('img/bg.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
    }

    .contact-info-card {
      padding: 30px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      height: 100%;
      text-align: center;
      transition: 0.3s;
    }

    .contact-info-card:hover { transform: translateY(-5px); }

    .contact-info-card i {
      font-size: 2.5rem;
      color: #8e44ad;
      margin-bottom: 20px;
    }

    .contact-form-wrapper {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .form-control {
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #eee;
      margin-bottom: 20px;
    }

    #header { background: rgba(255, 255, 255, 0.98); }
  </style>
</head>

<body>
  <?php include 'header.php'; ?>

  <section class="contact-hero">
    <div class="container">
      <h1>Contact Us</h1>
      <p>Have questions? We are here to help!</p>
    </div>
  </section>

  <main class="container py-5">
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="contact-info-card">
          <i class="fas fa-map-marker-alt"></i>
          <h4>Venue</h4>
          <p>Institute of Science, Banaras Hindu University, Varanasi - 221005</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="contact-info-card">
          <i class="fas fa-envelope"></i>
          <h4>Email Us</h4>
          <p>isc.aakanksh2025@gmail.com</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="contact-info-card">
          <i class="fas fa-phone-alt"></i>
          <h4>Call Us</h4>
          <p>Abhinay: +91 9807007464<br>Deepak: +91 9955882269</p>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="ratio ratio-16x9 h-100">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3608.238627344445!2d82.9902!3d25.2677!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398e323000000001%3A0x673479f64860b777!2sInstitute%20of%20Science%2C%20BHU!5e0!3m2!1sen!2sin!4v1700000000000" style="border:0; border-radius:15px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="contact-form-wrapper">
          <h3 class="mb-4">Send a Message</h3>
          <form action="#" method="POST">
            <div class="row">
              <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="col-md-6">
                <input type="email" class="form-control" placeholder="Your Email" required>
              </div>
            </div>
            <input type="text" class="form-control" placeholder="Subject" required>
            <textarea class="form-control" rows="5" placeholder="Message" required></textarea>
            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" style="background: #8e44ad; border: none;">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </main>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="main.js"></script>
</body>
</html>