document.addEventListener('DOMContentLoaded', function() {
  const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
  const navbar = document.getElementById('navbar');
  const header = document.getElementById('header');

  // 1. Mobile Menu Toggle
  if (mobileNavToggle) {
    mobileNavToggle.addEventListener('click', function(e) {
      navbar.classList.toggle('navbar-mobile');
      this.classList.toggle('active');
      const isMobile = navbar.classList.contains('navbar-mobile');
      document.body.style.overflow = isMobile ? 'hidden' : 'auto';
    });
  }

  // 2. Menu close logic - Link click karne par menu band ho jayega
  document.querySelectorAll('.navbar a').forEach(link => {
    link.addEventListener('click', () => {
      if (navbar.classList.contains('navbar-mobile')) {
        navbar.classList.remove('navbar-mobile');
        document.body.style.overflow = 'auto';
        // Toggle button icon ko wapas reset karne ke liye (agar active class use ho rahi hai)
        if (mobileNavToggle) mobileNavToggle.classList.remove('active');
      }
    });
  });

  // 3. Header Scroll Effect
  window.addEventListener('scroll', function() {
    if (window.scrollY > 100) {
      header.classList.add('header-scrolled');
    } else {
      header.classList.remove('header-scrolled');
    }
  });

  // 4. Gallery Auto-Scroll (Owl Carousel)
  if (typeof jQuery !== 'undefined' && $('.gallery-carousel').length) {
    $('.gallery-carousel').owlCarousel({
      loop: true,
      margin: 15,
      autoplay: true,         // Automatic scrolling start hogi
      autoplayTimeout: 3000,  // 3 seconds ki speed
      autoplayHoverPause: true,
      nav: false,
      dots: true,
      responsive: {
        0: { items: 1 },
        600: { items: 3 },
        1000: { items: 4 }
      }
    });

    if ($.isFunction($.fn.venobox)) {
      $('.venobox').venobox();
    }
  }
});