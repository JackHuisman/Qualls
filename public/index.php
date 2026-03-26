<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gary S. Qualls, Attorney at Law — Nationally recognized healthcare and appellate counsel based in Research Triangle Park, North Carolina.">
  <title>Gary S. Qualls | Attorney at Law</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garant:wght@400;500;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
// ── Banner for form submission feedback ─────────────────────
$banner_class = '';
if (isset($_GET['sent'])) {
    $banner_class = 'success show';
} elseif (isset($_GET['error'])) {
    $banner_class = 'error show';
}
?>

<!-- Notification Banner -->
<div class="site-banner <?php echo htmlspecialchars($banner_class); ?>" role="alert">
<?php if (isset($_GET['sent'])): ?>
  Thank you — your message has been received. Mr. Qualls will be in touch shortly.
<?php elseif (isset($_GET['error'])): ?>
  There was a problem sending your message. Please try again or call directly at 919.466.1182.
<?php endif; ?>
</div>

<!-- ══ NAVIGATION ══════════════════════════════════════════ -->
<nav class="nav" aria-label="Main navigation">
  <div class="nav__inner">
    <a href="#hero" class="nav__wordmark" aria-label="Gary S. Qualls, Attorney at Law — home">
      <span class="nav__name">Gary S. Qualls</span>
      <span class="nav__title">Attorney at Law</span>
    </a>

    <ul class="nav__links">
      <li><a href="#about">About</a></li>
      <li><a href="#practice">Practice Areas</a></li>
      <li><a href="#recognition">Recognition</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>

    <button class="nav__hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>
</nav>

<!-- Mobile Menu -->
<div id="mobile-menu" class="nav__mobile" aria-label="Mobile navigation">
  <a href="#about">About</a>
  <a href="#practice">Practice Areas</a>
  <a href="#recognition">Recognition</a>
  <a href="#contact">Contact</a>
</div>

<!-- ══ HERO ════════════════════════════════════════════════ -->
<section id="hero" class="hero">
  <div class="hero__bg-gradient"></div>

  <img
    class="hero__photo"
    src="images/main_qualls_gary.png"
    alt="Gary S. Qualls, Attorney at Law"
    loading="eager"
  >

  <div class="container">
    <div class="hero__content">
      <span class="gold-rule"></span>
      <p class="hero__eyebrow">Healthcare Law &nbsp;&middot;&nbsp; Appellate Litigation &nbsp;&middot;&nbsp; Arbitration</p>
      <h1 class="hero__name">Gary S. Qualls</h1>
      <p class="hero__designation">Attorney at Law</p>
      <p class="hero__bio">
        Decades of nationally recognized counsel in healthcare law, FDA matters, and complex commercial disputes.
        Band 1, Chambers USA. Trusted by hospital systems, healthcare providers, and life sciences companies across North Carolina and beyond.
      </p>
      <a href="#contact" class="btn btn-outline-gold">Schedule a Consultation</a>
    </div>
  </div>
</section>

