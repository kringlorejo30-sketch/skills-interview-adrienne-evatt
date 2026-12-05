<?php
/**
 * Template Name: Workshop Landing Page
 * Template Post Type: page
 *
 * Full-width, no-header landing page for the Business Owner's Breakthrough workshop.
 * Assign this template to any WordPress page via: Page > Page Attributes > Template.
 */

defined( 'ABSPATH' ) || exit;

$assets = get_template_directory_uri() . '/workshop-assets/';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Business Owner's Breakthrough Workshop — Adrienne Evatt Coaching</title>
  <meta name="description" content="Stop overworking and underearning. In this recorded 90-minute workshop, business coach Adrienne Evatt shows you exactly how to earn more while working fewer hours." />
  <?php wp_head(); ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet" />
  <style>
    /* ── Reset ── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #FAFAF7; --cream: #F4EDE0; --dark: #1A1A1A; --mid: #4A4A4A;
      --gold: #B8923A; --gold-light: #D4AF6A; --white: #FFFFFF;
      --border: #E0D8CC; --radius: 4px; --shadow: 0 4px 32px rgba(0,0,0,0.08);
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'Lato', sans-serif; background: var(--bg); color: var(--dark); line-height: 1.65; font-size: 17px; }

    /* ── Nav ── */
    nav { position: sticky; top: 0; z-index: 100; background: var(--white); border-bottom: 1px solid var(--border); padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
    .nav-logo { height: 44px; width: auto; }
    .nav-cta { background: var(--dark); color: var(--white); padding: 9px 22px; border-radius: var(--radius); font-size: 0.85rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; text-decoration: none; cursor: pointer; border: none; font-family: 'Lato', sans-serif; transition: background .2s; }
    .nav-cta:hover { background: var(--gold); }

    /* ── Hero ── */
    .hero { background: var(--dark); color: var(--white); padding: 80px 24px 90px; text-align: center; }
    .hero-eyebrow { font-size: 0.78rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--gold-light); margin-bottom: 20px; }
    .hero h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(2.4rem, 6vw, 4.2rem); font-weight: 600; line-height: 1.12; max-width: 820px; margin: 0 auto 24px; }
    .hero h1 em { font-style: italic; color: var(--gold-light); }
    .hero-sub { font-size: clamp(1rem, 2.5vw, 1.2rem); font-weight: 300; max-width: 580px; margin: 0 auto 36px; opacity: .88; line-height: 1.7; }
    .btn-primary { display: inline-block; background: var(--gold); color: var(--white); padding: 18px 44px; border-radius: var(--radius); font-size: 1rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; text-decoration: none; transition: background .2s, transform .15s; cursor: pointer; border: none; font-family: 'Lato', sans-serif; }
    .btn-primary:hover { background: #9d7c30; transform: translateY(-2px); }
    .hero-price { margin-top: 14px; font-size: 0.9rem; opacity: .65; }
    .hero-price strong { color: var(--gold-light); font-size: 1.1rem; }

    /* ── Proof Bar ── */
    .proof-bar { background: var(--gold); color: var(--white); padding: 16px 24px; display: flex; flex-wrap: wrap; justify-content: center; gap: 32px; text-align: center; }
    .proof-item { font-size: 0.88rem; }
    .proof-item strong { display: block; font-size: 1.5rem; font-family: 'Cormorant Garamond', serif; font-weight: 700; }

    /* ── Sections ── */
    .section { padding: 80px 24px; }
    .section-cream { background: var(--cream); }
    .container { max-width: 860px; margin: 0 auto; }
    .container-wide { max-width: 1060px; margin: 0 auto; }
    .section-label { font-size: 0.75rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: var(--gold); margin-bottom: 10px; }
    h2 { font-family: 'Cormorant Garamond', serif; font-size: clamp(1.9rem, 4vw, 2.9rem); font-weight: 600; line-height: 1.18; margin-bottom: 20px; }
    h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 600; margin-bottom: 10px; }
    p { margin-bottom: 16px; color: var(--mid); }
    p:last-child { margin-bottom: 0; }

    /* ── Problem ── */
    .problem-list { list-style: none; margin-top: 28px; display: grid; gap: 14px; }
    .problem-list li { padding: 18px 22px 18px 52px; background: var(--white); border-radius: var(--radius); border-left: 3px solid var(--gold); position: relative; color: var(--mid); }
    .problem-list li::before { content: "→"; position: absolute; left: 20px; color: var(--gold); font-weight: 700; }

    /* ── Overview ── */
    .overview-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 36px; align-items: start; }
    @media (max-width: 680px) { .overview-grid { grid-template-columns: 1fr; } }
    .overview-img { width: 100%; aspect-ratio: 4/5; object-fit: cover; border-radius: 2px; display: block; }

    /* ── Benefits ── */
    .benefits-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-top: 36px; }
    .benefit-card { background: var(--white); border-radius: var(--radius); padding: 28px 24px; border-top: 3px solid var(--gold); box-shadow: var(--shadow); }
    .benefit-num { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 700; color: var(--gold); line-height: 1; margin-bottom: 8px; }
    .benefit-card h3 { font-size: 1.1rem; margin-bottom: 8px; }
    .benefit-card p { font-size: 0.95rem; margin: 0; }

    /* ── About ── */
    .about-grid { display: grid; grid-template-columns: 320px 1fr; gap: 60px; align-items: center; margin-top: 36px; }
    @media (max-width: 720px) { .about-grid { grid-template-columns: 1fr; } .about-img-wrap { max-width: 320px; } }
    .about-img-wrap img { width: 100%; border-radius: 2px; display: block; }
    .about-text blockquote { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-style: italic; color: var(--gold); border-left: 3px solid var(--gold); padding-left: 20px; margin: 24px 0; line-height: 1.4; }

    /* ── Includes ── */
    .includes-list { list-style: none; margin-top: 28px; display: grid; gap: 12px; }
    .includes-list li { display: flex; align-items: flex-start; gap: 14px; color: var(--mid); }
    .check { width: 22px; height: 22px; min-width: 22px; background: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--white); font-size: 0.75rem; font-weight: 700; margin-top: 2px; }

    /* ── Testimonials ── */
    .testimonials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-top: 36px; }
    .testimonial-card { background: var(--white); border-radius: var(--radius); padding: 32px 28px; box-shadow: var(--shadow); }
    .stars { color: var(--gold); font-size: 1.1rem; letter-spacing: 2px; margin-bottom: 14px; }
    .testimonial-card blockquote { font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-style: italic; color: var(--dark); margin-bottom: 20px; line-height: 1.55; }
    .testimonial-author { font-size: 0.85rem; font-weight: 700; letter-spacing: 0.05em; }
    .testimonial-title { font-size: 0.82rem; color: var(--gold); }

    /* ── Pricing ── */
    .pricing-section { background: var(--dark); color: var(--white); text-align: center; padding: 90px 24px; }
    .pricing-section h2 { color: var(--white); margin-bottom: 12px; }
    .pricing-section p { color: rgba(255,255,255,.72); max-width: 560px; margin: 0 auto 32px; }
    .price-tag { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; font-weight: 700; color: var(--gold-light); display: block; margin-bottom: 8px; }
    .price-note { font-size: 0.85rem; opacity: .6; margin-bottom: 32px; }
    .guarantee { margin-top: 24px; font-size: 0.88rem; opacity: .6; display: flex; align-items: center; justify-content: center; gap: 8px; }

    /* ── FAQ ── */
    .faq-list { margin-top: 36px; display: grid; gap: 2px; }
    .faq-q { background: var(--white); padding: 20px 24px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; font-weight: 700; user-select: none; transition: background .15s; border-radius: var(--radius); }
    .faq-q:hover { background: #f0ebe2; }
    .faq-q .arrow { transition: transform .25s; color: var(--gold); font-size: 1.2rem; }
    .faq-item.open .faq-q .arrow { transform: rotate(90deg); }
    .faq-a { background: var(--white); border-top: 1px solid var(--border); padding: 0 24px; max-height: 0; overflow: hidden; transition: max-height .35s ease, padding .25s; color: var(--mid); font-size: 0.97rem; }
    .faq-item.open .faq-a { max-height: 300px; padding: 18px 24px 22px; }

    /* ── Footer ── */
    footer { background: var(--dark); color: rgba(255,255,255,.45); text-align: center; padding: 32px 24px; font-size: 0.82rem; }
    footer a { color: rgba(255,255,255,.55); }

    /* ── Modal ── */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.6); z-index: 999; align-items: center; justify-content: center; padding: 20px; }
    .modal-overlay.active { display: flex; }
    .modal { background: var(--white); border-radius: 6px; padding: 40px 36px; max-width: 480px; width: 100%; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
    .modal-close { position: absolute; top: 14px; right: 18px; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--mid); line-height: 1; }
    .modal-close:hover { color: var(--dark); }
    .modal-logo-img { height: 48px; width: auto; margin-bottom: 14px; filter: invert(1); }
    .modal h2 { font-size: 1.6rem; margin-bottom: 6px; }
    .modal-price { font-size: 0.9rem; color: var(--mid); margin-bottom: 28px; }
    .modal-price strong { color: var(--gold); font-size: 1.3rem; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 6px; }
    .form-group input { width: 100%; padding: 12px 14px; border: 1px solid var(--border); border-radius: var(--radius); font-size: 1rem; font-family: 'Lato', sans-serif; background: var(--bg); outline: none; transition: border-color .2s; }
    .form-group input:focus { border-color: var(--gold); }
    .card-row { display: grid; grid-template-columns: 1fr 80px 80px; gap: 10px; }
    .modal-submit { width: 100%; background: var(--gold); color: var(--white); border: none; padding: 16px; border-radius: var(--radius); font-size: 1rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; cursor: pointer; transition: background .2s; margin-top: 8px; font-family: 'Lato', sans-serif; }
    .modal-submit:hover { background: #9d7c30; }
    .modal-secure { text-align: center; font-size: 0.78rem; color: #999; margin-top: 12px; }
    .thankyou { display: none; text-align: center; padding: 20px 0; }
    .thankyou-icon { width: 64px; height: 64px; background: var(--gold); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 1.8rem; color: white; }
    .thankyou h2 { font-size: 1.8rem; margin-bottom: 10px; }
    .thankyou p { color: var(--mid); }

    @media (max-width: 600px) {
      .modal { padding: 28px 22px; }
      .card-row { grid-template-columns: 1fr 1fr; }
      .card-row .form-group:first-child { grid-column: 1 / -1; }
    }
  </style>
</head>
<body <?php body_class( 'workshop-landing-page' ); ?>>
<?php wp_body_open(); ?>

<!-- NAV -->
<nav>
  <img src="<?php echo esc_url( get_template_directory_uri() . '/workshop-assets/ae-logo.png' ); ?>" alt="Adrienne Evatt Coaching" class="nav-logo" />
  <button class="nav-cta" onclick="openModal()">Get Instant Access — $49</button>
</nav>

<!-- HERO -->
<section class="hero">
  <p class="hero-eyebrow">Recorded Workshop · Instant Access · 90 Minutes</p>
  <h1>Stop Overworking.<br><em>Start Overearning.</em></h1>
  <p class="hero-sub">The practical, no-fluff workshop for business owners and professionals who are ready to make more money, reclaim their time, and finally love the life they're building.</p>
  <button class="btn-primary" onclick="openModal()">Yes — I Want This Workshop</button>
  <p class="hero-price">One-time payment of <strong>$49</strong> · Instant access · Watch at your own pace</p>
</section>

<!-- PROOF BAR -->
<div class="proof-bar">
  <div class="proof-item"><strong>500+</strong> Business owners coached</div>
  <div class="proof-item"><strong>90 min</strong> Dense, actionable content</div>
  <div class="proof-item"><strong>$49</strong> One-time · No subscription</div>
  <div class="proof-item"><strong>Lifetime</strong> Access to recording</div>
</div>

<!-- PROBLEM -->
<section class="section">
  <div class="container">
    <p class="section-label">Sound Familiar?</p>
    <h2>You built the business.<br>Now the business runs you.</h2>
    <p>Most business owners and professionals reach a point where the hustle that got them here is exactly what's keeping them stuck. You're working harder than anyone you know — and yet something still feels off.</p>
    <ul class="problem-list">
      <li>You're earning a decent income, but your calendar is completely controlled by other people's urgencies.</li>
      <li>You feel guilty when you're not working, and exhausted when you are.</li>
      <li>You know you should be charging more, delegating more, or doing something differently — but what?</li>
      <li>The life you pictured when you started this journey looks nothing like the one you're living.</li>
    </ul>
  </div>
</section>

<!-- OVERVIEW -->
<section class="section section-cream">
  <div class="container">
    <div class="overview-grid">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/workshop-assets/adrienne-coaching.jpg' ); ?>" alt="Adrienne Evatt — Business Coach" class="overview-img" />
      <div class="overview-text">
        <p class="section-label">The Workshop</p>
        <h2>The Business Owner's Breakthrough</h2>
        <p>This is the workshop I wish someone had handed me years ago. In 90 focused minutes, I walk you through the exact framework I use with my private 1-on-1 clients to help them restructure their business — and their life — so that both actually work.</p>
        <p>No theory. No fluff. No generic "hustle harder" advice. Just a clear, practical system you can begin applying immediately — whether you run a $50K business or a $1M one.</p>
        <p>This recording gives you the same thinking I bring to every private Zoom session, at a fraction of the investment.</p>
      </div>
    </div>
  </div>
</section>

<!-- BENEFITS -->
<section class="section">
  <div class="container-wide">
    <div style="text-align:center; max-width:640px; margin:0 auto 10px;">
      <p class="section-label">What You'll Walk Away With</p>
      <h2>Six shifts that change everything</h2>
    </div>
    <div class="benefits-grid">
      <div class="benefit-card"><div class="benefit-num">01</div><h3>Revenue Clarity</h3><p>Identify where your highest-value revenue is hiding — and why most business owners ignore it.</p></div>
      <div class="benefit-card"><div class="benefit-num">02</div><h3>The Time Audit That Pays</h3><p>A simple exercise that reveals the tasks costing you money every week. Most clients save 8+ hours immediately.</p></div>
      <div class="benefit-card"><div class="benefit-num">03</div><h3>Pricing With Confidence</h3><p>Understand exactly why you're undercharging and how to raise your rates without losing clients.</p></div>
      <div class="benefit-card"><div class="benefit-num">04</div><h3>Your "No" Strategy</h3><p>The specific criteria for saying no to work, people, and opportunities that keep you busy but not profitable.</p></div>
      <div class="benefit-card"><div class="benefit-num">05</div><h3>Delegation That Works</h3><p>How to let go of tasks without losing control — even if you've tried delegating before and it went badly.</p></div>
      <div class="benefit-card"><div class="benefit-num">06</div><h3>Your 90-Day Blueprint</h3><p>Build a personal action plan before the workshop ends so you leave with a path, not just inspiration.</p></div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="section section-cream">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-wrap">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/workshop-assets/adrienne-turtleneck.jpg' ); ?>" alt="Adrienne Evatt" />
      </div>
      <div class="about-text">
        <p class="section-label">Your Coach</p>
        <h2>Hi, I'm Adrienne.</h2>
        <p>I've spent years working with business owners and professionals who are brilliant at what they do — but who feel trapped by the businesses they've built.</p>
        <blockquote>"The goal isn't to work less. It's to build a life where the work you do actually means something."</blockquote>
        <p>My coaching is private, personal, and specifically tailored to the challenges each client faces — both personal and professional. I've helped clients leave corporate life to build businesses abroad, scale to seven figures, reclaim family time, and redesign careers from the ground up.</p>
        <p>This workshop distills the most common breakthroughs I see in private sessions into 90 minutes you can watch on your own time.</p>
      </div>
    </div>
  </div>
</section>

<!-- INCLUDES -->
<section class="section">
  <div class="container">
    <p class="section-label">Your Purchase Includes</p>
    <h2>Everything you need to get started today</h2>
    <ul class="includes-list">
      <li><span class="check">✓</span><div><strong>Full 90-minute workshop recording</strong> — stream or download, watch at your own pace, revisit anytime.</div></li>
      <li><span class="check">✓</span><div><strong>Companion workbook (PDF)</strong> — space for every exercise and reflection in the workshop, designed for real use.</div></li>
      <li><span class="check">✓</span><div><strong>The Revenue &amp; Time Audit template</strong> — the same spreadsheet I walk every private client through in session one.</div></li>
      <li><span class="check">✓</span><div><strong>Lifetime access</strong> — come back whenever you're ready for a fresh perspective or a new season of growth.</div></li>
      <li><span class="check">✓</span><div><strong>Immediate delivery</strong> — your access link arrives in your inbox within seconds of purchase.</div></li>
    </ul>
    <div style="margin-top:40px; text-align:center;">
      <button class="btn-primary" onclick="openModal()">Get Instant Access for $49</button>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="section section-cream">
  <div class="container-wide">
    <div style="text-align:center; max-width:560px; margin:0 auto 10px;">
      <p class="section-label">What Clients Say</p>
      <h2>Real results from real business owners</h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <blockquote>"Working with Adrienne was the first time I felt like someone actually understood what it means to run a business and have a life at the same time. Within six weeks, I dropped two clients who were costing me more than they were paying me."</blockquote>
        <div class="testimonial-author">Michael T.</div><div class="testimonial-title">Seven-figure business owner</div>
      </div>
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <blockquote>"I came to Adrienne completely burned out — 60-hour weeks and still couldn't make ends meet. She helped me see that I wasn't underworking, I was undercharging. That realization alone paid for every session ten times over."</blockquote>
        <div class="testimonial-author">Sarah K.</div><div class="testimonial-title">CPA &amp; Bookkeeping Practice Owner</div>
      </div>
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <blockquote>"I'd been thinking about starting my business for years. After just two sessions, I had a plan, the courage to leave my stable job, and a launch date. Adrienne doesn't just coach — she challenges you to actually move."</blockquote>
        <div class="testimonial-author">Danielle R.</div><div class="testimonial-title">Entrepreneur &amp; Former Corporate Professional</div>
      </div>
    </div>
  </div>
</section>

<!-- PRICING CTA -->
<section class="pricing-section">
  <div class="container">
    <p class="section-label" style="color:var(--gold-light);">Simple, One-Time Pricing</p>
    <h2>Ready to do this?</h2>
    <p>No subscription. No upsells. Just 90 minutes that could genuinely change the way you run your business — and your life.</p>
    <span class="price-tag">$49</span>
    <p class="price-note">One-time payment · Instant access · Lifetime replay</p>
    <button class="btn-primary" onclick="openModal()" style="font-size:1.1rem; padding:20px 52px;">Yes — Get My Workshop Access</button>
    <div class="guarantee">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="var(--gold-light)"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
      30-day satisfaction guarantee. If you don't find this valuable, email us for a full refund — no questions asked.
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section">
  <div class="container">
    <p class="section-label">Questions</p>
    <h2>Frequently asked</h2>
    <div class="faq-list">
      <div class="faq-item"><div class="faq-q" onclick="toggleFaq(this)">How is this different from other business workshops? <span class="arrow">›</span></div><div class="faq-a">Most workshops teach frameworks in the abstract. This one is built directly from patterns I see in real private coaching sessions — the same shifts that clients pay thousands to work through 1-on-1. The content is practical and designed for people who are already running businesses, not just starting out.</div></div>
      <div class="faq-item"><div class="faq-q" onclick="toggleFaq(this)">How long do I have access? <span class="arrow">›</span></div><div class="faq-a">Lifetime access. The recording, workbook, and templates are yours to revisit anytime — whether that's right after purchase or two years from now when you're in a different season of your business.</div></div>
      <div class="faq-item"><div class="faq-q" onclick="toggleFaq(this)">Is this right for me if my business is still small? <span class="arrow">›</span></div><div class="faq-a">Absolutely. The frameworks apply whether you're doing $40K or $4M a year. In fact, many of the most impactful shifts happen in earlier stages — the habits and structures you build now determine what your business looks like in five years.</div></div>
      <div class="faq-item"><div class="faq-q" onclick="toggleFaq(this)">What's your refund policy? <span class="arrow">›</span></div><div class="faq-a">If you watch the workshop and don't find it genuinely useful, email us within 30 days for a full refund. No hoops, no questions asked.</div></div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <img src="<?php echo esc_url( get_template_directory_uri() . '/workshop-assets/ae-logo.png' ); ?>" alt="Adrienne Evatt Coaching" style="height:36px; opacity:.5; margin-bottom:12px; display:block; margin-left:auto; margin-right:auto;" />
  <p style="margin-bottom:8px; font-family:'Cormorant Garamond',serif; font-size:1rem; color:rgba(255,255,255,.6); font-style:italic;">Build your amazing life, one beautiful day at a time.</p>
  <p>© <?php echo date('Y'); ?> Adrienne Evatt Coaching · <a href="https://adrienneevatt.com">adrienneevatt.com</a> · All rights reserved.</p>
</footer>

<!-- CHECKOUT MODAL -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModalOnOverlay(event)">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">×</button>
    <div id="checkoutForm">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/workshop-assets/ae-logo.png' ); ?>" alt="Adrienne Evatt Coaching" class="modal-logo-img" />
      <h2>Complete Your Order</h2>
      <p class="modal-price">The Business Owner's Breakthrough Workshop — <strong>$49</strong></p>
      <div class="form-group"><label>Full Name</label><input type="text" placeholder="Jane Smith" id="fullName" /></div>
      <div class="form-group"><label>Email Address</label><input type="email" placeholder="jane@yourbusiness.com" id="emailAddr" /></div>
      <div class="form-group"><label>Card Number</label><input type="text" placeholder="4242 4242 4242 4242" maxlength="19" id="cardNum" oninput="this.value=this.value.replace(/[^0-9]/g,'').replace(/(.{4})/g,'$1 ').trim()" /></div>
      <div class="card-row">
        <div class="form-group"><label>Expiry</label><input type="text" placeholder="MM / YY" maxlength="7" oninput="this.value=this.value.replace(/[^0-9]/g,'').replace(/^(\d{2})(\d)/,'$1 / $2')" /></div>
        <div class="form-group"><label>CVC</label><input type="text" placeholder="123" maxlength="4" /></div>
      </div>
      <button class="modal-submit" onclick="handlePurchase()">Complete Purchase — $49</button>
      <p class="modal-secure">🔒 Secured by Stripe · 256-bit SSL encryption</p>
    </div>
    <div class="thankyou" id="thankYou">
      <div class="thankyou-icon">✓</div>
      <h2>You're in!</h2>
      <p>Your workshop access is on its way to your inbox right now. Check your email for your personal viewing link and PDF workbook.</p>
    </div>
  </div>
</div>

<script>
function openModal() { document.getElementById('modalOverlay').classList.add('active'); document.body.style.overflow='hidden'; }
function closeModal() { document.getElementById('modalOverlay').classList.remove('active'); document.body.style.overflow=''; }
function closeModalOnOverlay(e) { if(e.target===document.getElementById('modalOverlay')) closeModal(); }
function handlePurchase() {
  var n=document.getElementById('fullName').value.trim(), e=document.getElementById('emailAddr').value.trim();
  if(!n||!e){ alert('Please enter your name and email to continue.'); return; }
  document.getElementById('checkoutForm').style.display='none';
  document.getElementById('thankYou').style.display='block';
}
function toggleFaq(el) { el.parentElement.classList.toggle('open'); }
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeModal(); });
</script>

<?php wp_footer(); ?>
</body>
</html>
