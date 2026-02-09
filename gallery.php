<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Gallery - AAKANKSHA 2026</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="img/logo.png" rel="icon">
  <link href="img/logo.png" rel="logo">
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/venobox/1.9.3/venobox.min.css">
  
  <link href="styles.css" rel="stylesheet">
  
  <style>
    .gallery-hero {
      padding: 160px 0 80px;
      background: linear-gradient(rgba(142, 68, 173, 0.9), rgba(44, 62, 80, 0.9)), url('img/bg.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
    }
    .gallery-container { padding: 60px 0; }
    .gallery-item {
      margin-bottom: 30px;
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .gallery-item img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      transition: 0.3s;
    }
    .gallery-item:hover img { transform: scale(1.1); }
    #header { background: rgba(255, 255, 255, 0.98); }
  </style>
</head>

<body>
  <?php include 'header.php'; ?>

  <section class="gallery-hero">
    <div class="container">
      <h1>Event Gallery</h1>
      <p>Capturing the vibrant moments of AAKANKSHA</p>
    </div>
  </section>

  <main class="container gallery-container">
    <div class="row">
      <?php 
        // Aap yahan apne images ke numbers loop kar sakte hain ya manually likh sakte hain
        for($i=1; $i<=32; $i++) { 
          // Check if file is .webp or .jpg as per your folder
          echo '
          <div class="col-lg-4 col-md-6">
            <div class="gallery-item">
              <a href="img/gallery/'.$i.'.webp" class="venobox" data-gall="myGallery">
                <img src="img/gallery/'.$i.'.webp" alt="Gallery Image '.$i.'">
              </a>
            </div>
          </div>';
        }
      ?>
    </div>
  </main>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/venobox/1.9.3/venobox.min.js"></script>
  <script src="main.js"></script>

  <script>
    $(document).ready(function(){
      $('.venobox').venobox();
    });
  </script>
</body>
</html>