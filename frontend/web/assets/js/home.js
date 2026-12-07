(function(){var root=document.documentElement,loader=document.getElementById('qis-preloader');if(!loader)return;var done=false;function finish(){if(done)return;done=true;loader.classList.add('is-leaving');root.classList.remove('qis-loading');setTimeout(function(){loader.remove();},350);}var hero=document.querySelector('#main .hero__media img');setTimeout(finish,3000);if(!hero||hero.complete)finish();else{hero.addEventListener('load',finish,{once:true});hero.addEventListener('error',finish,{once:true});}window.addEventListener('pageshow',function(e){if(e.persisted)finish();});})();
/* QIS Academy — Home interactions (vanilla JS, no dependencies) */
(function () {
  'use strict';
  if (!document.getElementById('main') || !document.documentElement.classList.contains('qis-home-page')) return;
  document.documentElement.classList.add('js');

  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  // Autoplay runs only in view, never while the tab is hidden or hovered.
  function visibleAutoplay(element, callback, delay, enabled) {
    var timer = null, visible = !('IntersectionObserver' in window), hovered = false, touching = false;
    var reduced = matchMedia('(prefers-reduced-motion: reduce)');
    function stop() { clearTimeout(timer); timer = null; }
    function start() {
      stop();
      if (!visible || hovered || touching || document.hidden || reduced.matches || (enabled && !enabled())) return;
      timer = setTimeout(function () { timer = null; callback(); start(); }, delay);
    }
    if ('IntersectionObserver' in window) new IntersectionObserver(function (entries) {
      visible = entries[0].isIntersecting; start();
    }, {threshold: 0.15}).observe(element);
    element.addEventListener('mouseenter', function () { if (matchMedia('(hover: hover)').matches) { hovered = true; stop(); } });
    element.addEventListener('mouseleave', function () { hovered = false; start(); });
    element.addEventListener('touchstart', function () { touching = true; stop(); }, {passive:true});
    ['touchend','touchcancel'].forEach(function (event) { element.addEventListener(event, function () { touching = false; start(); }, {passive:true}); });
    document.addEventListener('visibilitychange', start);
    if (reduced.addEventListener) reduced.addEventListener('change', start);
    return {start:start, stop:stop};
  }
  // Suspend decorative loops outside their viewport.
  if ('IntersectionObserver' in window) {
    var motionObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { entry.target.classList.toggle('motion-visible', entry.isIntersecting); });
    });
    $$('.hero, .marquee__track, .tools__panel').forEach(function (el) { el.classList.add('motion-managed'); motionObserver.observe(el); });
  }

  /* ---------- Reveal on scroll ---------- */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px 100px 0px', threshold: 0.01 });
    $$('.reveal').forEach(function (el, i) {
      el.style.transitionDelay = (i % 3) * 35 + 'ms';
      io.observe(el);
    });
  } else {
    $$('.reveal').forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---------- Generic tabs ---------- */
  function tabs(buttons, onSelect) {
    buttons.forEach(function (btn, i) {
      btn.addEventListener('click', function () {
        buttons.forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', String(on));
          var panel = document.getElementById(b.getAttribute('aria-controls'));
          if (panel) { panel.hidden = !on; panel.classList.toggle('is-active', on); }
        });
        if (onSelect) onSelect(i, btn);
      });
    });
  }
  tabs($$('#toolsTraining .qis-tab'));
  tabs($$('#testimonial .segmented__btn'), function (i) {
    if (i === 1) {
      $$('#tsReels iframe[data-src]').forEach(function (f) { f.src = f.dataset.src; f.removeAttribute('data-src'); });
    }
  });

  /* ---------- Horizontal scrollers ---------- */
  $$('.scroller').forEach(function (s) {
    var track = $('.scroller__track', s);
    var step = function () { return track.clientWidth * 0.8; };
    var prev = $('.scroller__btn--prev', s);
    var next = $('.scroller__btn--next', s);
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
  });

  /* ---------- Course filter ---------- */
  var filterBtns = $$('#courses .filter');
  var cards = $$('#courses .course');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = btn.dataset.filter;
      filterBtns.forEach(function (b) {
        var on = b === btn;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-pressed', String(on));
      });
      cards.forEach(function (c) {
        var show = f === 'all' || c.dataset.cat.split(' ').indexOf(f) > -1;
        c.classList.toggle('is-hidden', !show);
        if (show) c.classList.add('is-in');
      });
    });
  });

  /* ---------- Read more ---------- */
  /* ---------- Course card curriculum overlay ---------- */

