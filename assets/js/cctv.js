// Robust Lenis + GSAP ScrollTrigger setup (copy-paste)
document.addEventListener("DOMContentLoaded", () => {
  // ensure GSAP plugins available
  if (!window.gsap || !window.ScrollTrigger || !window.Lenis) {
    console.error("GSAP / ScrollTrigger / Lenis must be loaded BEFORE this script.");
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  // pick best scroller candidate
  const scrollingElement = document.scrollingElement || document.documentElement || document.body;

  // Initialize Lenis
  let lenis;
  try {
    lenis = new Lenis({
      duration: 1.0,
      easing: t => 1 - Math.pow(1 - t, 3),
      smooth: true,
      smoothTouch: true,
      wheelMultiplier: 1
    });
    window._lenisInstance = lenis;
  } catch (err) {
    console.error("Lenis init failed:", err);
  }

  // Helper: detect transforms on html/body (common Chrome culprit)
  function detectRootTransform() {
    const roots = [document.documentElement, document.body];
    const bad = [];
    roots.forEach(el => {
      const s = window.getComputedStyle(el);
      const t = s.transform || s.webkitTransform;
      if (t && t !== "none") bad.push({ el, transform: t });
    });
    return bad;
  }

  const badTransforms = detectRootTransform();
  if (badTransforms.length) {
    console.warn("Found transforms on root elements — this often breaks fixed positioning/scroll. Check these elements:", badTransforms);
  }

  // If Lenis failed to init, fall back to no-Lenis (regular scroll)
  const useLenis = !!lenis;

  // Configure ScrollTrigger scrollerProxy to speak to Lenis (or fallback)
  if (useLenis) {
    // Prefer document.scrollingElement for cross-browser agreements
    const scroller = scrollingElement;

    ScrollTrigger.scrollerProxy(scroller, {
      scrollTop(value) {
        if (arguments.length) {
          // setter — use immediate true to avoid creating a new Lenis animation
          lenis.scrollTo(value, { immediate: true });
        }
        return lenis.scroll; // getter
      },
      getBoundingClientRect() {
        return { top: 0, left: 0, width: window.innerWidth, height: window.innerHeight };
      },
      // If horizontal scroll needed, implement scrollLeft similarly
    });

    // make ScrollTrigger use that element by default
    ScrollTrigger.defaults({ scroller });
  } else {
    // fallback, ensure ScrollTrigger uses default scroller
    ScrollTrigger.defaults({ scroller: document.body });
  }

  // Setup RAF + sync
  let rafTicking = false;
  function raf(time) {
    if (useLenis) {
      lenis.raf(time);
    }
    // we don't spam update — use lenis.on("scroll") to update below
    rafTicking = false;
    requestAnimationFrame(raf);
  }
  requestAnimationFrame(raf);

  // keep ScrollTrigger updated on Lenis scroll events
  if (useLenis && lenis) {
    lenis.on("scroll", () => {
      ScrollTrigger.update();
    });
  }

  // Debug helper to watch current scroll values (enable if needed)
  function debugScrollProbe(enable = false) {
    if (!enable) return;
    console.info("Debug scroll probe enabled — open console to see values.");
    setInterval(() => {
      const browserScroll = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
      const lenisScroll = useLenis ? (lenis && lenis.scroll ? Math.round(lenis.scroll) : null) : null;
      console.log("browser:", browserScroll, "lenis:", lenisScroll);
    }, 700);
  }
  // debugScrollProbe(true); // uncomment to enable logs

  // Refresh after load + small delay to avoid Chrome race conditions
  function safeRefresh(delay = 120) {
    // call once after a small delay to let Chrome finish paint/layout
    setTimeout(() => {
      try {
        ScrollTrigger.refresh();
      } catch (e) {
        console.warn("ScrollTrigger.refresh() failed:", e);
      }
    }, delay);
  }
  window.addEventListener("load", () => safeRefresh(160));

  // Also refresh after images that might change layout
  const imgs = Array.from(document.images || []);
  if (imgs.length) {
    let loaded = 0;
    imgs.forEach(img => {
      if (img.complete) loaded++;
      else img.addEventListener("load", () => {
        loaded++;
        if (loaded === imgs.length) safeRefresh(80);
      }, { once: true });
      img.addEventListener("error", () => {
        loaded++;
        if (loaded === imgs.length) safeRefresh(80);
      }, { once: true });
    });
    if (loaded === imgs.length) safeRefresh(80);
  }

  // On resize, re-sync and refresh
  let rsTimer;
  window.addEventListener("resize", () => {
    clearTimeout(rsTimer);
    rsTimer = setTimeout(() => {
      if (useLenis && lenis) {
        // small trick: nudge lenis to update internal state
        lenis.raf(performance.now());
      }
      ScrollTrigger.refresh();
    }, 120);
  });

  // Chrome-specific fallback: if after a short time things are inconsistent, auto-disable Lenis
  // (This ensures your site remains usable)
  setTimeout(() => {
    // quick heuristics: if lenis exists but scroll positions disagree greatly, disable Lenis
    if (useLenis && lenis) {
      const native = Math.round(window.pageYOffset || document.documentElement.scrollTop || 0);
      const len = Math.round(lenis.scroll || 0);
      if (Math.abs(native - len) > 200) {
        console.warn("Large mismatch between native and Lenis scroll detected in Chrome. Disabling Lenis as fallback.");
        try {
          lenis.destroy();
        } catch (e) { /* ignore */ }
        ScrollTrigger.scrollerProxy(document.body, {}); // reset proxy
        ScrollTrigger.defaults({ scroller: document.body });
        ScrollTrigger.refresh();
      }
    }
  }, 1200); // give it a second to stabilise

  // If user prefers reduced motion, disable Lenis for accessibility
  if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    if (useLenis && lenis) {
      try { lenis.destroy(); } catch (e) {}
      ScrollTrigger.refresh();
    }
  }

  // Turn on markers during debugging
  // ScrollTrigger.defaults({ markers: true });

  // Expose helpers for debugging in dev console
  window._scrollDebug = {
    useLenis,
    lenis,
    refresh: () => ScrollTrigger.refresh(),
    detectRootTransform
  };
}); // DOMContentLoaded