<!-- ══ ABOUT ═══════════════════════════════════════════════ -->
<section id="about" class="about">
  <div class="container">
    <div class="about__grid">

      <!-- Bio -->
      <div class="about__bio" data-animate>
        <span class="section-label">About</span>
        <h2 style="margin-bottom: 28px;">Counsel of Distinction</h2>
        <p>
          Gary S. Qualls brings more than three decades of focused experience representing healthcare providers,
          institutions, and life sciences companies in their most consequential legal matters. His practice spans
          the full spectrum of healthcare law — from regulatory counsel and FDA compliance to high-stakes
          litigation, payor-provider disputes, and international arbitration.
        </p>
        <p>
          A former partner at K&amp;L Gates, Gary earned a national reputation as one of North Carolina's
          preeminent healthcare attorneys. He has been recognized by Chambers USA at Band 1 — the highest
          ranking — every year from 2014 through 2025, and has appeared in Best Lawyers in America for Health
          Care Law continuously since 2003. Clients and peers alike describe him as a trusted counselor who
          combines rigorous legal strategy with a deep understanding of the healthcare industry.
        </p>
        <p>
          Now in independent practice, Gary offers clients direct access to senior-level expertise without
          the overhead of a large firm — bringing the same caliber of counsel with a more personal, responsive
          approach. He is also a seasoned arbitrator and mediator, serving on the AAA and AHLA dispute
          resolution rosters.
        </p>
      </div>

      <!-- Education & Bar Admissions -->
      <div class="about__meta" data-animate data-delay="100">

        <div class="meta-block">
          <h4>Education</h4>
          <dl>
            <dt>Duke University School of Law</dt>
            <dd>J.D., 1989 &mdash; Womble Scholarship Recipient</dd>
            <dt>University of North Carolina at Asheville</dt>
            <dd>B.S., 1986 &mdash; Magna Cum Laude<br>Mortimer Kahn &amp; Mills Foundation Scholarship Recipient</dd>
          </dl>
        </div>

        <div class="meta-block">
          <h4>Bar Admissions</h4>
          <dl>
            <dt>State of North Carolina</dt>
            <dd>&nbsp;</dd>
            <dt>U.S. Court of Appeals, Fourth Circuit</dt>
            <dd>&nbsp;</dd>
            <dt>U.S. District Courts</dt>
            <dd>Eastern, Middle, and Western Districts of North Carolina</dd>
          </dl>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- ══ PRACTICE AREAS ══════════════════════════════════════ -->
<section id="practice" class="practice">
  <div class="container">
    <div class="practice__header" data-animate>
      <span class="section-label">Expertise</span>
      <h2>Areas of Practice</h2>
    </div>

    <div class="practice__grid">

      <!-- Card 1: Healthcare & FDA -->
      <div class="card" data-animate data-delay="0">
        <svg class="card__icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="6" y="10" width="32" height="26" rx="2"/>
          <line x1="22" y1="10" x2="22" y2="36"/>
          <line x1="6" y1="23" x2="38" y2="23"/>
          <path d="M14 17h4M14 29h4M26 17h4M26 29h4"/>
        </svg>
        <h3 class="card__title">Healthcare &amp; FDA</h3>
        <p class="card__desc">
          Comprehensive regulatory counsel for hospital systems, nursing facilities, dialysis providers,
          and physician groups. Licensing, HIPAA compliance, and FDA matters handled at the highest level.
        </p>
      </div>

      <!-- Card 2: Appellate Litigation -->
      <div class="card" data-animate data-delay="100">
        <svg class="card__icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M8 36h28"/>
          <rect x="16" y="10" width="12" height="26"/>
          <rect x="6" y="16" width="10" height="20"/>
          <rect x="28" y="16" width="10" height="20"/>
          <path d="M12 10h20"/>
          <path d="M22 6v4"/>
        </svg>
        <h3 class="card__title">Appellate Litigation</h3>
        <p class="card__desc">
          Experienced appellate advocate before the U.S. Court of Appeals for the Fourth Circuit and
          North Carolina state appellate courts. Sophisticated briefing and oral argument in complex matters.
        </p>
      </div>

      <!-- Card 3: Commercial Disputes -->
      <div class="card" data-animate data-delay="200">
        <svg class="card__icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M22 6L8 14v4h28v-4L22 6z"/>
          <rect x="10" y="18" width="4" height="16"/>
          <rect x="20" y="18" width="4" height="16"/>
          <rect x="30" y="18" width="4" height="16"/>
          <line x1="6" y1="34" x2="38" y2="34"/>
        </svg>
        <h3 class="card__title">Commercial Disputes</h3>
        <p class="card__desc">
          Strategic counsel in complex commercial litigation involving contractual disputes, business torts,
          and healthcare industry conflicts. Skilled in both trial and alternative dispute resolution.
        </p>
      </div>

      <!-- Card 4: Healthcare Payor-Provider -->
      <div class="card" data-animate data-delay="300">
        <svg class="card__icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M14 8h16a2 2 0 012 2v4H12v-4a2 2 0 012-2z"/>
          <rect x="8" y="14" width="28" height="22" rx="2"/>
          <path d="M22 20v8M18 24h8"/>
        </svg>
        <h3 class="card__title">Healthcare Payor-Provider Disputes</h3>
        <p class="card__desc">
          Representation of providers in disputes with insurers and payors over reimbursement, coverage
          determinations, and contract enforcement. Experienced in both negotiation and formal proceedings.
        </p>
      </div>

      <!-- Card 5: International Arbitration (centered) -->
      <div class="card" data-animate data-delay="400">
        <svg class="card__icon" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="22" cy="22" r="16"/>
          <ellipse cx="22" cy="22" rx="7" ry="16"/>
          <line x1="6" y1="22" x2="38" y2="22"/>
          <path d="M8 14h28M8 30h28"/>
        </svg>
        <h3 class="card__title">International Arbitration</h3>
        <p class="card__desc">
          Arbitration and mediation of cross-border healthcare and commercial disputes. Roster member of the
          AAA and AHLA dispute resolution services, serving as both advocate and neutral.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- ══ RECOGNITION ═════════════════════════════════════════ -->