(function initCourseOverlays() {

    var courseCards = $$('#courses .course');

    var touchQuery = window.matchMedia(
        '(hover: none), (pointer: coarse)'
    );

    function isTouchDevice() {
        return touchQuery.matches;
    }

    function setOverlay(card, open) {
        var overlay = card.querySelector('.course__overlay');

        if (!overlay) return;

        card.classList.toggle('is-course-open', open);

        card.setAttribute('aria-expanded', String(open));

        overlay.setAttribute('aria-hidden', String(!open));
    }

    courseCards.forEach(function (card) {

        var overlay = card.querySelector('.course__overlay');

        var closeBtn = card.querySelector(
            '.course__overlay-close'
        );

        if (!overlay) return;

        // Open curriculum when tapping the card on mobile
        card.addEventListener('click', function (event) {

            if (!isTouchDevice()) return;

            // Ignore buttons and links
            if (event.target.closest('button, a')) return;

            var isOpen = card.classList.contains(
                'is-course-open'
            );

            // Close other open cards
            courseCards.forEach(function (otherCard) {
                if (otherCard !== card) {
                    setOverlay(otherCard, false);
                }
            });

            setOverlay(card, !isOpen);
        });

        // Close button functionality
        if (closeBtn) {

            closeBtn.addEventListener('click', function (event) {

                event.preventDefault();
                event.stopPropagation();

                setOverlay(card, false);

                closeBtn.blur();
            });
        }

        // Escape key closes the overlay
        card.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {

                setOverlay(card, false);

                if (document.activeElement &&
                    document.activeElement.blur) {
                    document.activeElement.blur();
                }
            }

            if (
                event.target === card &&
                (event.key === 'Enter' || event.key === ' ')
            ) {
                event.preventDefault();

                setOverlay(
                    card,
                    !card.classList.contains('is-course-open')
                );
            }
        });

    });

    // Close overlays when clicking outside the course cards
    document.addEventListener('click', function (event) {

        if (event.target.closest('#courses .course')) {
            return;
        }

        courseCards.forEach(function (card) {
            setOverlay(card, false);
        });

    });

})();
  $$('[data-readmore]').forEach(function (btn) {
    var box = document.getElementById(btn.dataset.readmore);
    btn.addEventListener('click', function () {
      var open = box.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(open));
      btn.textContent = open ? 'Read less' : 'Read more';
    });
  });

  /* ---------- Lightbox ---------- */
  var lb = $('#lightbox');
  var lbImg = $('#lightboxImg');
  function openLightbox(src, alt) {
    lbImg.src = src; lbImg.alt = alt || '';
    if (lb.showModal) lb.showModal(); else lb.setAttribute('open', '');
  }
  $('.lightbox__close').addEventListener('click', function () { lb.close(); });
  lb.addEventListener('click', function (e) { if (e.target === lb) lb.close(); });
  $$('.cert').forEach(function (c) {
    c.addEventListener('click', function () { openLightbox(c.dataset.full, $('img', c).alt); });
  });

  /* ---------- Training centres with Kerala Map ---------- */
  var HOURS = { Monday: '9 am–6 pm', Tuesday: '9 am–6 pm', Wednesday: '9 am–6 pm', Thursday: '9 am–6 pm', Friday: '9 am–6 pm', Saturday: '9 am–4 pm', Sunday: 'Closed' };
  var PHONE = '095677 63448', PHONE_HREF = 'tel:+919567763448';
  // Centres come from the admin panel (Home Management > Training Centres), printed by index.php as window.QIS_CENTRES.
  var CENTRES = window.QIS_CENTRES || {};
  var map = $('#centreMap');
  var today = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][new Date().getDay()];

  function renderCentre(key) {
    var c = CENTRES[key];
    if (!c) return;
    
    // Hide the prompt message
    var prompt = $('.centre-card__prompt');
    if (prompt) prompt.style.display = 'none';
    
    $('#tcName').textContent = c.name;
    var info = $('.centre-card__info'); if (info) info.hidden = false;
    map.dataset.pendingSrc = 'https://maps.google.com/maps?q=' + encodeURIComponent(c.coords) + '&z=' + c.zoom + '&output=embed';

    var photos = $('#tcPhotos');
    photos.innerHTML = '';
    c.photos.forEach(function (src) {
      var b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', 'View ' + c.name + ' centre photo');
      var img = document.createElement('img');
      img.src = src; img.alt = c.name + ' centre'; img.loading = 'lazy';
      b.appendChild(img);
      b.addEventListener('click', function () { openLightbox(src, img.alt); });
      photos.appendChild(b);
    });

    $('#tcRating').hidden = !c.rating;
    $('#tcRatingNum').textContent = c.rating ? c.rating.toFixed(1) : '';
    $('#tcStars').style.width = (c.rating / 5 * 100) + '%';

    $('#tcAddrText').textContent = c.address;
    $('#tcAddrLink').href = c.addressLink;
    $('#tcPhoneRow').hidden = !!c.online;
    $('#tcHoursRow').hidden = !!c.online;
    $('#tcPhoneText').textContent = c.phone || PHONE;
    $('#tcPhoneLink').href = c.phone ? 'tel:' + c.phone.replace(/[^+\d]/g, '') : PHONE_HREF;
    $('#tcHours').innerHTML = Object.keys(HOURS).map(function (d) {
      return '<li' + (d === today ? ' class="is-today"' : '') + '><span>' + d + '</span><span>' + HOURS[d] + '</span></li>';
    }).join('');

    var cta = $('#tcAddrCta');
    cta.hidden = !!c.online;
    cta.href = 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(c.coords);
  }

  // Setup Kerala map interaction (SVG is already embedded in HTML)
  function setupMapInteraction() {
    var keralaMap = $('#keralaMap');
    if (!keralaMap) return;

    // Only districts with a training centre are interactive
    var districts = $$('.district.has-centre', keralaMap);
    var pins = $$('.pin', keralaMap);

    // Respect reduced-motion: stop the pulsing pin animation
    if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) {
      $$('animate', keralaMap).forEach(function (a) { a.parentNode.removeChild(a); });
    }

    // Keep district + pin hover/focus in sync (district <-> pin share the same centre key)
    function link(el, key, on) {
      districts.concat(pins).forEach(function (n) {
        var k = n.dataset.district || n.dataset.centre;
        if (k === key && n !== el) n.classList.toggle('is-hover', on);
      });
    }

    districts.forEach(function (district) {
      var key = district.dataset.district;
      var label = (CENTRES[key] && CENTRES[key].name) || key;

      district.setAttribute('tabindex', '0');
      district.setAttribute('role', 'button');
      district.setAttribute('aria-label', label + ' training centre');

      district.addEventListener('click', function () {
        if (CENTRES[key]) expandToGoogleMaps(key);
      });
      district.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (CENTRES[key]) expandToGoogleMaps(key); }
      });
      district.addEventListener('mouseenter', function () { link(district, key, true); });
      district.addEventListener('mouseleave', function () { link(district, key, false); });
      district.addEventListener('focus', function () { link(district, key, true); });
      district.addEventListener('blur', function () { link(district, key, false); });
    });

    pins.forEach(function (pin) {
      var key = pin.dataset.centre;

      pin.addEventListener('click', function (e) {
        e.stopPropagation();
        if (CENTRES[key]) expandToGoogleMaps(key);
      });
      pin.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (CENTRES[key]) expandToGoogleMaps(key); }
      });
      pin.addEventListener('mouseenter', function () { link(pin, key, true); });
      pin.addEventListener('mouseleave', function () { link(pin, key, false); });
      pin.addEventListener('focus', function () { link(pin, key, true); });
      pin.addEventListener('blur', function () { link(pin, key, false); });
    });
  }

  // Expand to Google Maps
  function expandToGoogleMaps(centreKey) {
    var mapWrapper = $('#keralaMapContainer');
    var iframe = $('#centreMap');
    
    if (!mapWrapper || !iframe) return;

    // Collapse Kerala map with animation
    mapWrapper.classList.add('is-collapsed');
    
    // Update centre card info
    renderCentre(centreKey);
    iframe.src = iframe.dataset.pendingSrc;
    
    // Show iframe after collapse animation
    setTimeout(function() {
      iframe.classList.add('is-visible');
      showBackButton();
    }, 600);
  }

  // Show back button
  function showBackButton() {
    if ($('#mapBackBtn')) return; // Already exists
    
    var btn = document.createElement('button');
    btn.id = 'mapBackBtn';
    btn.className = 'qis-btn btn--outline btn--sm map-back-btn';
    btn.innerHTML = '← Back to Kerala Map';
    btn.type = 'button';
    btn.setAttribute('aria-label', 'Return to Kerala map view');
    
    btn.addEventListener('click', collapseToKeralaMap);
    
    var centresMap = $('.centres__map');
    if (centresMap && centresMap.firstChild) {
      centresMap.insertBefore(btn, centresMap.firstChild);
    }
  }

  // Collapse back to Kerala map
  function collapseToKeralaMap() {
    var mapWrapper = $('#keralaMapContainer');
    var iframe = $('#centreMap');
    var backBtn = $('#mapBackBtn');
    
    // Hide iframe
    if (iframe) iframe.classList.remove('is-visible');
    
    // Show Kerala map after iframe collapse (keep centre card data as is)
    setTimeout(function() {
      if (mapWrapper) mapWrapper.classList.remove('is-collapsed');
      if (backBtn) backBtn.remove();
      
      // Keep the previously displayed centre data - no reset needed
    }, 500);
  }

  // Initialize Kerala map interaction when section is visible
  var centresSection = $('#trainingCentres');
  if (centresSection) {
    if ('IntersectionObserver' in window) {
      var mio = new IntersectionObserver(function (en) {
        if (en[0].isIntersecting) { 
          // SVG is already in DOM, just setup interaction
          setupMapInteraction();
          // Display Kochi as default
          renderCentre(CENTRES.kochi ? 'kochi' : Object.keys(CENTRES)[0]);
          mio.disconnect(); 
        }
      }, { rootMargin: '200px' });
      mio.observe(centresSection);
    } else {
      // Fallback for older browsers
      setupMapInteraction();
      // Display Kochi as default
      renderCentre(CENTRES.kochi ? 'kochi' : Object.keys(CENTRES)[0]);
    }
  }

  /* Shared, responsive looping carousel. Measure only on resize. */
  function carousel(wrapper, track, selector, dotsBox, prev, next, mobileOnly, delay) {
    if (!wrapper || !track) return;
    var originals = $$(selector, track), n = originals.length;
    if (n < 2) return;
    var items = [], clones = [], dots = [], index = 1, width = 0, gap = 0, viewport = 0, enabled = false, busy = false, settleTimer, resizeFrame;
    var media = matchMedia('(max-width: 600px)');
    var reduced = matchMedia('(prefers-reduced-motion: reduce)');
    function clone(card) {
      var node = (card.parentElement.tagName === 'LI' ? card.parentElement : card).cloneNode(true);
      node.classList.add('carousel-clone'); node.setAttribute('aria-hidden','true');
      $$(selector, node).concat(node.matches(selector) ? [node] : []).forEach(function (el) { el.classList.add('is-clone'); });
      $$('button,a,[tabindex]',node).concat(node.matches('button,a,[tabindex]') ? [node] : []).forEach(function(el){el.tabIndex=-1;});
      clones.push(node); return node;
    }
    function measure() {
      var item = originals[0].parentElement.tagName === 'LI' ? originals[0].parentElement : originals[0];
      width = item.offsetWidth; gap = parseFloat(getComputedStyle(track).columnGap) || 0; viewport = track.clientWidth;
    }
    function paint(animate) {
      if (!enabled) return;
      track.style.transition = animate && !reduced.matches ? 'transform .45s cubic-bezier(.22,.61,.36,1)' : 'none';
      track.style.transform = 'translate3d(' + ((viewport-width)/2-index*(width+gap)) + 'px,0,0)';
      items.forEach(function(card,i){card.classList.toggle('is-center',i===index);card.classList.toggle('is-prev',i===index-1);card.classList.toggle('is-next',i===index+1);});
      dots.forEach(function(dot,i){var on=i===(index-1+n)%n;dot.classList.toggle('is-active',on);dot.setAttribute('aria-pressed',String(on));});
    }
    function finish() { clearTimeout(settleTimer); if (!busy) return; busy=false; if(index===0 || index===n+1){index=index===0?n:1;paint(false);} }
    function go(i) { if(!enabled || busy) return; index=i;busy=true;paint(true);settleTimer=setTimeout(finish,reduced.matches?0:480); }
    var autoplay=visibleAutoplay(wrapper,function(){go(index+1);},delay,function(){return enabled;});
    function configure() {
      var wanted=!mobileOnly || media.matches;
      if(wanted!==enabled){
        enabled=wanted; clearTimeout(settleTimer);busy=false;
        if(enabled){track.insertBefore(clone(originals[n-1]),track.firstChild);track.appendChild(clone(originals[0]));track.appendChild(clone(originals[1]));items=$$(selector,track);index=1;}
        else {clones.forEach(function(node){node.remove();});clones=[];originals.forEach(function(card){card.classList.remove('is-center','is-prev','is-next');});track.style.transform='';track.style.transition='';}
      }
      if(enabled){measure();paint(false);} autoplay.start();
    }
    if(dotsBox) originals.forEach(function(_,i){var dot=document.createElement('button');dot.type='button';dot.className=mobileOnly?'placed-dot':'cert-dot';dot.setAttribute('aria-label','Go to slide '+(i+1));dot.addEventListener('click',function(){go(i+1);autoplay.start();});dotsBox.appendChild(dot);dots.push(dot);});
    if(prev) prev.addEventListener('click',function(){go(index-1);autoplay.start();});
    if(next) next.addEventListener('click',function(){go(index+1);autoplay.start();});
    var x,y;
    track.addEventListener('touchstart',function(e){x=e.changedTouches[0].clientX;y=e.changedTouches[0].clientY;},{passive:true});
    track.addEventListener('touchend',function(e){var dx=x-e.changedTouches[0].clientX,dy=y-e.changedTouches[0].clientY;if(Math.abs(dx)>50 && Math.abs(dx)>Math.abs(dy))go(index+(dx>0?1:-1));},{passive:true});
    track.addEventListener('transitionend',function(e){if(e.target===track && e.propertyName==='transform')finish();});
    if(!mobileOnly) track.addEventListener('click',function(e){var card=e.target.closest('.cert.is-clone');if(card)openLightbox(card.dataset.full,$('img',card).alt);});
    window.addEventListener('resize',function(){cancelAnimationFrame(resizeFrame);resizeFrame=requestAnimationFrame(configure);},{passive:true});
    configure();
  }
  carousel($('.placed-wrapper'),$('.placed-grid'),'.placed',$('#placedDots'),null,null,true,3500);
  carousel($('.certs-wrapper'),$('.certs-track'),'.cert',$('#certDots'),$('#certPrevBtn'),$('#certNextBtn'),false,4000);

  /* ---------- Footer year ---------- */


  /* Career journey — independent, sequential autoplay. */
  (function () {
    var section = $('#careerPaths');
    if (!section) return;
    var slides = $$('.journey__slide', section), dots = $$('.journey__dot', section);
    if (slides.length < 2) return;
    var stage = $('.journey__stage', section), progress = $('#journeyProgress'), current = $('#journeyCurrent');
    var prev = $('#journeyPrev'), next = $('#journeyNext'), pause = $('#journeyPause');
    var reduced = matchMedia('(prefers-reduced-motion: reduce)');
    var active = 0, timer = null, visible = !('IntersectionObserver' in window), paused = reduced.matches;
    var interval = 4000, prepared = false;
    function prepare() {
      if (prepared) return;
      prepared = true;
      slides.forEach(function (slide) {
        var img = $('img', slide);
        if (img) { img.loading = 'eager'; img.decoding = 'async'; }
      });
    }
    function stop() { clearTimeout(timer); timer = null; }
    function schedule() {
      stop();
      if (!visible || document.hidden || paused) return;
      timer = setTimeout(function () { timer = null; show(active + 1); }, interval);
    }
    function show(index) {
      active = (index % slides.length + slides.length) % slides.length;
      slides.forEach(function (slide, i) {
        var on = i === active;
        slide.classList.toggle('is-active', on);
        slide.setAttribute('aria-hidden', String(!on));
        if ('inert' in slide) slide.inert = !on;
      });
      dots.forEach(function (dot, i) {
        dot.classList.toggle('is-active', i === active);
        dot.setAttribute('aria-pressed', String(i === active));
      });
      if (current) current.textContent = String(active + 1).padStart(2, '0');
      if (progress) progress.style.transform = 'scaleX(' + ((active + 1) / slides.length) + ')';
      schedule();
    }
    function updatePause() {
      if (pause) { pause.textContent = paused ? '▶' : 'Ⅱ'; pause.setAttribute('aria-label', paused ? 'Play automatic chapters' : 'Pause automatic chapters'); }
      if (stage) stage.setAttribute('aria-live', paused ? 'polite' : 'off');
      schedule();
    }
    dots.forEach(function (dot, i) { dot.addEventListener('click', function () { prepare(); show(i); }); });
    if (prev) { prev.disabled = false; prev.addEventListener('click', function () { prepare(); show(active - 1); }); }
    if (next) next.addEventListener('click', function () { prepare(); show(active + 1); });
    if (pause) pause.addEventListener('click', function () { paused = !paused; updatePause(); });
    if ('IntersectionObserver' in window) {
      var warm = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) { prepare(); warm.disconnect(); }
      }, {rootMargin: '600px 0px'});
      warm.observe(section);
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) prepare();
        schedule();
      }, {threshold: 0}).observe(stage || section);
    } else { prepare(); }
    document.addEventListener('visibilitychange', schedule);
    window.addEventListener('pagehide', stop);
    window.addEventListener('pageshow', schedule);
    function motionChanged(e) { paused = e.matches; updatePause(); }
    if (reduced.addEventListener) reduced.addEventListener('change', motionChanged);
    else if (reduced.addListener) reduced.addListener(motionChanged);
    show(0); updatePause();
  })();
})();

