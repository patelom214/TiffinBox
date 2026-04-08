<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiffinBox – Smart Mess & Tiffin Subscription System</title>
    <meta name="description" content="Subscribe to healthy, home-style meals. Fresh food delivered to your doorstep every day.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --primary:#f97316; --bg:#0f172a; --bg2:#1e293b; --border:#334155; --text:#f1f5f9; --muted:#94a3b8; }
        body.light-mode { --primary:#f97316; --bg:#f8fafc; --bg2:#f1f5f9; --border:#cbd5e1; --text:#0f172a; --muted:#64748b; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:var(--bg); color:var(--text); overflow-x:hidden; transition: background 0.3s, color 0.3s; }

        /* NAV */
        nav { display:flex; align-items:center; justify-content:space-between; padding:18px 60px;
              border-bottom:1px solid rgba(51,65,85,.5); backdrop-filter:blur(12px);
              position:sticky; top:0; z-index:99; background:rgba(15,23,42,.85); transition: background 0.3s, border-color 0.3s; }
        body.light-mode nav { background:rgba(248,250,252,.85); border-bottom-color:rgba(203,213,225,.8); }
        .nav-logo { display:flex; align-items:center; gap:12px; text-decoration:none; }
        .nav-logo .icon { width:40px; height:40px; background:linear-gradient(135deg,#f97316,#fb923c);
            border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; }
        .nav-logo span { font-size:20px; font-weight:800; color:var(--text); }
        .nav-links { display:flex; align-items:center; gap:8px; }
        .nav-links a { padding:9px 20px; border-radius:9px; text-decoration:none; font-size:14px; font-weight:600; transition:all .2s; }
        .btn-outline { color:var(--muted); border:1px solid var(--border); }
        .btn-outline:hover { border-color:var(--primary); color:var(--primary); }
        .btn-filled { background:linear-gradient(135deg,#f97316,#fb923c); color:#fff; }
        .btn-filled:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(249,115,22,.4); }
        .theme-toggle { background:transparent; border:1px solid var(--border); color:var(--text); cursor:pointer; font-size:16px; width:38px; height:38px; display:flex; align-items:center; justify-content:center; border-radius:9px; transition:all .2s; }
        .theme-toggle:hover { border-color:var(--primary); color:var(--primary); transform:translateY(-1px); }

        /* HERO */
        .hero { min-height:92vh; display:flex; flex-direction:column; align-items:center;
                justify-content:center; text-align:center; padding:60px 20px;
                position:relative; overflow:hidden; }
        .hero-bg { position:absolute; inset:0; background:radial-gradient(ellipse at 50% 0%,rgba(249,115,22,.18) 0%,transparent 65%); }
        .hero-badge { display:inline-flex; align-items:center; gap:8px; background:rgba(249,115,22,.1);
            border:1px solid rgba(249,115,22,.3); border-radius:20px; padding:6px 16px;
            font-size:13px; font-weight:600; color:var(--primary); margin-bottom:24px; position:relative; }
        h1.hero-title { font-size:clamp(40px,5vw,72px); font-weight:900; line-height:1.1; max-width:800px;
            position:relative; margin-bottom:20px; }
        h1.hero-title span { background:linear-gradient(135deg,#f97316,#fb923c); -webkit-background-clip:text;
            -webkit-text-fill-color:transparent; }
        .hero-sub { font-size:18px; color:var(--muted); max-width:560px; line-height:1.7; margin-bottom:36px; position:relative; }
        .hero-cta { display:flex; gap:14px; flex-wrap:wrap; justify-content:center; position:relative; }
        .hero-cta a { padding:14px 32px; border-radius:12px; font-size:16px; font-weight:700;
            text-decoration:none; transition:all .2s; display:flex; align-items:center; gap:8px; }
        .cta-primary { background:linear-gradient(135deg,#f97316,#fb923c); color:#fff; }
        .cta-primary:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(249,115,22,.4); }
        .cta-secondary { border:1px solid var(--border); color:var(--text); }
        .cta-secondary:hover { border-color:var(--primary); color:var(--primary); }
        .hero-stats { display:flex; gap:40px; margin-top:56px; position:relative; }
        .hero-stat .val { font-size:28px; font-weight:800; color:var(--primary); }
        .hero-stat .lbl { font-size:12px; color:var(--muted); margin-top:4px; }

        /* FEATURES */
        section { padding:80px 60px; }
        .section-title { text-align:center; font-size:36px; font-weight:800; margin-bottom:10px; }
        .section-sub   { text-align:center; color:var(--muted); font-size:15px; margin-bottom:52px; }

        .features-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
        .feature-card { background:var(--bg2); border:1px solid var(--border); border-radius:18px;
            padding:28px; transition:all .3s; }
        .feature-card:hover { border-color:var(--primary); transform:translateY(-6px);
            box-shadow:0 12px 40px rgba(249,115,22,.15); }
        .feature-icon { width:52px; height:52px; border-radius:14px; display:flex; align-items:center;
            justify-content:center; font-size:22px; margin-bottom:18px; }
        .feature-card h3 { font-size:17px; font-weight:700; margin-bottom:10px; }
        .feature-card p  { font-size:13px; color:var(--muted); line-height:1.7; }

        /* PLANS */
        .plans-section { background:var(--bg2); }
        .plans-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
        .plan-card { background:var(--bg); border:1px solid var(--border); border-radius:18px;
            padding:28px; transition:all .3s; position:relative; }
        .plan-card.popular { border-color:#f97316; }
        .popular-tag { position:absolute; top:-12px; left:50%; transform:translateX(-50%);
            background:linear-gradient(135deg,#f97316,#fb923c); color:#fff; padding:4px 16px;
            border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
        .plan-type { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.1em;
            color:#f97316; margin-bottom:8px; }
        .plan-name { font-size:22px; font-weight:800; margin-bottom:6px; }
        .plan-price { font-size:36px; font-weight:800; color:#f97316; }
        .plan-price small { font-size:15px; color:var(--muted); font-weight:400; }
        .plan-features { list-style:none; margin:18px 0 24px; }
        .plan-features li { display:flex; align-items:center; gap:10px; font-size:13px; color:var(--muted); padding:5px 0; }
        .plan-features li i { color:#10b981; }
        .plan-btn { display:block; text-align:center; padding:12px; background:linear-gradient(135deg,#f97316,#fb923c);
            color:#fff; border-radius:10px; font-weight:700; text-decoration:none; transition:all .2s; }
        .plan-btn:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(249,115,22,.4); }

        /* FOOTER */
        footer { background:var(--bg2); border-top:1px solid var(--border);
            text-align:center; padding:28px; color:var(--muted); font-size:13px; }
        footer span { color:#f97316; }

        @media(max-width:768px){
            nav { padding:14px 20px; }
            section { padding:60px 20px; }
            .features-grid, .plans-grid { grid-template-columns:1fr; }
            .hero-stats { gap:24px; }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-logo">
        <div class="icon" style="background: transparent;">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
        </div>
        <span>TiffinBox</span>
    </a>
    <div class="nav-links">
        <button class="theme-toggle" id="themeToggle" title="Toggle theme">
            <i class="fas fa-moon"></i>
        </button>
        @auth
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn-filled" style="padding:9px 20px;border-radius:9px;font-size:14px;font-weight:600;text-decoration:none;background:linear-gradient(135deg,#f97316,#fb923c);color:#fff">Admin Panel</a>
            @else
            <a href="{{ route('user.dashboard') }}" class="btn-filled" style="padding:9px 20px;border-radius:9px;font-size:14px;font-weight:600;text-decoration:none;background:linear-gradient(135deg,#f97316,#fb923c);color:#fff">Dashboard</a>
            @endif
        @else
        <a href="{{ route('login') }}" class="btn-outline">Sign In</a>
        <a href="{{ route('register') }}" class="btn-filled">Get Started Free</a>
        @endauth
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-badge">🔥 Smart Tiffin Subscription System</div>
    <h1 class="hero-title">Fresh Meals, <span>Zero Stress</span><br>Every Single Day</h1>
    <p class="hero-sub">Subscribe to healthy, home-style meals with flexible weekly and monthly plans. Skip anytime, pause anytime.</p>
    <div class="hero-cta">
        <a href="{{ route('register') }}" class="cta-primary"><i class="fas fa-bolt"></i> Start Subscribing</a>
        <a href="{{ route('plans.index') }}" class="cta-secondary"><i class="fas fa-tags"></i> View Plans</a>
    </div>
    <div class="hero-stats">
        <div class="hero-stat"><div class="val">500+</div><div class="lbl">Happy Subscribers</div></div>
        <div class="hero-stat"><div class="val">50+</div><div class="lbl">Meal Options</div></div>
        <div class="hero-stat"><div class="val">99%</div><div class="lbl">On-time Delivery</div></div>
        <div class="hero-stat"><div class="val">4.9★</div><div class="lbl">User Rating</div></div>
    </div>
</section>

<!-- FEATURES -->
<section>
    <h2 class="section-title">Why Choose TiffinBox?</h2>
    <p class="section-sub">Everything you need for hassle-free daily meals</p>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon" style="background:rgba(249,115,22,.12);color:#f97316">🍽️</div>
            <h3>Flexible Meal Plans</h3>
            <p>Choose weekly or monthly plans. Mix veg & non-veg. Customize delivery timings to fit your schedule.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:rgba(16,185,129,.12);color:#10b981">⏭️</div>
            <h3>Skip & Pause Anytime</h3>
            <p>Going on a trip? Pause your subscription in one click. Skip individual meals without losing credit.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:rgba(14,165,233,.12);color:#0ea5e9">💳</div>
            <h3>Smart Wallet System</h3>
            <p>Top up your wallet and pay instantly. Track all transactions in real-time from your dashboard.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:rgba(139,92,246,.12);color:#8b5cf6">📅</div>
            <h3>Weekly Menu Planning</h3>
            <p>Know what's being delivered each day. Admin plans a fresh weekly menu keeping variety and nutrition in mind.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:rgba(245,158,11,.12);color:#f59e0b">🚚</div>
            <h3>Doorstep Delivery</h3>
            <p>Hot, freshly prepared meals delivered at your preferred time — morning, afternoon, or evening.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:rgba(239,68,68,.12);color:#ef4444">📊</div>
            <h3>Full Transparency</h3>
            <p>View complete payment history, subscription status, and reports. No hidden charges, ever.</p>
        </div>
    </div>
</section>

<!-- PLANS PREVIEW -->
<section class="plans-section">
    <h2 class="section-title">Simple, Honest Pricing</h2>
    <p class="section-sub">Plans that fit every budget and appetite</p>
    <div class="plans-grid">
        <div class="plan-card">
            <div class="plan-type">Weekly Plan</div>
            <div class="plan-name">Basic</div>
            <div class="plan-price">₹699<small>/7 days</small></div>
            <ul class="plan-features">
                <li><i class="fas fa-check"></i>1 meal per day</li>
                <li><i class="fas fa-check"></i>Pure veg meals</li>
                <li><i class="fas fa-check"></i>Skip anytime</li>
            </ul>
            <a href="{{ route('register') }}" class="plan-btn">Get Started</a>
        </div>
        <div class="plan-card popular">
            <div class="popular-tag">⭐ Most Popular</div>
            <div class="plan-type">Weekly Plan</div>
            <div class="plan-name">Standard</div>
            <div class="plan-price">₹999<small>/7 days</small></div>
            <ul class="plan-features">
                <li><i class="fas fa-check"></i>2 meals per day</li>
                <li><i class="fas fa-check"></i>Pure veg meals</li>
                <li><i class="fas fa-check"></i>Skip & Pause</li>
                <li><i class="fas fa-check"></i>Priority support</li>
            </ul>
            <a href="{{ route('register') }}" class="plan-btn">Get Started</a>
        </div>
        <div class="plan-card">
            <div class="plan-type">Monthly Plan</div>
            <div class="plan-name">Premium</div>
            <div class="plan-price">₹2999<small>/30 days</small></div>
            <ul class="plan-features">
                <li><i class="fas fa-check"></i>3 meals per day</li>
                <li><i class="fas fa-check"></i>Pure veg meals</li>
                <li><i class="fas fa-check"></i>Auto-renew</li>
                <li><i class="fas fa-check"></i>Free delivery</li>
                <li><i class="fas fa-check"></i>24/7 support</li>
            </ul>
            <a href="{{ route('register') }}" class="plan-btn">Get Started</a>
        </div>
    </div>
</section>

<footer>
    Built with ❤️ · <span>TiffinBox</span> — Smart Mess & Tiffin Subscription System &copy; {{ date('Y') }}
</footer>

<script>
    const themeToggle = document.getElementById('themeToggle');
    function initializeTheme() {
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const theme = savedTheme || (prefersDark ? 'dark' : 'dark');
        setTheme(theme);
    }
    function setTheme(theme) {
        if (theme === 'light') {
            document.body.classList.add('light-mode');
            themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            localStorage.setItem('theme', 'light');
        } else {
            document.body.classList.remove('light-mode');
            themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            localStorage.setItem('theme', 'dark');
        }
    }
    themeToggle.addEventListener('click', () => {
        const currentTheme = document.body.classList.contains('light-mode') ? 'light' : 'dark';
        setTheme(currentTheme === 'light' ? 'dark' : 'light');
    });
    initializeTheme();
</script>
</body>
</html>