// Slider
document.addEventListener('DOMContentLoaded', function () {
            var swiper = new Swiper(".mySwiper", {
                // --- Core Settings for Seamless Autoplay ---
                speed: 800,
                loop: true,           
                centeredSlides: true, 

                // 2. Configure Autoplay
                autoplay: {
                    delay: 1000, 
                    disableOnInteraction: false, 
                    pauseOnMouseEnter: true,     
                },

                // --- SLIDES PER VIEW ---
                slidesPerView: 1, 
                spaceBetween: 40, 
                
                // --- Navigation & Pagination (Reference the new control locations) ---
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },

                // --- Responsiveness ---
                breakpoints: {
                    768: {
                        slidesPerView: 1, 
                        centeredSlides: true,
                    },
                    1024: {
                        slidesPerView: 1, 
                        centeredSlides: true,
                    }
                },
            });
        });




// GSAP Animation
gsap.registerPlugin(ScrollTrigger);

// Drop this whole block into your JS (after GSAP & ScrollTrigger are loaded)
document.addEventListener("DOMContentLoaded", () => {
  gsap.registerPlugin(ScrollTrigger);

  // Respect reduced motion users
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    gsap.set([
      ".hero .wrapper .left *",
      ".trusted-partner",
      ".wwd-container *",
      ".features-card",
      ".about-container .about-card",
      ".unique-features-card",
      ".contact-content *",
      ".slider-title",
      ".swiper-slide"
    ], { clearProps: "all" });

    // simple fade-ins for accessibility
    gsap.from(
      ".hero .wrapper .left * , .trusted-partner, .wwd-container *, .features-card, .about-container .about-card, .unique-features-card, .contact-content *, .slider-title, .swiper-slide",
      {
        opacity: 0,
        y: 12,
        duration: 0.5,
        stagger: 0.06,
        ease: "power1.out",
        scrollTrigger: {
          trigger: "body",
          start: "top top"
        }
      }
    );
    return;
  }

  const mm = gsap.matchMedia();

  // Desktop & Tablet (>= 768px)
  mm.add("(min-width: 768px)", () => {

    /* ============================
       HERO: left text + button + partner strip
       ============================ */
    const heroTL = gsap.timeline({
      scrollTrigger: {
        trigger: ".hero",
        start: "top top+=10%", // when hero almost enters
        end: "bottom top",
        toggleActions: "play none none reverse",
        // markers: true
      }
    });

    heroTL.from(".hero .wrapper .left h1", {
      y: 36,
      opacity: 0,
      duration: 0.9,
      ease: "power3.out"
    })
    .from(".hero .wrapper .left p", {
      y: 18,
      opacity: 0,
      duration: 0.7,
      ease: "power2.out"
    }, "-=0.55")
    .from(".hero .wrapper .left .animated-button", {
      scale: 0.92,
      opacity: 0,
      duration: 0.6,
      ease: "back.out(3)"
    }, "-=0.4");

    // trusted partner — slides up and tiny pop; also gently pulse loop while visible
    gsap.from(".trusted-partner", {
      y: 60,
      opacity: 0,
      duration: 0.9,
      ease: "power3.out",
      scrollTrigger: {
        trigger: ".trusted-partner",
        start: "top 85%",
        toggleActions: "play none none reverse"
      }
    });

    /* ============================
       WHAT WE DO: clean reveal
       ============================ */
    gsap.from(".wwd-container .section-title, .wwd-container p", {
      y: 28,
      opacity: 0,
      duration: 0.8,
      stagger: 0.12,
      ease: "power2.out",
      scrollTrigger: {
        trigger: ".wwd-container",
        start: "top 85%",
        toggleActions: "play none none reverse"
      }
    });

    /* ============================
       FEATURES: cards pop with 3D lift + image reveal
       ============================ */
    const featuresTL = gsap.timeline({
      scrollTrigger: {
        trigger: ".features",
        start: "top 80%",
        toggleActions: "play none none reverse",
        // markers: true
      }
    });

    featuresTL.from(".features .section-title", { y: 30, opacity: 0, duration: 0.7, ease: "power3.out" })
      .from(".features-card", {
        y: 60,
        opacity: 0,
        rotate: 2,
        transformOrigin: "50% 50%",
        duration: 0.8,
        ease: "power3.out",
        stagger: { each: 0.14, from: "start" }
      }, "-=0.35")
      .from(".features-card img", {
        scale: 1.12,
        opacity: 0,
        duration: 0.9,
        ease: "power2.out",
        stagger: 0.12
      }, "-=0.6");

    /* ============================
       ABOUT: left card stack + image parallax
       ============================ */
    const aboutTL = gsap.timeline({
      scrollTrigger: {
        trigger: ".about-container",
        start: "top 75%",
        end: "bottom 10%",
        toggleActions: "play none none reverse",
        // markers: true
      }
    });

    aboutTL.from(".about-container .section-title", { y: 36, opacity: 0, duration: 0.8, ease: "power3.out" })
      .from(".about-container > p", { y: 18, opacity: 0, duration: 0.7, ease: "power2.out" }, "-=0.45")
      .from(".about-content .left .about-card", {
        x: -40,
        opacity: 0,
        duration: 0.7,
        ease: "power3.out",
        stagger: { each: 0.12, from: "start" },
        rotateX: 1.5,
      }, "-=0.2")
      .from(".about-content .left .animated-button", { scale: 0.94, opacity: 0, duration: 0.5, ease: "back.out(4)" }, "-=0.25");

    // Parallax image scrub for a nice depth effect
    gsap.fromTo(".about-img img", { yPercent: 10, scale: 1.06, opacity: 0.95 }, {
      yPercent: 0, scale: 1, opacity: 1,
      ease: "none",
      scrollTrigger: {
        trigger: ".about-container",
        start: "top 90%",
        end: "bottom 10%",
        scrub: 0.6
      }
    });

    /* ============================
       SLIDER: title + slides batch reveal
       ============================ */
    gsap.from(".slider-container .section-title", {
      y: 28, opacity: 0, duration: 0.7, ease: "power2.out",
      scrollTrigger: { trigger: ".slider-container", start: "top 85%", toggleActions: "play none none reverse" }
    });

    // Use ScrollTrigger.batch to animate slides that enter viewport (works well with Swiper)
    ScrollTrigger.batch(".swiper-slide", {
      interval: 0.1,
      batchMax: 4,
      onEnter: batch => gsap.fromTo(batch, {
        y: 40, opacity: 0, scale: 0.98
      }, {
        y: 0, opacity: 1, scale: 1, duration: 0.8, ease: "power3.out", stagger: 0.08
      }),
      start: "top 85%"
    });

    /* ============================
       UNIQUE FEATURES: stagger cards
       ============================ */
    gsap.from(".unique-features-card", {
      y: 30,
      opacity: 0,
      duration: 0.8,
      ease: "power3.out",
      stagger: { each: 0.12, from: "start" },
      scrollTrigger: { trigger: ".unique-features", start: "top 85%", toggleActions: "play none none reverse" }
    });

    /* ============================
       CONTACT: form & image reveal
       ============================ */
    const contactTL = gsap.timeline({
      scrollTrigger: {
        trigger: ".contact-section",
        start: "top 85%",
        toggleActions: "play none none reverse"
      }
    });

    contactTL.from(".contact-section .contact-section-title", { y: 28, opacity: 0, duration: 0.7, ease: "power2.out" })
      .from(".contact-section .contact-subtext", { y: 14, opacity: 0, duration: 0.6, ease: "power2.out" }, "-=0.35")
      .from(".contact-form-panel .contact-form input, .contact-form-panel .contact-form textarea, .contact-form-panel .contact-submit-btn", {
        y: 20, opacity: 0, duration: 0.6, stagger: 0.08, ease: "power2.out"
      }, "-=0.25")
      .from(".contact-image-panel img", { x: 24, opacity: 0, duration: 0.8, ease: "power3.out" }, "-=0.6");

  }); // end desktop matchMedia


  // Mobile (< 768px): gentler, faster animations and vertical stacking
  mm.add("(max-width: 767px)", () => {
    gsap.from(".hero .wrapper .left h1", { y: 24, opacity: 0, duration: 0.7, ease: "power2.out", scrollTrigger: { trigger: ".hero", start: "top 90%" } });
    gsap.from(".hero .wrapper .left p", { y: 12, opacity: 0, duration: 0.6, stagger: 0.06, ease: "power2.out", scrollTrigger: { trigger: ".hero", start: "top 90%" } });
    gsap.from(".hero .wrapper .left .animated-button", { scale: 0.95, opacity: 0, duration: 0.45, ease: "back.out(3)", scrollTrigger: { trigger: ".hero", start: "top 90%" } });

    gsap.from(".trusted-partner", { y: 40, opacity: 0, duration: 0.8, ease: "power2.out", scrollTrigger: { trigger: ".trusted-partner", start: "top 95%" } });

    gsap.from(".wwd-container .section-title, .wwd-container p", { y: 18, opacity: 0, duration: 0.6, stagger: 0.08, ease: "power2.out", scrollTrigger: { trigger: ".wwd-container", start: "top 95%" } });

    gsap.from(".features .section-title", { y: 20, opacity: 0, duration: 0.6, ease: "power2.out", scrollTrigger: { trigger: ".features", start: "top 95%" } });
    gsap.from(".features-card", { y: 26, opacity: 0, duration: 0.6, stagger: 0.12, ease: "power2.out", scrollTrigger: { trigger: ".features", start: "top 95%" } });

    gsap.from(".about-container .section-title, .about-container > p", { y: 18, opacity: 0, duration: 0.6, stagger: 0.06, ease: "power2.out", scrollTrigger: { trigger: ".about-container", start: "top 95%" } });
    gsap.from(".about-content .about-card", { y: 20, opacity: 0, duration: 0.6, stagger: 0.12, ease: "power2.out", scrollTrigger: { trigger: ".about-container", start: "top 95%" } });
    gsap.from(".about-img img", { y: 14, scale: 1.02, opacity: 0.95, duration: 0.8, ease: "power2.out", scrollTrigger: { trigger: ".about-container", start: "top 95%" } });

    gsap.from(".unique-features-card", { y: 18, opacity: 0, duration: 0.7, stagger: 0.08, ease: "power2.out", scrollTrigger: { trigger: ".unique-features", start: "top 95%" } });

    gsap.from(".contact-section .contact-section-title, .contact-section .contact-subtext", { y: 12, opacity: 0, duration: 0.6, stagger: 0.06, ease: "power2.out", scrollTrigger: { trigger: ".contact-section", start: "top 95%" } });
    gsap.from(".contact-form input, .contact-form textarea, .contact-submit-btn, .contact-image-panel img", { y: 14, opacity: 0, duration: 0.6, stagger: 0.06, ease: "power2.out", scrollTrigger: { trigger: ".contact-section", start: "top 95%" } });

    // slider title and slides
    gsap.from(".slider-container .section-title", { y: 18, opacity: 0, duration: 0.6, ease: "power2.out", scrollTrigger: { trigger: ".slider-container", start: "top 95%" } });
    ScrollTrigger.batch(".swiper-slide", {
      onEnter: batch => gsap.fromTo(batch, { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, stagger: 0.06, ease: "power2.out" }),
      start: "top 95%"
    });
  });

  // Ensure ScrollTrigger calculates positions correctly after everything
  ScrollTrigger.refresh();
});







