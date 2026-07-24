// Nav Link Highlight Add

// Select all sections you want to track
const sections = document.querySelectorAll(".sections");

// Select all desktop nav links + Contact button
const navLinks = document.querySelectorAll(".nav-desktop a, .hbtn[href='#contact']");

// Helper: update which link is active
function setActive(id) {
  navLinks.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href").substring(1) === id) {
      link.classList.add("active");
    }
  });
}

// IntersectionObserver to watch sections
const observerNav = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      setActive(entry.target.id);
    }
  });
}, { 
  root: null,
  rootMargin: "0px 0px -35% 0px", // ensures last section still triggers
  threshold: [0.25, 0.5, 0.75] 
});

// Start observing each section
sections.forEach(section => observerNav.observe(section));

// Fallback: when reaching page bottom, always highlight the last link
window.addEventListener("scroll", () => {
  const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 2;
  if (nearBottom && sections.length) {
    setActive(sections[sections.length - 1].id);
  }
});


// End Nav Highlight




//  // Cursor Effect
(() => {
  if (!window.gsap) return;

  const wrap = document.querySelector(".gx-cursor");
  const tip = document.querySelector(".gx-tip");
  const halo = document.querySelector(".gx-halo");

  // Make sure nothing centers the tip accidentally
  gsap.set(tip, { x: 0, y: 0, xPercent: 0, yPercent: 0, force3D: true });
  gsap.set(halo, { x: 0, y: 0, xPercent: -50, yPercent: -50, force3D: true });

  // Quick setters (but we also add a fallback set below)
  const tipX = gsap.quickTo(tip, "x", { duration: 0, ease: "none" });
  const tipY = gsap.quickTo(tip, "y", { duration: 0, ease: "none" });
  const haloX = gsap.quickTo(halo, "x", { duration: 0.18, ease: "power3.out" });
  const haloY = gsap.quickTo(halo, "y", { duration: 0.18, ease: "power3.out" });

  // If your site has transforms that interfere, force-transform on each move:
  let fallbackTick = 0;

  window.addEventListener("pointermove", (e) => {
    const x = e.clientX,
      y = e.clientY;

    if (wrap.style.opacity !== "1") wrap.style.opacity = "1";

    // Move dot exactly to the pointer tip
    tipX(x);
    tipY(y);

    // Fallback every ~10 frames in case something overwrote transforms
    if (fallbackTick++ % 10 === 0) {
      gsap.set(tip, { x: x, y: y });
    }

    // Move halo centered on pointer
    haloX(x);
    haloY(y);
  });

  window.addEventListener("pointerleave", () => (wrap.style.opacity = "0"));
  window.addEventListener("pointerenter", () => (wrap.style.opacity = "1"));
  document.addEventListener("mouseleave", () => (wrap.style.opacity = "0"));
  window.addEventListener("blur", () => (wrap.style.opacity = "0"));
})();

// Cursor Effect End


// animate counter
function animateCounter(counter) {
  const target = +counter.getAttribute("data-target");
  const speed = 200; // lower = faster
  let count = 0;

  const updateCount = () => {
    const increment = Math.ceil(target / speed);
    if (count < target) {
      count += increment;
      counter.textContent = count;
      requestAnimationFrame(updateCount);
    } else {
      counter.textContent = target; // ensure exact
    }
  };

  updateCount();
}

//   // Run animation when counters are visible
const counters = document.querySelectorAll(".counter");
const options = { threshold: 0.6 };
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      animateCounter(entry.target);
      observer.unobserve(entry.target); // run only once
    }
  });
}, options);

counters.forEach((counter) => {
  observer.observe(counter);
});
// End Counter



//   // About Video Player

const player = new Plyr("#plyrVideo", {
  controls: [
    "play",
    "progress",
    "current-time",
    "mute",
    "volume",
    "fullscreen",
  ],
});

const videoEl = document.querySelector("#plyrVideo");

// Auto-play when 50% visible; pause when out of view
const io = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        player.play().catch(() => {});
      } else {
        player.pause();
        // player.currentTime = 0; // uncomment to reset on exit
      }
    });
  },
  { threshold: 0.5 }
);

io.observe(videoEl);


// // Trusted Slider
document.addEventListener("DOMContentLoaded", () => {
  const track = document.getElementById("track");
  const cards = [...track.children];

  // Clone cards once → two sets back-to-back
  track.append(...cards.map(card => card.cloneNode(true)));

  let pos = 0;
  const speed = 1; // pixels per frame (adjust for faster/slower scroll)
  const resetPoint = track.scrollWidth / 2; // width of the first set

  function animate() {
    pos -= speed;
    if (Math.abs(pos) >= resetPoint) {
      // reset instantly to start
      pos = 0;
    }
    track.style.transform = `translateX(${pos}px)`;
    requestAnimationFrame(animate);
  }

  animate();
});
// // End


// FAQ
const faqs = document.querySelectorAll(".faq");

faqs.forEach((faq) => {
  faq.addEventListener("click", () => {
    faqs.forEach((item) => {
      if (item !== faq) {
        item.classList.remove("active");
      }
    });
    faq.classList.toggle("active");
  });
});

// END FAQ




// GSAP Animation

// Home Section Animation
 gsap.registerPlugin(ScrollTrigger);

  // Animate hero text
 gsap.registerPlugin(ScrollTrigger);

  // Hero heading
  gsap.from(".hero-text h1", {
    y: 50,
    opacity: 0,
    duration: 1,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".hero-text h1",
      start: "top 90%",
      toggleActions: "play reverse play reverse" // animate every time
    }
  });

  // Hero paragraph
  gsap.from(".hero-text p", {
    y: 30,
    opacity: 0,
    duration: 1,
    delay: 0.4,
    ease: "power3.out",
    scrollTrigger: {
      trigger: ".hero-text p",
      start: "top 90%",
      toggleActions: "play reverse play reverse"
    }
  });

  // Cards stagger one by one
  gsap.from(".card", {
    scrollTrigger: {
      trigger: ".grid",
      start: "top 80%",
      toggleActions: "play reverse play reverse" // replay when scrolling in/out
    },
    y: 0,             // start below
    opacity: 0,
    duration: 1,
    stagger: 0.3,
    ease: "power2.out"
  });
//END



// About Section
gsap.from(".about-left", {
    scrollTrigger: {
      trigger: ".about-left",
      start: "top 80%",
      toggleActions: "play reverse play reverse" // replay when scrolling in/out
    },
    x: -50,
    opacity: 0,
    duration: 1,
    stagger: 0.3,
    ease: "power2.out"
  });

  gsap.from(".about-right", {
    scrollTrigger: {
      trigger: ".about-right",
      start: "top 80%",
      toggleActions: "play reverse play reverse" // replay when scrolling in/out
    },
    x: 50,
    opacity: 0,
    duration: 1,
    stagger: 0.3,
    ease: "power2.out"
  });


  // Form Notification

  function showFlashMessage(type, text) {
  const msgBox = document.getElementById('formMessage');
  msgBox.className = type; // 'success' or 'error'
  msgBox.textContent = text;
  msgBox.classList.remove('hidden');

  // Auto-fade after 5 seconds
  setTimeout(() => {
    msgBox.style.opacity = '0';
    setTimeout(() => {
      msgBox.classList.add('hidden');
      msgBox.style.opacity = '1'; // reset for next time
    }, 600);
  }, 5000);
}

