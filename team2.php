<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Our Team - AAKANKSHA 2026</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link href="styles.css" rel="stylesheet">
  <link href="img/logo.png" rel="icon">
  <link href="img/logo.png" rel="logo">

  <style>
    /* Team Page Specific Styles */
    body {
      background-color: #f8f9fa;
    }

    .team-hero {
      padding: 160px 0 80px;
      background: linear-gradient(rgba(142, 68, 173, 0.9), rgba(44, 62, 80, 0.9)), url('img/bg.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
    }

    .section-title {
      text-align: center;
      margin: 60px 0 40px;
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
      color: #8e44ad;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: relative;
    }

    .section-title::after {
      content: '';
      display: block;
      width: 50px;
      height: 3px;
      background: #f39c12;
      margin: 10px auto;
    }

    .team-card {
      background: white;
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      margin-bottom: 30px;
      border-top: 4px solid transparent;
      height: calc(100% - 30px);
    }

    .team-card:hover {
      transform: translateY(-10px);
      border-top: 4px solid #f39c12;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    .member-img {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 20px;
      border: 5px solid #f1f1f1;
    }

    .member-name {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: 5px;
      color: #2c3e50;
    }

    .member-role {
      color: #8e44ad;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      display: block;
    }

    .member-dept {
      color: #7f8c8d;
      font-size: 0.85rem;
      font-style: italic;
      margin-bottom: 15px;
      display: block;
    }

    .social-links-team {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .social-links-team a {
      color: #bdc3c7;
      font-size: 1.3rem;
      transition: 0.3s;
    }

    .social-links-team a:hover {
      transform: scale(1.2);
    }

    .link-whatsapp:hover { color: #25D366; }
    .link-email:hover { color: #ea4335; }
    .link-linkedin:hover { color: #0077b5; }
    .link-insta:hover { color: #e4405f; }

    /* Fix for Header background on subpages */
    #header {
      background: rgba(255, 255, 255, 0.98);
    }
  </style>
</head>

<body>

 <?php include 'header.php'; ?>

  <section class="team-hero">
    <div class="container">
      <h1>Organizing Committee</h1>
      <p>The Visionaries and Leaders of AAKANKSHA 2026</p>
    </div>
  </section>

  <main class="container pb-5">

    <h2 class="section-title">Institute Of Science</h2>
    <div class="row justify-content-center">
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <img src="img/team/dean.jpg" alt="Dean" class="member-img">
          <h4 class="member-name">Prof. Rajesh Kumar Srivastava</h4>
          <span class="member-role">Dean</span>
          <span class="member-dept">Institute of Science, BHU</span>
          <div class="social-links-team">
            <a href="mailto:dean@bhu.ac.in" class="link-email"><i class="fas fa-envelope"></i></a>
            <a href="#" class="link-linkedin"><i class="fab fa-linkedin"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <img src="img/team/director.jpg" alt="Director" class="member-img">
          <h4 class="member-name">Prof. Sanjay Kumar</h4>
          <span class="member-role">Director</span>
          <span class="member-dept">Institute of Science, BHU</span>
          <div class="social-links-team">
            <a href="mailto:director@bhu.ac.in" class="link-email"><i class="fas fa-envelope"></i></a>
            <a href="#" class="link-linkedin"><i class="fab fa-linkedin"></i></a>
          </div>
        </div>
      </div>
    </div>

    <h2 class="section-title">Faculty Advisors</h2>
    <div class="row justify-content-center">
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <img src="img/team/advisor.jpg" alt="Advisor" class="member-img">
          <h4 class="member-name">Prof. MADHU G TAPADIA</h4>
          <span class="member-role">Student Advisor</span>
          <span class="member-dept">Institute of Science, BHU</span>
          <div class="social-links-team">
            <a href="mailto:advisor@bhu.ac.in" class="link-email"><i class="fas fa-envelope"></i></a>
            <a href="#" class="link-linkedin"><i class="fab fa-linkedin"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="team-card">
          <img src="img/team/professor.jpg" alt="Professor" class="member-img">
          <h4 class="member-name">Prof. Name</h4>
          <span class="member-role">Professor In-Charge</span>
          <span class="member-dept">Department Name</span>
          <div class="social-links-team">
            <a href="mailto:prof@bhu.ac.in" class="link-email"><i class="fas fa-envelope"></i></a>
            <a href="#" class="link-linkedin"><i class="fab fa-linkedin"></i></a>
          </div>
        </div>
      </div>
    </div>

    <h2 class="section-title">Aakanksha Student Team</h2>
    <div class="row">
      <div class="col-lg-3 col-md-6">
        <div class="team-card">
          <img src="img/team/abhinaynarayansingh.jpg" alt="Abhinay Singh" class="member-img">
          <h4 class="member-name">Abhinay Narayan Singh</h4>
          <span class="member-role">Festival Coordinator</span>
          <span class="member-dept">Department of DST-CIMS</span>
          <div class="social-links-team">
            <a href="https://wa.me/91XXXXXXXXXX" target="_blank" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
            <a href="mailto:abhinay@example.com" class="link-email"><i class="fas fa-envelope"></i></a>
            <a href="#" class="link-linkedin"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
    <div class="team-card">
      <img src="img/team/placeholder.jpg" alt="Team Member" class="member-img">
      <h4 class="member-name">Student Name</h4>
      <span class="member-role">Event Manager</span>
      <span class="member-dept">Department Name</span>
      <div class="social-links-team">
        <a href="#" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="link-email"><i class="fas fa-envelope"></i></a>
        <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="team-card">
      <img src="img/team/placeholder.jpg" alt="Team Member" class="member-img">
      <h4 class="member-name">Student Name</h4>
      <span class="member-role">Event Manager</span>
      <span class="member-dept">Department Name</span>
      <div class="social-links-team">
        <a href="#" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="link-email"><i class="fas fa-envelope"></i></a>
        <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="team-card">
      <img src="img/team/placeholder.jpg" alt="Team Member" class="member-img">
      <h4 class="member-name">Student Name</h4>
      <span class="member-role">Event Manager</span>
      <span class="member-dept">Department Name</span>
      <div class="social-links-team">
        <a href="#" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="link-email"><i class="fas fa-envelope"></i></a>
        <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="team-card">
      <img src="img/team/placeholder.jpg" alt="Team Member" class="member-img">
      <h4 class="member-name">Student Name</h4>
      <span class="member-role">Event Manager</span>
      <span class="member-dept">Department Name</span>
      <div class="social-links-team">
        <a href="#" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="link-email"><i class="fas fa-envelope"></i></a>
        <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="team-card">
      <img src="img/team/placeholder.jpg" alt="Team Member" class="member-img">
      <h4 class="member-name">Student Name</h4>
      <span class="member-role">Event Manager</span>
      <span class="member-dept">Department Name</span>
      <div class="social-links-team">
        <a href="#" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="link-email"><i class="fas fa-envelope"></i></a>
        <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="team-card">
      <img src="img/team/placeholder.jpg" alt="Team Member" class="member-img">
      <h4 class="member-name">Student Name</h4>
      <span class="member-role">Event Manager</span>
      <span class="member-dept">Department Name</span>
      <div class="social-links-team">
        <a href="#" class="link-whatsapp"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="link-email"><i class="fas fa-envelope"></i></a>
        <a href="#" class="link-insta"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>
      </div>

  </main>
  <?php include 'footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
  
  <script src="main.js"></script>
</body>

</html>