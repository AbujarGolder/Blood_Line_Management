<?php
session_set_cookie_params(['path' => '/']);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>LifeSaver | Blood Donation Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
  <style>
    :root {
      --red: #b30000;
      --red-bright: #ff1a1a;
      --red-light: #fff0f0;
      --red-mid: #ff4d4d;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: #fff; color: #1a1a1a; overflow-x: hidden; }
    a { text-decoration: none; }

    /* NAVBAR */
    .navbar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      background: rgba(255,255,255,0.96);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(179,0,0,0.08);
      padding: 0 6%;
      display: flex; justify-content: space-between; align-items: center;
      height: 68px;
    }
    .logo { font-size: 20px; font-weight: 700; color: var(--red); display: flex; align-items: center; gap: 8px; letter-spacing: -0.3px; }
    .navbar nav { display: flex; align-items: center; gap: 8px; }
    .navbar nav a { color: #444; font-size: 14px; font-weight: 500; padding: 8px 16px; border-radius: 8px; transition: all 0.2s; }
    .navbar nav a:hover { color: var(--red); background: var(--red-light); }
    .nav-btn { background: var(--red) !important; color: white !important; padding: 9px 22px !important; border-radius: 8px !important; font-weight: 600 !important; transition: all 0.2s !important; }
    .nav-btn:hover { background: #900 !important; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(179,0,0,0.3) !important; }

    /* HERO */
    .hero { min-height: 100vh; background: #0d0000; display: flex; align-items: center; position: relative; overflow: hidden; padding: 100px 6% 60px; }
    .hero::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse 80% 60% at 60% 40%, rgba(179,0,0,0.45) 0%, transparent 70%); }
    .hero-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 60px; max-width: 1200px; margin: 0 auto; width: 100%; }
    .hero-tag { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); color: #ffaaaa; font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 30px; margin-bottom: 28px; letter-spacing: 0.08em; text-transform: uppercase; }
    .hero-tag span { width: 6px; height: 6px; background: #ff4444; border-radius: 50%; display: inline-block; animation: blink 1.4s ease-in-out infinite; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }
    .hero h1 { font-family: 'DM Serif Display', serif; font-size: clamp(42px, 5vw, 68px); line-height: 1.08; color: #fff; margin-bottom: 24px; letter-spacing: -1px; }
    .hero h1 em { color: #ff6666; font-style: normal; }
    .hero-sub { font-size: 16px; line-height: 1.7; color: rgba(255,255,255,0.6); margin-bottom: 40px; max-width: 440px; }
    .hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }
    .btn-hero-primary { background: var(--red); color: white; padding: 14px 30px; border-radius: 10px; font-weight: 600; font-size: 15px; transition: all 0.25s; border: 2px solid var(--red); display: inline-block; }
    .btn-hero-primary:hover { background: #900; border-color: #900; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(179,0,0,0.4); }
    .btn-hero-outline { background: transparent; color: white; padding: 14px 30px; border-radius: 10px; font-weight: 600; font-size: 15px; border: 2px solid rgba(255,255,255,0.25); transition: all 0.25s; display: inline-block; }
    .btn-hero-outline:hover { border-color: white; background: rgba(255,255,255,0.08); }

    /* Hero panel */
    .hero-panel { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 36px; backdrop-filter: blur(10px); }
    .hero-panel h3 { color: rgba(255,255,255,0.5); font-size: 11px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 24px; }
    .stat-row { display: flex; gap: 16px; margin-bottom: 16px; }
    .stat-box { flex: 1; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 20px 16px; text-align: center; }
    .stat-box .num { font-size: 28px; font-weight: 700; color: white; line-height: 1; }
    .stat-box .lbl { font-size: 11px; color: rgba(255,255,255,0.45); margin-top: 6px; }
    .blood-types { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 20px; }
    .btype { background: rgba(179,0,0,0.3); border: 1px solid rgba(255,100,100,0.25); color: #ffaaaa; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 8px; }

    /* SECTIONS */
    .sec { padding: 90px 6%; }
    .sec-label { font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--red); margin-bottom: 14px; }
    .sec-title { font-family: 'DM Serif Display', serif; font-size: clamp(28px, 3.5vw, 42px); color: #111; line-height: 1.2; margin-bottom: 16px; }
    .sec-sub { font-size: 15px; color: #666; line-height: 1.7; max-width: 520px; }
    .sec-header { margin-bottom: 56px; }
    .sec-header.centered { text-align: center; }
    .sec-header.centered .sec-sub { margin: 0 auto; }

    /* WHY */
    .why-sec { background: #fafafa; }
    .why-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .why-card { background: white; border-radius: 16px; padding: 32px 28px; border: 1px solid #f0f0f0; transition: all 0.3s; position: relative; overflow: hidden; }
    .why-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--red), var(--red-mid)); transform: scaleX(0); transform-origin: left; transition: transform 0.3s; }
    .why-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.07); }
    .why-card:hover::before { transform: scaleX(1); }
    .why-icon { font-size: 32px; margin-bottom: 18px; }
    .why-card h3 { font-size: 17px; font-weight: 600; margin-bottom: 10px; color: #111; }
    .why-card p { font-size: 14px; color: #666; line-height: 1.7; }

    /* ELIGIBILITY */
    .elig-sec { background: white; }
    .elig-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: start; }
    .elig-col { background: #fafafa; border-radius: 16px; padding: 32px; border: 1px solid #f0f0f0; }
    .elig-col h4 { font-size: 14px; font-weight: 700; color: var(--red); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 20px; }
    .elig-col ul { list-style: none; }
    .elig-col ul li { padding: 11px 0; border-bottom: 1px solid #efefef; font-size: 14px; color: #333; display: flex; align-items: center; gap: 10px; }
    .elig-col ul li:last-child { border-bottom: none; }
    .elig-col ul li::before { content: ''; width: 7px; height: 7px; background: var(--red); border-radius: 50%; flex-shrink: 0; }

    /* PROCESS */
    .process-sec { background: #0d0000; }
    .process-sec .sec-title { color: white; }
    .process-sec .sec-label { color: #ff6666; }
    .process-sec .sec-sub { color: rgba(255,255,255,0.5); }
    .steps { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; position: relative; }
    .steps::before { content: ''; position: absolute; top: 36px; left: 10%; right: 10%; height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12) 20%, rgba(255,255,255,0.12) 80%, transparent); }
    .step { text-align: center; position: relative; }
    .step-num { width: 72px; height: 72px; border-radius: 50%; background: rgba(179,0,0,0.25); border: 1px solid rgba(255,100,100,0.25); display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 700; color: #ff8888; margin: 0 auto 20px; }
    .step h4 { font-size: 15px; font-weight: 600; color: white; margin-bottom: 8px; }
    .step p { font-size: 13px; color: rgba(255,255,255,0.45); line-height: 1.6; }

    /* CTA */
    .cta-sec { background: linear-gradient(135deg, var(--red) 0%, #7a0000 100%); padding: 90px 6%; text-align: center; }
    .cta-sec h2 { font-family: 'DM Serif Display', serif; font-size: clamp(30px, 4vw, 50px); color: white; margin-bottom: 16px; }
    .cta-sec p { font-size: 16px; color: rgba(255,255,255,0.7); margin-bottom: 36px; }
    .cta-btn { display: inline-block; background: white; color: var(--red); padding: 15px 36px; border-radius: 10px; font-weight: 700; font-size: 16px; transition: all 0.25s; }
    .cta-btn:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(0,0,0,0.25); }

    /* FOOTER */
    .footer { background: #080000; padding: 50px 6% 30px; }
    .footer-top { display: flex; justify-content: space-between; align-items: center; padding-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 24px; }
    .footer-logo { font-size: 18px; font-weight: 700; color: white; }
    .footer-links { display: flex; gap: 24px; }
    .footer-links a { color: rgba(255,255,255,0.4); font-size: 13px; transition: color 0.2s; }
    .footer-links a:hover { color: white; }
    .footer-bottom { display: flex; justify-content: space-between; align-items: center; }
    .footer-copy { font-size: 12px; color: rgba(255,255,255,0.25); }

    /* RESPONSIVE */
    @media (max-width: 900px) {
      .hero-grid { grid-template-columns: 1fr; }
      .hero-panel { display: none; }
      .why-grid { grid-template-columns: 1fr; }
      .elig-grid { grid-template-columns: 1fr; }
      .steps { grid-template-columns: 1fr 1fr; }
      .steps::before { display: none; }
      .footer-top { flex-direction: column; gap: 20px; text-align: center; }
      .footer-bottom { flex-direction: column; gap: 10px; text-align: center; }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="logo">🩸 LifeSaver</div>
  <nav>
    <a href="index.php">Home</a>
    <?php if ($loggedIn): ?>
      <a href="pages/dashboard.php" class="nav-btn">Dashboard</a>
    <?php else: ?>
      <a href="pages/login.php">Login</a>
      <a href="pages/register.php" class="nav-btn">Register</a>
    <?php endif; ?>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-grid">
    <div class="hero-left">
      <div class="hero-tag"><span></span> Saving Lives Together</div>
      <h1>Donate Blood,<br><em>Save a Life</em><br>Today</h1>
      <p class="hero-sub">Every drop counts. Connect with verified donors in your area and help someone in their most critical moment.</p>
      <div class="hero-btns">
        <?php if ($loggedIn): ?>
          <a href="pages/dashboard.php" class="btn-hero-primary">Go to Dashboard</a>
        <?php else: ?>
          <a href="pages/register.php" class="btn-hero-primary">Become a Donor</a>
          <a href="pages/login.php" class="btn-hero-outline">Sign In</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="hero-right">
      <div class="hero-panel">
        <h3>Platform at a glance</h3>
        <div class="stat-row">
          <div class="stat-box"><div class="num">10K+</div><div class="lbl">Donors</div></div>
          <div class="stat-box"><div class="num">50K+</div><div class="lbl">Lives Saved</div></div>
        </div>
        <div class="stat-row">
          <div class="stat-box"><div class="num">500+</div><div class="lbl">Daily Requests</div></div>
          <div class="stat-box"><div class="num">64</div><div class="lbl">Districts</div></div>
        </div>
        <h3 style="margin-top:24px;">Blood groups supported</h3>
        <div class="blood-types">
          <span class="btype">A+</span><span class="btype">A-</span>
          <span class="btype">B+</span><span class="btype">B-</span>
          <span class="btype">O+</span><span class="btype">O-</span>
          <span class="btype">AB+</span><span class="btype">AB-</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WHY -->
<section class="sec why-sec">
  <div class="sec-header centered">
    <div class="sec-label">Why it matters</div>
    <h2 class="sec-title">Why Blood Donation Matters</h2>
    <p class="sec-sub">One act of kindness can create a ripple effect that saves multiple lives.</p>
  </div>
  <div class="why-grid">
    <div class="why-card">
      <div class="why-icon">🩸</div>
      <h3>Save Up to 3 Lives</h3>
      <p>A single donation can be separated into red cells, plasma, and platelets — each helping a different patient in need.</p>
    </div>
    <div class="why-card">
      <div class="why-icon">⚡</div>
      <h3>Emergency Ready</h3>
      <p>Our platform helps patients and hospitals instantly locate available donors during critical emergencies.</p>
    </div>
    <div class="why-card">
      <div class="why-icon">❤️</div>
      <h3>Safe & Verified</h3>
      <p>All donors are registered users. Blood donation under medical supervision is completely safe for donors.</p>
    </div>
  </div>
</section>

<!-- ELIGIBILITY -->
<section class="sec elig-sec">
  <div class="sec-header">
    <div class="sec-label">Eligibility</div>
    <h2 class="sec-title">Who Can Donate?</h2>
    <p class="sec-sub">Check these simple criteria before registering as a donor.</p>
  </div>
  <div class="elig-grid">
    <div class="elig-col">
      <h4>Basic Requirements</h4>
      <ul>
        <li>Age between 18 – 60 years</li>
        <li>Minimum weight 50 kg</li>
        <li>No serious medical conditions</li>
        <li>Feeling healthy on donation day</li>
      </ul>
    </div>
    <div class="elig-col">
      <h4>Additional Criteria</h4>
      <ul>
        <li>Must not have donated within last 3 months</li>
        <li>No recent surgeries or procedures</li>
        <li>No active infectious diseases</li>
        <li>Adequate sleep before donation</li>
      </ul>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="sec process-sec">
  <div class="sec-header centered">
    <div class="sec-label">How it works</div>
    <h2 class="sec-title">Blood Donation Process</h2>
    <p class="sec-sub">Four simple steps to become a life-saving hero.</p>
  </div>
  <div class="steps">
    <div class="step">
      <div class="step-num">1</div>
      <h4>Register</h4>
      <p>Create your donor profile with your blood group and location.</p>
    </div>
    <div class="step">
      <div class="step-num">2</div>
      <h4>Get Notified</h4>
      <p>Receive requests from patients needing your blood group.</p>
    </div>
    <div class="step">
      <div class="step-num">3</div>
      <h4>Donate Safely</h4>
      <p>Visit the nearest centre and donate under medical supervision.</p>
    </div>
    <div class="step">
      <div class="step-num">4</div>
      <h4>Save a Life</h4>
      <p>Your donation directly saves one or more lives in need.</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-sec">
  <h2>Ready to Become a Hero?</h2>
  <p>Join thousands of donors and make a real impact today.</p>
  <?php if ($loggedIn): ?>
    <a href="pages/dashboard.php" class="cta-btn">Go to Dashboard</a>
  <?php else: ?>
    <a href="pages/register.php" class="cta-btn">Register Now — It's Free</a>
  <?php endif; ?>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-top">
    <div class="footer-logo">🩸 LifeSaver</div>
    <div class="footer-links">
      <a href="index.php">Home</a>
      <a href="pages/login.php">Login</a>
      <a href="pages/register.php">Register</a>
      <a href="pages/search.php">Find Donor</a>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-copy">&copy; 2025 LifeSaver. All rights reserved.</div>
    <div class="footer-copy">Blood Donation Management System</div>
  </div>
</footer>

</body>
</html>