<section id="recognition" class="recognition">
  <div class="container">
    <div class="recognition__header" data-animate>
      <span class="section-label">Awards &amp; Recognition</span>
      <h2>A Record of Excellence</h2>
    </div>

    <div class="awards">

      <div class="award-item" data-animate data-delay="0">
        <div class="award-item__emblem" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 3l2.8 5.6L23 9.5l-4.5 4.4 1.1 6.3L14 17.2l-5.6 3 1.1-6.3L5 9.5l6.2-.9L14 3z"/>
          </svg>
        </div>
        <p class="award-item__name">Chambers USA<br>Band 1 &mdash; Healthcare</p>
        <p class="award-item__years">North Carolina, 2014&ndash;2025</p>
      </div>

      <div class="award-item" data-animate data-delay="80">
        <div class="award-item__emblem" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="14" cy="10" r="6"/>
            <path d="M5 24c0-5 4-8 9-8s9 3 9 8"/>
          </svg>
        </div>
        <p class="award-item__name">Best Lawyers<br>in America&reg;</p>
        <p class="award-item__years">Health Care Law, 2003&ndash;Present</p>
      </div>

      <div class="award-item" data-animate data-delay="160">
        <div class="award-item__emblem" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 3l2.8 5.6L23 9.5l-4.5 4.4 1.1 6.3L14 17.2l-5.6 3 1.1-6.3L5 9.5l6.2-.9L14 3z"/>
            <circle cx="14" cy="14" r="3" fill="currentColor" stroke="none" opacity="0.4"/>
          </svg>
        </div>
        <p class="award-item__name">Lawyer of the Year</p>
        <p class="award-item__years">2015</p>
      </div>

      <div class="award-item" data-animate data-delay="240">
        <div class="award-item__emblem" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="6" width="20" height="16" rx="1"/>
            <path d="M4 10h20M9 6v4M19 6v4"/>
          </svg>
        </div>
        <p class="award-item__name">The Legal 500 US<br>Recommended Lawyer</p>
        <p class="award-item__years">Healthcare, 2024&ndash;2025</p>
      </div>

      <div class="award-item" data-animate data-delay="320">
        <div class="award-item__emblem" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 3l2.8 5.6L23 9.5l-4.5 4.4 1.1 6.3L14 17.2l-5.6 3 1.1-6.3L5 9.5l6.2-.9L14 3z"/>
            <line x1="14" y1="20" x2="14" y2="26"/>
            <line x1="9" y1="26" x2="19" y2="26"/>
          </svg>
        </div>
        <p class="award-item__name">North Carolina<br>Super Lawyers</p>
        <p class="award-item__years">2007&ndash;2019</p>
      </div>

    </div>

    <div class="recognition__divider"></div>

    <div class="leadership-card" data-animate>
      <h4>Professional Leadership</h4>
      <ul>
        <li>Chair, American Health Law Association Dispute Resolution Service Council</li>
        <li>Past President, North Carolina Society of Health Care Attorneys</li>
        <li>Roster Member, AAA and AHLA Arbitration &amp; Mediation Services</li>
      </ul>
    </div>

  </div>
