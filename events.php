<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Events - AAKANKSHA 2026</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Permanent+Marker&family=Orbitron:wght@900&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <link href="styles.css" rel="stylesheet">

  <style>
    .events-hero {
      padding: 160px 0 80px;
      background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(142, 68, 173, 0.9)), url('img/bg.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
    }

    /* Main Category Cards */
    .cat-card {
      cursor: pointer;
      transition: 0.3s;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      background: #fff;
      margin-bottom: 20px;
      border: none;
    }
    .cat-card img { width: 100%; height: 200px; object-fit: cover; transition: 0.5s; }
    .cat-card:hover img { transform: scale(1.1); }
    .cat-card h5 { 
      padding: 15px; 
      margin: 0; 
      text-align: center; 
      font-weight: 700; 
      color: #2c3e50;
      font-family: 'Poppins', sans-serif;
    }
    .cat-card:hover h5 { background: #8e44ad; color: #fff; }
    
    /* Sub-event Section Details */
    .event-details-box { 
      display: none; 
      margin-top: 40px; 
      padding: 40px; 
      background: #fdfdfd; 
      border-radius: 20px; 
      box-shadow: 0 10px 40px rgba(0,0,0,0.08); 
    }

    /* Large Sub-event Cards */
    .sub-event-card {
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      transition: 0.3s;
      height: 100%;
      border: 1px solid #eee;
    }
    .sub-event-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(142, 68, 173, 0.2);
    }
    .sub-event-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .sub-event-info {
      padding: 15px;
      text-align: center;
    }
    .sub-event-info h6 {
      font-weight: 700;
      margin: 0;
      color: #2c3e50;
      font-size: 0.95rem;
    }

    .reg-section { 
      text-align: center; 
      border-top: 1px solid #eee; 
      padding-top: 30px; 
      margin-top: 30px; 
    }
    .reg-btn { 
      background: #8e44ad; 
      color: #fff; 
      padding: 15px 50px; 
      border-radius: 50px; 
      font-weight: 700; 
      text-decoration: none; 
      display: inline-block; 
      transition: 0.3s;
      border: none;
    }
    .reg-btn:hover { background: #f39c12; color: #fff; transform: scale(1.05); }
  </style>
</head>

<body>
  <?php include 'header.php'; ?>

  <section class="events-hero">
    <div class="container">
      <h1 style="font-family: 'Caveat', cursive; font-size: 5.5rem;">The Stage is Yours</h1>
      [cite_start]<p>Select a category to explore all 49 events [cite: 45]</p>
    </div>
</section>

  <main class="container py-5">
      <div class="row g-4 justify-content-center">
          <div class="col-lg-2 col-md-4 col-6">
              <div class="cat-card" onclick="showDetails('music')">
                  <img src="img/events/music.jpeg" alt="Music">
                  <h5>Music</h5>
              </div>
          </div>
          <div class="col-lg-2 col-md-4 col-6">
              <div class="cat-card" onclick="showDetails('dance')">
                  <img src="img/events/dance.jpeg" alt="Dance">
                  <h5>Dance</h5>
              </div>
          </div>
          <div class="col-lg-2 col-md-4 col-6">
              <div class="cat-card" onclick="showDetails('literary')">
                  <img src="img/events/literrayevent.jpeg" alt="Literary">
                  <h5>Literary</h5>
              </div>
          </div>
          <div class="col-lg-2 col-md-4 col-6">
              <div class="cat-card" onclick="showDetails('theatre')">
                  <img src="img/events/theatre.jpeg" alt="Theatre">
                  <h5>Theatre</h5>
              </div>
          </div>
          <div class="col-lg-2 col-md-4 col-6">
              <div class="cat-card" onclick="showDetails('finearts')">
                  <img src="img/events/finearts.png" alt="Fine Arts">
                  <h5>Fine Arts</h5>
              </div>
          </div>
          <div class="col-lg-2 col-md-4 col-6">
              <div class="cat-card" onclick="showDetails('misc')">
                  <img src="img/events/miscallenous.jpeg" alt="Misc">
                  <h5>Misc</h5>
              </div>
          </div>
      </div>

      <div id="music" class="event-details-box">
          <div class="text-center mb-5"><h2 class="fw-bold" style="color: #8e44ad;">Music Events</h2></div>
          <div class="row g-4 justify-content-center">
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/solovocal.webp" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Solo Vocal: Folk/Classical</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/western.webp" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Solo Vocal: Western/Bollywood</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/1.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Instrumental Solo</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/groupsong.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Group Songs (Indian/Western)</h6></div></div></div>
          </div>
          <div class="reg-section"><a href="YOUR_MUSIC_FORM_LINK" target="_blank" class="reg-btn">Register for Music</a></div>
      </div>

      <div id="dance" class="event-details-box">
          <div class="text-center mb-5"><h2 class="fw-bold" style="color: #8e44ad;">Dance Events</h2></div>
          <div class="row g-4 justify-content-center">
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/solodance.webp" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Solo Dance (Classical/Film/Western)</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/groupdance.webp" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Group Dance (Folk/Film)</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/creative.webp" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Choreography & Creative</h6></div></div></div>
          </div>
          <div class="reg-section"><a href="YOUR_DANCE_FORM_LINK" target="_blank" class="reg-btn">Register for Dance</a></div>
      </div>

      <div id="literary" class="event-details-box">
          <div class="text-center mb-5"><h2 class="fw-bold" style="color: #8e44ad;">Literary Events</h2></div>
          <div class="row g-4 justify-content-center">
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/story.png" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Essay & Story Writing</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/poetry.png" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Poetry Recitation</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/debate.png" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Debate & Elocution</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/quiz.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Quiz Competition</h6></div></div></div>
          </div>
          <div class="reg-section"><a href="https://forms.gle/4VXP6kQYWXaizNEh9" target="_blank" class="reg-btn">Register for Literary</a></div>
      </div>

      <div id="theatre" class="event-details-box">
          <div class="text-center mb-5"><h2 class="fw-bold" style="color: #8e44ad;">Theatre Events</h2></div>
          <div class="row g-4 justify-content-center">
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/drama.webp" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Drama & Skit</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/2.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Mime & Monoacting</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/mimicry.png" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Stand-up & Mimicry</h6></div></div></div>
          </div>
          <div class="reg-section"><a href="YOUR_THEATRE_FORM_LINK" target="_blank" class="reg-btn">Register for Theatre</a></div>
      </div>

      <div id="finearts" class="event-details-box">
          <div class="text-center mb-5"><h2 class="fw-bold" style="color: #8e44ad;">Fine Arts Events</h2></div>
          <div class="row g-4 justify-content-center">
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/painting.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Painting & Sketching</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/rangoli.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Mehandi & Rangoli</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/creative_arts.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Collage & Poster Making</h6></div></div></div>
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/photo.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Photography & Cartooning</h6></div></div></div>
          </div>
          <div class="reg-section"><a href="YOUR_FINEARTS_FORM_LINK" target="_blank" class="reg-btn">Register for Fine Arts</a></div>
      </div>

      <div id="misc" class="event-details-box">
          <div class="text-center mb-5"><h2 class="fw-bold" style="color: #8e44ad;">Miscellaneous Events</h2></div>
          <div class="row g-4 justify-content-center">
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/speakers/Treasure Hunt.png" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Treasure Hunt</h6></div></div></div>
              <!--<div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/cycle.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Slow Cycling</h6></div></div></div>-->
              <div class="col-lg-3 col-md-6"><div class="sub-event-card"><img src="img/events/face.jpg" onerror="this.src='img/placeholder.jpg'"><div class="sub-event-info"><h6>Face of the Fest</h6></div></div></div>
          </div>
          <div class="reg-section"><a href="YOUR_MISC_FORM_LINK" target="_blank" class="reg-btn">Register for Misc</a></div>
      </div>

  </main>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="main.js"></script>

  <script>
    function showDetails(id) {
        // Instant hide logic to prevent hang
        const boxes = document.querySelectorAll('.event-details-box');
        boxes.forEach(box => box.style.display = 'none');
        
        const selected = document.getElementById(id);
        if (selected) {
            selected.style.display = 'block';
            
            // Simplified Scroll to prevent jerks
            const yOffset = -100;
            const y = selected.getBoundingClientRect().top + window.pageYOffset + yOffset;
            window.scrollTo({ top: y, behavior: 'auto' });
        }
    }
  </script>
</body>
</html>