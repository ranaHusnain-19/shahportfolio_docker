// =============== SCROLL TO TOP FUNCTIONALITY ===============

// Show/hide scroll button based on scroll position
function toggleScrollButton() {
  const scrollUp = document.getElementById('scroll-up');
  if (window.scrollY >= 200) {
      scrollUp.classList.add('show-scroll');
  } else {
      scrollUp.classList.remove('show-scroll');
  }
}

// Smooth scroll to top
function scrollToTop(e) {
  e.preventDefault();
  window.scrollTo({
      top: 0,
      behavior: 'smooth'
  });
}

// Add event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  const scrollUpButton = document.getElementById('scroll-up');
  if (scrollUpButton) {
      // Add click event for scroll to top
      scrollUpButton.addEventListener('click', scrollToTop);
      
      // Add scroll event to show/hide button
      window.addEventListener('scroll', toggleScrollButton);
  }

  // =============== COUNTER ANIMATION (Pure Vanilla JS) ===============
  // Smooth counter animation function
  function animateCounter(element, target, duration, isK = false) {
    let start = 0;
    const increment = target / (duration / 16); // 60fps
    const timer = setInterval(() => {
      start += increment;
      if (start >= target) {
        start = target;
        clearInterval(timer);
      }
      
      if (isK) {
        // For thousands, show as K
        const value = Math.floor(start);
        if (value >= 1000) {
          element.textContent = Math.floor(value / 1000) + 'K+';
        } else {
          element.textContent = Math.floor(value) + '+';
        }
      } else {
        element.textContent = Math.floor(start) + '+';
      }
    }, 16);
  }

  // Intersection Observer for counter animation
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
        entry.target.classList.add('counted');
        
        const targetElement = entry.target.querySelector('[data-target]');
        if (targetElement) {
          const targetValue = parseInt(targetElement.getAttribute('data-target'));
          
          // Animate based on target value
          if (targetValue === 26) {
            animateCounter(targetElement, 26, 2000);
          } else if (targetValue === 150) {
            animateCounter(targetElement, 150, 2500);
          } else if (targetValue === 5000) {
            animateCounter(targetElement, 5000, 2500, true);
          }
        }
        
        counterObserver.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.3 // Trigger when 30% of element is visible
  });

  // Observe all stat containers
  document.querySelectorAll('.text-center.transform').forEach(el => {
    counterObserver.observe(el);
  });
});

/*=============== END SCROLL SECTIONS SCRIPT ===============*/