</section>

<!-- ══ CONTACT ═════════════════════════════════════════════ -->
<section id="contact" class="contact">

  <!-- Left: Info panel -->
  <div class="contact__info">
    <div class="contact__info-inner" data-animate>
      <span class="section-label">Get in Touch</span>
      <h2>Start the Conversation</h2>
      <p>
        Available for consultation on healthcare regulatory matters, complex litigation,
        payor-provider disputes, and arbitration. Please describe your matter briefly
        and Mr. Qualls will respond promptly.
      </p>
      <div class="contact__details">
        <div class="contact__detail">
          <svg class="contact__detail-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 4a1 1 0 011-1h2.5l1 3-1.5 1.5a11 11 0 004.5 4.5L12 10.5l3 1V14a1 1 0 01-1 1C7 15 3 9.5 3 4z"/>
          </svg>
          <a href="tel:+19194661182">919.466.1182</a>
        </div>
        <div class="contact__detail">
          <svg class="contact__detail-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="4" width="16" height="12" rx="2"/>
            <path d="M2 7l8 5 8-5"/>
          </svg>
          <a href="mailto:gary@quallslegal.com">gary@quallslegal.com</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Right: Form panel -->
  <div class="contact__form-wrap">
    <div class="contact__form-inner" data-animate data-delay="100">
      <form
        action="contact_handler.php"
        method="POST"
        novalidate
        aria-label="Contact form"
      >
        <div class="form-row">
          <div class="form-group">
            <label for="name">Full Name <span aria-hidden="true">*</span></label>
            <input
              type="text"
              id="name"
              name="name"
              placeholder="Your Full Name"
              required
              maxlength="100"
              autocomplete="name"
            >
          </div>
          <div class="form-group">
            <label for="email">Email Address <span aria-hidden="true">*</span></label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="your@email.com"
              required
              autocomplete="email"
            >
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
            <input
              type="tel"
              id="phone"
              name="phone"
              placeholder="Phone number"
              maxlength="20"
              autocomplete="tel"
            >
          </div>
          <div class="form-group">
            <label for="org">Organization <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
            <input
              type="text"
              id="org"
              name="org"
              placeholder="Company / Organization"
              maxlength="100"
              autocomplete="organization"
            >
          </div>
        </div>

        <div class="form-group">
          <label for="matter">Matter Type <span aria-hidden="true">*</span></label>
          <select id="matter" name="matter" required>
            <option value="" disabled selected>Select a practice area&hellip;</option>
            <option value="Healthcare &amp; FDA">Healthcare &amp; FDA</option>
            <option value="Appellate Litigation">Appellate Litigation</option>
            <option value="Commercial Dispute">Commercial Dispute</option>
            <option value="Healthcare Payor-Provider">Healthcare Payor-Provider</option>
            <option value="International Arbitration">International Arbitration</option>
            <option value="Other">Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="message">Message <span aria-hidden="true">*</span></label>
          <textarea
            id="message"
            name="message"
            placeholder="Brief description of your matter…"
            required
            minlength="20"
            rows="6"
          ></textarea>
        </div>

        <!-- Honeypot — hidden from real users -->
        <div class="form-group form-group--honeypot" aria-hidden="true">
          <label for="website">Website</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="btn btn-navy">Send Message</button>
      </form>
    </div>
  </div>

</section>

<!-- ══ FOOTER ══════════════════════════════════════════════ -->
<footer class="footer">
  <div class="footer__inner">
    <span class="footer__wordmark">Gary S. Qualls</span>
    <p class="footer__copy">
      &copy; <?php echo date('Y'); ?> Gary S. Qualls, Attorney at Law. All rights reserved.
    </p>
    <p class="footer__disclaimer">Attorney Advertising</p>
  </div>
</footer>

<script src="js/main.js"></script>
</body>
</html>