/* Home page FAQ question form: validates, posts to site/faq-enquiry and shows the answer. */
(function () {
  'use strict';
  var form = document.getElementById('faqForm');
  if (!form) return;
  var statusEl = document.getElementById('faqFormStatus');
  var btn = document.getElementById('faqSubmit');
  var label = btn.textContent;
  var siteKey = form.getAttribute('data-recaptcha-key') || '';

  // reCAPTCHA v3 is invisible: ask Google for a token when the form is sent.
  function getToken() {
    return new Promise(function (resolve, reject) {
      if (!siteKey) { resolve(''); return; }
      if (!window.grecaptcha || !window.grecaptcha.ready) { reject(new Error('reCAPTCHA not loaded')); return; }
      window.grecaptcha.ready(function () {
        window.grecaptcha.execute(siteKey, { action: 'faq_enquiry' }).then(resolve, reject);
      });
    });
  }

  function setStatus(msg, ok) {
    statusEl.textContent = msg || '';
    statusEl.className = 'faq-form__status' + (msg ? (ok ? ' is-ok' : ' is-error') : '');
  }
  function setError(name, msg) {
    var el = form.querySelector('.faq-form__err[data-for="' + name + '"]');
    if (el) el.textContent = msg || '';
    var input = form.elements[name];
    if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
  }
  function clearErrors() {
    ['name', 'email', 'phone', 'question'].forEach(function (n) { setError(n, ''); });
    setStatus('');
  }

  function validate() {
    var ok = true, v = function (n) { return (form.elements[n].value || '').trim(); };
    if (v('name').length < 2) { setError('name', 'Please enter your name.'); ok = false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v('email'))) { setError('email', 'Please enter a valid email address.'); ok = false; }
    if (!/^[0-9+\-\s()]{7,20}$/.test(v('phone'))) { setError('phone', 'Please enter a valid phone number.'); ok = false; }
    if (v('question').length < 5) { setError('question', 'Please type your question.'); ok = false; }
    return ok;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearErrors();
    if (!validate()) { setStatus('Please correct the highlighted fields.', false); return; }
    btn.disabled = true; btn.textContent = 'Sending...';
    getToken().then(function (token) {
      var data = new FormData(form);
      if (token) data.set('g-recaptcha-response', token);
      return fetch(form.action, {
        method: 'POST',
        body: data,
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      });
    }).then(function (r) { return r.json(); }).then(function (res) {
      if (res && res.success) {
        form.reset();
        setStatus(res.message || 'Thank you! Your question has been received.', true);
      } else {
        if (res && res.errors) Object.keys(res.errors).forEach(function (n) { setError(n, res.errors[n][0]); });
        setStatus((res && res.message) || 'Something went wrong. Please try again.', false);
      }
    }).catch(function () {
      setStatus('Could not send your question. Please check your connection and try again.', false);
    }).then(function () {
      btn.disabled = false; btn.textContent = label;
    });
  });
})();
