<?php
$total_savings  = 128400;
$active_groups  = 5;
$payout_percent = 78;
$weekly_trend   = 12;

if (!function_exists('mt_naira')) {
    function mt_naira($amount) {
        return '&#8358;' . number_format((int) $amount);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <script src="style.js" defer></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@200..900&display=swap" rel="stylesheet">
        <title>MoneyThrift</title>
    </head>
    <body>
        <header>
            <nav>
                <div class="logo">
                    <div class="logo-icon"><i class="fas fa-piggy-bank"></i></div>
                    <div class="logo-text">MoneyThrift</div>
                </div>
                <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-controls="primary-navigation" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul id="primary-navigation" class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">How It Works</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a class="nav-button login-button" href="#">Login</a></li>
                    <li><a class="nav-button saving-button" href="#">Start Saving</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="hero-inner">
                    <div class="hero-content">
                        <p class="hero-kicker">Community savings made simple</p>
                        <h1>Save Smarter, Live Better</h1>
                        <p class="hero-copy">
                            MoneyThrift helps you save with trusted circles, clear contribution tracking, and steady payout progress so every goal has momentum behind it.
                        </p>
                        <div class="hero-actions">
                            <a href="#" class="cta-button">Get Started</a>
                            <a href="#" class="secondary-button">How It Works</a>
                        </div>
                        <!-- <div class="hero-metrics" aria-label="MoneyThrift highlights">
                            <div class="hero-metric">
                                <span><?php echo mt_naira($total_savings); ?></span>
                                <small>saved this cycle</small>
                            </div>
                            <div class="hero-metric">
                                <span><?php echo (int) $active_groups; ?></span>
                                <small>active groups</small>
                            </div>
                        </div> -->
                    </div>

                    <div class="mt-hero"
                         aria-label="Animated MoneyThrift app preview"
                         data-total-savings="<?php echo (int) $total_savings; ?>"
                         data-weekly-trend="<?php echo (int) $weekly_trend; ?>"
                         data-payout-percent="<?php echo (int) $payout_percent; ?>">
                        <div class="phone-stage">
                            <div class="phone-shadow"></div>
                            <div class="iphone">
                                <span class="side-btn action"></span>
                                <span class="side-btn vol-up"></span>
                                <span class="side-btn vol-down"></span>
                                <span class="side-btn power"></span>

                                <div class="screen">
                                    <div class="screen-bg"></div>

                                    <svg width="0" height="0" style="position:absolute">
                                        <defs>
                                            <linearGradient id="brandGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" stop-color="#FF7A00"/>
                                                <stop offset="100%" stop-color="#6D28D9"/>
                                            </linearGradient>
                                        </defs>
                                    </svg>

                                    <div class="status-bar">
                                        <span class="status-time">9:41</span>
                                        <span class="status-battery"><i></i></span>
                                    </div>
                                    <div class="dynamic-island"></div>

                                    <section class="scene scene-1 active" data-index="0">
                                        <div class="coins" aria-hidden="true">
                                            <span class="coin"></span><span class="coin"></span><span class="coin"></span>
                                            <span class="coin"></span><span class="coin"></span><span class="coin"></span><span class="coin"></span>
                                        </div>
                                        <div class="scene-copy">
                                            <p class="eyebrow-mini">Every month, alone</p>
                                            <h2 class="headline">Saving Alone<br>Is Hard.</h2>
                                            <p class="subcopy">Plans stall and motivation fades. A circle keeps every goal accountable.</p>
                                        </div>
                                    </section>

                                    <section class="scene scene-2" data-index="1">
                                        <div class="ring-stage">
                                            <svg viewBox="0 0 220 220">
                                                <circle class="ring-track" cx="110" cy="110" r="100" stroke-width="3"/>
                                                <circle class="ring-progress" id="commRing" cx="110" cy="110" r="100" stroke-width="3"
                                                    stroke-dasharray="628" stroke-dashoffset="628"/>
                                                <polygon class="pentagon" id="commPentagon"
                                                    points="110,24 191.8,83.4 160.6,179.6 59.4,179.6 28.2,83.4"
                                                    stroke-dasharray="510" stroke-dashoffset="510"/>
                                            </svg>
                                            <span class="avatar a1" style="left:50%; top:10.9%;">A</span>
                                            <span class="avatar a2" style="left:87.2%; top:37.9%;">K</span>
                                            <span class="avatar a3" style="left:73%; top:81.6%;">T</span>
                                            <span class="avatar a4" style="left:27%; top:81.6%;">N</span>
                                            <span class="avatar a5" style="left:12.8%; top:37.9%;">R</span>
                                        </div>
                                        <p class="eyebrow-mini">Join a circle</p>
                                        <h2 class="headline">Save Together.<br>Grow Together.</h2>
                                    </section>

                                    <section class="scene scene-3" data-index="2">
                                        <div class="ring-stage small">
                                            <svg viewBox="0 0 200 200">
                                                <circle class="ring-track" cx="100" cy="100" r="82" stroke-width="8"/>
                                                <circle class="ring-progress" id="pctRing" cx="100" cy="100" r="82" stroke-width="8"
                                                    stroke-dasharray="515" stroke-dashoffset="515"/>
                                            </svg>
                                            <div class="ring-center">
                                                <span class="pct-num" id="pctNum">0%</span>
                                                <span class="pct-label">SAVED THIS CYCLE</span>
                                            </div>
                                        </div>
                                        <div class="piggy-row">
                                            <div class="piggy">
                                                <span class="coin-drop d1"></span><span class="coin-drop d2"></span><span class="coin-drop d3"></span>
                                                <svg class="piggy-svg" viewBox="0 0 120 90">
                                                    <ellipse cx="58" cy="52" rx="46" ry="32" fill="url(#brandGrad)"/>
                                                    <circle cx="100" cy="40" r="14" fill="url(#brandGrad)"/>
                                                    <rect x="46" y="18" width="14" height="6" rx="3" fill="#170a30"/>
                                                    <circle cx="106" cy="36" r="2.6" fill="#170a30"/>
                                                    <rect x="22" y="74" width="10" height="14" rx="4" fill="#B85600"/>
                                                    <rect x="76" y="74" width="10" height="14" rx="4" fill="#B85600"/>
                                                </svg>
                                            </div>
                                            <div class="amount-block">
                                                <span class="amount-figure" id="amtFigure">&#8358;0</span>
                                                <span class="amount-trend">&#9650; <span id="amtTrend">+0%</span> this week</span>
                                            </div>
                                        </div>
                                        <h2 class="headline">Track Every<br>Contribution.</h2>
                                    </section>

                                    <section class="scene scene-4" data-index="3">
                                        <div class="cards-stack">
                                            <div class="card" id="cardBalance">
                                                <div class="card-head">
                                                    <span class="card-label">TOTAL SAVINGS</span>
                                                    <svg class="lock-badge" viewBox="0 0 24 24" fill="none"><rect x="5" y="10" width="14" height="10" rx="2" stroke="#B6ADD8" stroke-width="1.6"/><path d="M8 10V7a4 4 0 018 0v3" stroke="#B6ADD8" stroke-width="1.6"/></svg>
                                                </div>
                                                <div class="card-figure"><?php echo mt_naira($total_savings); ?></div>
                                                <svg class="sparkline" viewBox="0 0 100 30"><polyline points="0,26 14,22 28,24 42,16 56,18 70,10 84,12 100,4" fill="none" stroke="url(#brandGrad)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </div>
                                            <div class="card" id="cardGroups">
                                                <div class="card-head"><span class="card-label">ACTIVE GROUPS</span></div>
                                                <div class="card-figure"><?php echo (int) $active_groups; ?></div>
                                                <div class="avatar-stack"><span>A</span><span>K</span><span>T</span><span>+2</span></div>
                                            </div>
                                            <div class="card" id="cardPayout">
                                                <div class="card-head"><span class="card-label">PAYOUT PROGRESS</span></div>
                                                <div class="payout-bar"><span class="payout-fill" id="payoutFill"></span></div>
                                                <div class="payout-pct"><?php echo (int) $payout_percent; ?>% to next payout</div>
                                            </div>
                                        </div>
                                        <h2 class="headline">Transparent. Secure.<br>Reliable.</h2>
                                    </section>

                                    <section class="scene scene-5" data-index="4">
                                        <div class="finale-ring-stage">
                                            <svg viewBox="0 0 200 200">
                                                <circle class="ring-track" cx="100" cy="100" r="86" stroke-width="3"/>
                                                <circle class="ring-progress" id="finaleRing" cx="100" cy="100" r="86" stroke-width="3"
                                                    stroke-dasharray="540" stroke-dashoffset="540"/>
                                            </svg>
                                            <div class="logo-mark">
                                                <svg class="logo-glyph" viewBox="0 0 64 64">
                                                    <circle cx="32" cy="32" r="27" fill="none" stroke="url(#brandGrad)" stroke-width="4"/>
                                                    <path d="M19 36 L32 22 L45 36" fill="none" stroke="url(#brandGrad)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span class="logo-word">Money<strong>Thrift</strong></span>
                                            </div>
                                        </div>
                                        <p class="finale-line">Start Your Savings<br>Journey Today.</p>
                                        <span class="cta-pill">Get Started <span class="arrow">&#8594;</span></span>
                                    </section>

                                    <div class="screen-glare"></div>
                                </div>
                            </div>
                        </div>

                        <div class="director-row">
                            <button class="play-pause" id="playPause" type="button" aria-label="Pause storyboard playback">
                                <svg id="ppIcon" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="3" width="6" height="18" rx="1.5"/><rect x="14" y="3" width="6" height="18" rx="1.5"/></svg>
                            </button>
                            <div class="scrubber" role="tablist" aria-label="Storyboard scenes">
                                <button class="tl-item current" data-index="0" type="button" role="tab" aria-selected="true">
                                    <span class="tl-track"><span class="tl-fill"></span></span>
                                    <!-- <span class="tl-code">SC.01</span><span class="tl-label">Problem</span> -->
                                </button>
                                <button class="tl-item" data-index="1" type="button" role="tab" aria-selected="false">
                                    <span class="tl-track"><span class="tl-fill"></span></span>
                                    <!-- <span class="tl-code">SC.02</span><span class="tl-label">Together</span> -->
                                </button>
                                <button class="tl-item" data-index="2" type="button" role="tab" aria-selected="false">
                                    <span class="tl-track"><span class="tl-fill"></span></span>
                                    <!-- <span class="tl-code">SC.03</span><span class="tl-label">Track</span> -->
                                </button>
                                <button class="tl-item" data-index="3" type="button" role="tab" aria-selected="false">
                                    <span class="tl-track"><span class="tl-fill"></span></span>
                                    <!-- <span class="tl-code">SC.04</span><span class="tl-label">Trust</span> -->
                                </button>
                                <button class="tl-item" data-index="4" type="button" role="tab" aria-selected="false">
                                    <span class="tl-track"><span class="tl-fill"></span></span>
                                    <!-- <span class="tl-code">SC.05</span><span class="tl-label">Start</span> -->
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- <section class="trust-bar">
          <span>Trusted Payments & Communications</span>
            <div class="logos">
                <img src="stripe.svg">
                <img src="paystack.svg">
                <img src="twilio.svg">
                <img src="infobip.svg">
            </div>
        </section> -->

        <section class="how-it-works">

            <div class="how-tabs">
                <!-- turn plan active -->
                <button class="tab">Plan</button>
                <button class="tab">Contribute</button>
                <button class="tab">Access</button>
            </div>

            <h2>Create a Savings Plan That Fits Your Goals</h2>

            <p class="section-text">
                Choose your savings target, contribution amount and duration.
                Build a plan that works around your lifestyle.
            </p>

            <div class="feature-container">

                <div class="feature-card">
                    <div class="icon">🎯</div>
                    <h3>Set Your Goal</h3>
                    <p>
                        Choose what you're saving for and create a plan
                        that matches your target amount.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="icon">📅</div>
                    <h3>Choose Duration</h3>
                    <p>
                        Decide how long your savings cycle should run.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="icon">⚡</div>
                    <h3>Start Instantly</h3>
                    <p>
                        Launch your savings plan in minutes and begin
                        building consistency.
                    </p>
                </div>

            </div>

        </section>


        <section class="why-choose-us">
            <div class="section-header">
                <h2 class="title">Why Choose Us</h2>
            </div>

            <div class="grid">
                <div class="item">
                    <div class="item-head">
                    <span class="number">01</span>
                    <span class="dash"></span>
                    <h3 class="item-title">Secure Savings</h3>
                    </div>
                    <p class="item-text">Your funds are protected with modern security measures, giving you peace of mind every step of the way.</p>
                </div>

                <div class="item">
                    <div class="item-head">
                    <span class="number">02</span>
                    <span class="dash"></span>
                    <h3 class="item-title">Community-Powered Thrift</h3>
                    </div>
                    <p class="item-text">Save alongside trusted members in a transparent and organized savings circle.</p>
                </div>

                <div class="item">
                    <div class="item-head">
                    <span class="number">03</span>
                    <span class="dash"></span>
                    <h3 class="item-title">Flexible Contribution Plans</h3>
                    </div>
                    <p class="item-text">Choose contribution amounts and schedules that match your financial goals.</p>
                </div>

                <div class="item">
                    <div class="item-head">
                    <span class="number">04</span>
                    <span class="dash"></span>
                    <h3 class="item-title">Transparent Tracking</h3>
                    </div>
                    <p class="item-text">Monitor your savings progress, payouts, and contributions in real time.</p>
                </div>

                <div class="item">
                    <div class="item-head">
                    <span class="number">05</span>
                    <span class="dash"></span>
                    <h3 class="item-title">Fast & Reliable Payouts</h3>
                    </div>
                    <p class="item-text">Receive your funds on schedule without unnecessary delays or hidden processes.</p>
                </div>

                <div class="item">
                    <div class="item-head">
                    <span class="number">06</span>
                    <span class="dash"></span>
                    <h3 class="item-title">Built for Financial Growth</h3>
                    </div>
                    <p class="item-text">Develop better saving habits while working toward your personal and business goals.</p>
                </div>
            </div>
      </section>

        <section class="testimonials-section" id="testimonials">
            <div class="testimonials-header">
                <span class="section-tag">USER REVIEWS</span>
                <h2>What Our <span>Members Say</span></h2>
            </div>

            <div class="testimonial-track-container">
                <div class="testimonial-track">

                        <!-- CARD 1 -->
                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial F 5.jpg" alt="Adaeze">
                            <span class="badge">Verified Member</span>
                        </div>

                        <div class="quote-icon">❝</div>

                        <p>
                            MoneyThrift helped me stay consistent with my savings goals.
                            I've saved more in six months than I did in the previous two years.
                        </p>

                        <div class="user-info">
                            <h4>Adaeze N.</h4>
                            <span>Business Owner • Lagos</span>
                        </div>
                    </article>

                    <!-- CARD 2 -->
                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial 2.jpg" alt="">
                            <span class="badge">Top Contributor</span>
                        </div>

                        <div class="quote-icon">❝</div>

                        <p>
                            The payout tracking is incredibly transparent. I always know
                            where I stand and when my turn arrives.
                        </p>

                        <div class="user-info">
                            <h4>Chinedu O.</h4>
                            <span>Software Engineer • Abuja</span>
                        </div>
                    </article>

                    <!-- CARD 3 -->
                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial 10.jpg" alt="">
                            <span class="badge">Verified Member</span>
                        </div>

                        <div class="quote-icon">❝</div>

                        <p>
                            The flexibility of the contribution plans makes saving stress-free.
                            I can contribute based on my income cycle.
                        </p>

                        <div class="user-info">
                            <h4>Fatima S.</h4>
                            <span>Fashion Entrepreneur • PH</span>
                        </div>
                    </article>

                    <!-- CARD 4 -->
                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial F 8.jpg" alt="">
                            <span class="badge">Trusted User</span>
                        </div>

                        <div class="quote-icon">❝</div>

                        <p>
                            The community accountability feature keeps me disciplined.
                            Missing contributions is almost impossible.
                        </p>

                        <div class="user-info">
                            <h4>Tolu A.</h4>
                            <span>Student • Ibadan</span>
                        </div>
                    </article>

                    <!-- CARD 5 -->
                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial 3.jpg" alt="">
                            <span class="badge">Verified Member</span>
                        </div>

                        <div class="quote-icon">❝</div>

                        <p>
                            I joined with doubts, but after my first cycle I became a
                            strong advocate. Everything worked exactly as promised.
                        </p>

                        <div class="user-info">
                            <h4>Michael E.</h4>
                            <span>Consultant • Enugu</span>
                        </div>
                    </article>

                    <!-- CARD 6 -->
                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial 12.jpg" alt="">
                            <span class="badge">Community Leader</span>
                        </div>

                        <div class="quote-icon">❝</div>

                        <p>
                            Managing group contributions has never been easier.
                            The dashboard gives me everything I need.
                        </p>

                        <div class="user-info">
                            <h4>Grace K.</h4>
                            <span>Community Organizer</span>
                        </div>
                    </article>

                    <!-- DUPLICATES FOR INFINITE LOOP -->

                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial 4.jpg" alt="">
                            <span class="badge">Verified Member</span>
                        </div>
                        <div class="quote-icon">❝</div>
                        <p>
                            MoneyThrift helped me stay consistent with my savings goals.
                        </p>
                        <div class="user-info">
                            <h4>Joshua N.</h4>
                            <span>Business Owner • Lagos</span>
                        </div>
                    </article>

                    <article class="testimonial-card">
                        <div class="card-top">
                            <img src="img\testimonial 11.jpg" alt="">
                            <span class="badge">Top Contributor</span>
                        </div>
                        <div class="quote-icon">❝</div>
                        <p>
                            The payout tracking is incredibly transparent.
                        </p>
                        <div class="user-info">
                            <h4>John O.</h4>
                            <span>Software Engineer • Abuja</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="FAQ">
            <div class="FAQ-header">
                <span class="section-tag">FREQUENTLY ASKED QUESTIONS</span>
                <h2>Have Questions? We've Got Answers.</h2>
            </div>
            <div class="FAQ-container">
                <div class="FAQ-item">
                    <h3>How do I join a savings circle?</h3>
                    <p>To join a savings circle, simply sign up on our platform, browse available circles, and request to join the one that fits your goals.</p>
                </div>
                <div class="FAQ-item">
                    <h3>What happens if I miss a contribution?</h3>
                    <p>If you miss a contribution, our system will notify you. Depending on the circle's rules, you may be able to make up for it or face penalties.</p>
                </div>
                <div class="FAQ-item">
                    <h3>Is my money safe with MoneyThrift?</h3>
                    <p>Yes, we use advanced security measures to protect your funds and personal information. Your savings are held in secure accounts.</p>
                </div>
                <div class="FAQ-item">
                    <h3>Can I create my own savings circle?</h3>
                    <p>Absolutely! You can create your own savings circle, set the rules, and invite trusted members to join.</p>
                </div>
                <div class="FAQ-item">
                    <h3>How do payouts work?</h3>
                    <p>Payouts are distributed according to the circle's schedule. Each member receives their payout in turn, and the process is transparent and trackable through our platform.</p>
                </div>
            </div>
        </section>
            
        <section class="cta-section">
            <div class="cta-container">
        
                <!-- Left column: heading, copy, buttons -->
                <div class="cta-content">
                    <h2 class="cta-heading">Save Smarter. Reach Your Financial Goals Faster.</h2>
            
                    <p class="cta-paragraph">
                    Build healthy saving habits with automated thrift plans, flexible contributions, and secure withdrawals—all in one trusted platform.
                    </p>
            
                    <div class="cta-buttons">
                    <a href="#" class="btn btn-primary">
                        Start Saving
                        <span class="btn-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="#" class="btn btn-secondary">Learn More</a>
                    </div>
                </div>
            
                <!-- Right column: hero illustration — allowed to overflow the card -->
                <div class="cta-image-wrapper">
                    <img
                    src="img/cta-img.png"
                    alt="MoneyThrift mobile app dashboard with floating savings and analytics cards"
                    class="cta-hero-image"
                    width="640"
                    height="640"
                    >
                </div>
            </div>
        </section>

        <footer class="footer">


                <div class="footer-top">

                    <!-- Left Side -->
                    <div class="footer-newsletter">

                        <div class="footer-logo">
                            <i class="fas fa-piggy-bank"></i>
                            <span>MoneyThrift</span>
                        </div>

                        <h2>Save Smarter. Grow Your Future.</h2>

                        <p>
                            Join thousands of users building better financial habits.
                            Subscribe to receive saving tips, platform updates and exclusive offers.
                        </p>

                        <form class="newsletter-form">

                            <input
                                type="email"
                                placeholder="Enter your email"
                                required
                            >

                            <button type="submit">
                                Subscribe
                            </button>

                        </form>

                        <small>
                            By subscribing you agree to our Privacy Policy and Terms.
                        </small>

                    </div>

                    <!-- Right Side -->
                    <div class="footer-links-wrapper">

                        <div>

                            <h4>Platform</h4>

                            <a href="#">Home</a>
                            <a href="#">How It Works</a>
                            <a href="#">Savings Plans</a>
                            <a href="#">Pricing</a>

                        </div>

                        <div>

                            <h4>Company</h4>

                            <a href="#">About</a>
                            <a href="#">Contact</a>
                            <a href="#">FAQs</a>
                            <a href="#">Support</a>

                        </div>

                        <div>

                            <h4>Follow Us</h4>

                            <a href="#"><i class="fab fa-facebook-f"></i> Facebook</a>

                            <a href="#"><i class="fab fa-instagram"></i> Instagram</a>

                            <a href="#"><i class="fab fa-twitter"></i> Twitter</a>

                            <a href="#"><i class="fab fa-linkedin-in"></i> LinkedIn</a>

                        </div>

                    </div>

                </div>

                <hr>

                <div class="footer-bottom">

                    <p>&copy; <?php echo date("Y"); ?> MoneyThrift. All rights reserved.</p>

                    <div class="footer-bottom-links">

                        <a href="#">Privacy Policy</a>

                        <a href="#">Terms of Service</a>

                        <a href="#">Cookies</a>

                    </div>

                </div>

            

        </footer>

    </body>
</html>
