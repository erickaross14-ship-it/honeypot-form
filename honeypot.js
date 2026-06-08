/**
 * honeypot.js
 * Client-side honeypot check + form submission handler.
 *
 * The real protection happens server-side (submit.php).
 * This JS adds a lightweight first pass and handles the
 * async fetch so the page doesn't hard-reload.
 */

(function () {
  const form = document.getElementById('contactForm');
  const feedback = document.getElementById('feedback');

  function showFeedback(msg, type) {
    feedback.textContent = msg;
    feedback.className = 'feedback ' + type;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const name    = form.name.value.trim();
    const email   = form.email.value.trim();
    const message = form.message.value.trim();
    const trap    = form.website.value; // honeypot field

    // ── Client-side honeypot check ──────────────────────────────
    // If the hidden field has any value, it's almost certainly a bot.
    // We silently do nothing — no error message (smart bots look for these).
    if (trap) {
      console.warn('[honeypot] Bot detected — submission silently dropped.');
      showFeedback('Message sent! We\'ll be in touch.', 'success'); // fake success
      form.reset();
      return;
    }

    // ── Basic validation ─────────────────────────────────────────
    if (!name || !email || !message) {
      showFeedback('Please fill in all fields.', 'error');
      return;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      showFeedback('Please enter a valid email address.', 'error');
      return;
    }

    // ── Submit to server ─────────────────────────────────────────
    const data = new FormData(form);

    fetch('submit.php', {
      method: 'POST',
      body: data,
    })
      .then(function (res) {
        if (res.ok) {
          showFeedback('Message sent! We\'ll be in touch.', 'success');
          form.reset();
        } else {
          showFeedback('Something went wrong. Please try again.', 'error');
        }
      })
      .catch(function () {
        showFeedback('Network error. Please check your connection.', 'error');
      });
  });
})();
