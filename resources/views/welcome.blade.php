<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex, nofollow">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:;">
    <title>SocialViralHub - Buy Instagram Followers, Likes & More</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; background: #0a0e27; color: white; }
        
        .animated-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%, #0d1b2a 100%); }
        .animated-bg::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 20% 80%, rgba(100, 108, 255, 0.3) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(0, 210, 255, 0.2) 0%, transparent 50%), radial-gradient(circle at 50% 50%, rgba(138, 43, 226, 0.15) 0%, transparent 70%); animation: gradientShift 15s ease-in-out infinite; }
        @keyframes gradientShift { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.8; transform: scale(1.1); } }

        nav { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 5%; position: relative; z-index: 100; }
        .logo { font-size: 1.8rem; font-weight: 800; background: linear-gradient(135deg, #00d2ff, #8a2be2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { color: white; text-decoration: none; font-weight: 500; transition: all 0.3s; }
        .nav-links a:hover { color: #00d2ff; }
        .btn { padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s; cursor: pointer; border: none; font-size: 1rem; }
        .btn-primary { background: linear-gradient(135deg, #00d2ff, #8a2be2); color: white; box-shadow: 0 4px 25px rgba(0, 210, 255, 0.3); }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 35px rgba(0, 210, 255, 0.5); }
        .btn-secondary { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.3); }
        .btn-secondary:hover { background: rgba(255,255,255,0.1); border-color: #00d2ff; }

        /* Hero Section with Phones */
        .hero { display: flex; align-items: center; justify-content: center; min-height: 95vh; padding: 2rem 5%; position: relative; }
        .hero-content { display: flex; align-items: center; justify-content: space-between; gap: 4rem; max-width: 1400px; width: 100%; position: relative; z-index: 2; }
        .hero-main { max-width: 550px; flex-shrink: 0; }
        .hero-main h1 { font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 1.5rem; line-height: 1.2; }
        .hero-main h1 span { background: linear-gradient(135deg, #00d2ff, #8a2be2, #ff0080); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero-main p { font-size: 1.1rem; color: rgba(255, 255, 255, 0.8); margin-bottom: 2.5rem; line-height: 1.8; }
        .hero-buttons { display: flex; gap: 1.5rem; flex-wrap: wrap; }

        /* Phone Animation */
        .hero-phones { display: flex; gap: 20px; justify-content: center; flex: 1; }
        .phone-demo { position: relative; width: 260px; height: 520px; perspective: 1000px; }
        .phone-3d { width: 100%; height: 100%; transform-style: preserve-3d; animation: phoneFloat 6s ease-in-out infinite; }
        .phone-demo:first-child .phone-3d { animation-delay: 0s; transform: rotateY(-15deg) rotateX(5deg); }
        .phone-demo:last-child .phone-3d { animation-delay: -3s; transform: rotateY(15deg) rotateX(5deg); margin-top: 40px; }
        @keyframes phoneFloat { 0%, 100% { transform: rotateY(-15deg) rotateX(5deg) translateY(0); } 50% { transform: rotateY(-10deg) rotateX(0deg) translateY(-20px); } }
        .phone-frame { width: 100%; height: 100%; background: #1a1a2e; border-radius: 40px; padding: 12px; box-shadow: 0 0 0 3px #2a2a4a, 0 20px 60px rgba(0, 0, 0, 0.5), 0 0 100px rgba(0, 210, 255, 0.1); position: relative; overflow: hidden; }
        .phone-screen { width: 100%; height: 100%; background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%, #0d1b2a 100%); border-radius: 30px; overflow: hidden; position: relative; }
        .phone-notch { position: absolute; top: 15px; left: 50%; transform: translateX(-50%); width: 80px; height: 25px; background: #1a1a2e; border-radius: 15px; z-index: 10; }
        .demo-content { height: 100%; overflow: hidden; position: relative; }
        .demo-slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; padding: 60px 15px 20px; display: flex; flex-direction: column; opacity: 0; transition: opacity 0.5s ease; }
        .demo-slide.active { opacity: 1; }
        .demo-slide h3 { color: white; font-size: 0.9rem; margin-bottom: 0.5rem; text-align: center; }
        .demo-slide p { color: rgba(255,255,255,0.6); font-size: 0.6rem; text-align: center; margin-bottom: 1rem; }
        .demo-btn { background: linear-gradient(135deg, #00d2ff, #8a2be2); color: white; border: none; padding: 8px 20px; border-radius: 20px; font-size: 0.7rem; cursor: pointer; margin: 0 auto 0.5rem; }
        .demo-form { background: rgba(255,255,255,0.1); padding: 10px; border-radius: 10px; }
        .demo-form input { width: 100%; padding: 8px; border: 1px solid rgba(255,255,255,0.2); border-radius: 5px; background: rgba(255,255,255,0.05); color: white; font-size: 0.65rem; margin-bottom: 8px; }
        .demo-card { background: rgba(255,255,255,0.05); border-radius: 10px; padding: 10px; margin-bottom: 8px; }
        .demo-card h4 { color: white; font-size: 0.75rem; margin-bottom: 5px; }
        .demo-card p { color: rgba(255,255,255,0.5); font-size: 0.6rem; }
        .demo-balance { background: linear-gradient(135deg, rgba(0,210,255,0.2), rgba(138,43,226,0.2)); border-radius: 10px; padding: 15px; text-align: center; margin-bottom: 10px; }
        .demo-balance span { color: #00d2ff; font-size: 1.2rem; font-weight: bold; }
        .demo-service { display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.05); padding: 8px; border-radius: 8px; margin-bottom: 5px; }
        .demo-service-icon { width: 30px; height: 30px; background: linear-gradient(135deg, #00d2ff, #8a2be2); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .demo-service-info h5 { color: white; font-size: 0.7rem; }
        .demo-service-info p { color: #00d2ff; font-size: 0.6rem; }
        .phone-nav { position: absolute; bottom: 0; left: 0; width: 100%; padding: 8px 15px; background: rgba(0,0,0,0.8); display: flex; justify-content: space-around; }
        .phone-nav span { font-size: 0.6rem; color: rgba(255,255,255,0.5); }
        .demo-progress { position: absolute; bottom: 25px; left: 50%; transform: translateX(-50%); display: flex; gap: 6px; z-index: 5; }
        .demo-dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,0.3); cursor: pointer; transition: all 0.3s; }
        .demo-dot.active { background: #00d2ff; width: 20px; border-radius: 4px; }

        /* Live Ticker */
        .delivery-ticker { background: rgba(0, 255, 136, 0.1); border: 1px solid rgba(0, 255, 136, 0.3); border-radius: 15px; padding: 1.5rem; margin: 2rem 0 0; max-width: 900px; }
        .delivery-ticker h3 { color: #00ff88; margin-bottom: 1rem; font-size: 1.1rem; }
        .ticker-content { display: flex; gap: 2rem; flex-wrap: wrap; justify-content: center; }
        .ticker-item { display: flex; align-items: center; gap: 0.5rem; color: rgba(255,255,255,0.8); font-size: 0.9rem; }
        .ticker-item .time { color: rgba(255,255,255,0.5); font-size: 0.8rem; }

        /* Section Styles */
        .section-padding { padding: 5rem 5%; position: relative; z-index: 2; }
        .section-title { text-align: center; margin-bottom: 3rem; }
        .section-title h2 { font-size: 2.5rem; color: white; margin-bottom: 1rem; }
        .section-title p { color: rgba(255,255,255,0.7); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }

        /* Stats */
        .stats { display: flex; justify-content: center; gap: 4rem; padding: 4rem 5%; flex-wrap: wrap; position: relative; z-index: 2; }
        .stat-item { text-align: center; }
        .stat-number { font-size: 3rem; font-weight: 800; background: linear-gradient(135deg, #00d2ff, #8a2be2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .stat-label { color: rgba(255, 255, 255, 0.7); font-size: 1rem; margin-top: 0.5rem; }

        /* Trust Section */
        .trust-section { padding: 3rem 5%; text-align: center; position: relative; z-index: 2; background: rgba(138, 43, 226, 0.1); }
        .trust-section h3 { color: white; margin-bottom: 1.5rem; font-size: 1.5rem; }
        .trust-logos { display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; opacity: 0.7; }
        .trust-logo { color: rgba(255,255,255,0.5); font-size: 1.2rem; font-weight: 600; }

        /* Services */
        .services { background: rgba(0,0,0,0.3); }
        .platform-tabs { display: flex; justify-content: center; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .platform-tab { padding: 1rem 2rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 30px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .platform-tab.active { background: linear-gradient(135deg, #00d2ff, #8a2be2); border-color: transparent; }
        .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; max-width: 1200px; margin: 0 auto; }
        .service-card { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 2rem; transition: all 0.3s; }
        .service-card:hover { transform: translateY(-5px); border-color: #00d2ff; }
        .service-card h3 { color: white; font-size: 1.3rem; margin-bottom: 0.5rem; }
        .service-card .price { color: #00d2ff; font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; }
        .service-card .price span { font-size: 0.9rem; color: rgba(255,255,255,0.6); font-weight: 400; }
        .service-card p { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 1rem; }
        .service-card .features { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem; }
        .service-card .feature-tag { background: rgba(0, 210, 255, 0.1); color: #00d2ff; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; }
        .service-card .btn { display: block; margin-top: 1rem; text-align: center; }

        /* Social Reach */
        .social-reach { background: linear-gradient(135deg, rgba(0, 210, 255, 0.05), rgba(138, 43, 226, 0.05)); }
        .reach-content { max-width: 1000px; margin: 0 auto; text-align: center; }
        .reach-content p { color: rgba(255,255,255,0.8); font-size: 1.15rem; line-height: 2; margin-bottom: 2rem; }
        .reach-content strong { color: #00d2ff; }
        .reach-highlight { background: rgba(255,255,255,0.05); border-radius: 20px; padding: 2rem; margin-top: 2rem; border: 1px solid rgba(0, 210, 255, 0.2); }
        .reach-highlight h3 { color: white; margin-bottom: 1rem; }
        .reach-highlight p { color: rgba(255,255,255,0.7); margin-bottom: 0; }

        /* Why Choose Us */
        .why-us-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .why-us-card { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 2rem; text-align: center; }
        .why-us-card .icon { font-size: 3rem; margin-bottom: 1rem; }
        .why-us-card h3 { color: white; margin-bottom: 1rem; }
        .why-us-card p { color: rgba(255,255,255,0.7); line-height: 1.7; }

        /* Features */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .feature-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 2.5rem; text-align: center; transition: all 0.4s; }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0, 210, 255, 0.2); }
        .feature-icon { width: 80px; height: 80px; background: linear-gradient(135deg, rgba(0, 210, 255, 0.2), rgba(138, 43, 226, 0.2)); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem; }
        .feature-card h3 { color: white; font-size: 1.4rem; margin-bottom: 1rem; }
        .feature-card p { color: rgba(255, 255, 255, 0.7); line-height: 1.7; }

        /* CTA */
        .cta-section { background: linear-gradient(135deg, rgba(0, 210, 255, 0.1), rgba(138, 43, 226, 0.1)); text-align: center; }
        .cta-section h2 { font-size: 2.5rem; color: white; margin-bottom: 1rem; }
        .cta-section p { color: rgba(255,255,255,0.7); margin-bottom: 2rem; font-size: 1.1rem; }

        /* FAQ */
        .faq-container { max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }
        .faq-item { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 15px; overflow: hidden; }
        .faq-question { padding: 1.5rem; cursor: pointer; display: flex; justify-content: space-between; align-items: center; color: white; font-weight: 600; }
        .faq-answer { padding: 0 1.5rem; max-height: 0; overflow: hidden; transition: all 0.3s; }
        .faq-answer p { color: rgba(255,255,255,0.7); padding-bottom: 1.5rem; }
        .faq-item.active .faq-answer { max-height: 200px; }

        /* Footer */
        footer { background: rgba(0,0,0,0.5); padding: 3rem 5% 2rem; text-align: center; position: relative; z-index: 2; border-top: 1px solid rgba(255,255,255,0.1); }
        .footer-links { display: flex; justify-content: center; gap: 2rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .footer-links a { color: rgba(255,255,255,0.6); text-decoration: none; }
        .footer-links a:hover { color: #00d2ff; }
        .footer-bottom { color: rgba(255,255,255,0.5); font-size: 0.9rem; }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero-content { flex-direction: column; gap: 2rem; }
            .hero-main { text-align: center; }
            .hero-phones { width: 100%; }
            .phone-demo { width: 200px; height: 400px; }
            .nav-links { display: none; }
            .stats { gap: 2rem; }
            .stat-number { font-size: 2rem; }
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>

    <nav>
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('logo.svg') }}" alt="SocialViralHub" style="height: 40px;">
        </a>
        <div class="nav-links">
            <a href="#services">Services</a>
            <a href="#why-us">Why Us</a>
            <a href="#features">Features</a>
            <a href="#faq">FAQ</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
        </div>
    </nav>

    <!-- Hero Section with Phones -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-main">
                <h1>Boost Your <span>Social Media</span> Presence</h1>
                <p>Get real followers, likes, views, and comments for Instagram, TikTok, Facebook & more. Trusted by 10,000+ users worldwide with billions of interactions delivered.</p>
                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                    <a href="#services" class="btn btn-secondary">View Services</a>
                </div>
            </div>
            
            <div class="hero-phones">
                <!-- Phone 1 -->
                <div class="phone-demo">
                    <div class="phone-3d">
                        <div class="phone-frame">
                            <div class="phone-notch"></div>
                            <div class="phone-screen">
                                <div class="demo-content">
                                    <div class="demo-slide active" data-slide="0">
                                        <h3>👋 Welcome to SocialViralHub</h3>
                                        <p>Boost your presence</p>
                                        <button class="demo-btn">Get Started →</button>
                                        <div class="demo-card">
                                            <h4>👍 Likes & Followers</h4>
                                            <p>Grow your audience</p>
                                        </div>
                                    </div>
                                    <div class="demo-slide" data-slide="1">
                                        <h3>📝 Create Account</h3>
                                        <p>Join thousands</p>
                                        <div class="demo-form">
                                            <input type="text" placeholder="Name" value="John">
                                            <input type="email" placeholder="Email" value="john@mail.com">
                                            <button class="demo-btn">Sign Up</button>
                                        </div>
                                    </div>
                                    <div class="demo-slide" data-slide="2">
                                        <h3>🏠 Dashboard</h3>
                                        <div class="demo-balance">
                                            <p>Balance</p>
                                            <span>$150.00</span>
                                        </div>
                                        <div class="demo-card">
                                            <h4>📦 5 Orders</h4>
                                            <p>2 completed</p>
                                        </div>
                                        <div class="demo-card">
                                            <h4>🎁 3 Referrals</h4>
                                            <p>$15.00 earned</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="phone-nav"><span>🏠</span><span>🚀</span><span>💰</span><span>👤</span></div>
                                <div class="demo-progress">
                                    <div class="demo-dot active" onclick="showSlide(0)"></div>
                                    <div class="demo-dot" onclick="showSlide(1)"></div>
                                    <div class="demo-dot" onclick="showSlide(2)"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Phone 2 -->
                <div class="phone-demo">
                    <div class="phone-3d">
                        <div class="phone-frame">
                            <div class="phone-notch"></div>
                            <div class="phone-screen">
                                <div class="demo-content">
                                    <div class="demo-slide active" data-slide="0">
                                        <h3>🚀 Our Services</h3>
                                        <div class="demo-service">
                                            <div class="demo-service-icon">👍</div>
                                            <div class="demo-service-info"><h5>Instagram Likes</h5><p>$0.02 each</p></div>
                                        </div>
                                        <div class="demo-service">
                                            <div class="demo-service-icon">👥</div>
                                            <div class="demo-service-info"><h5>Followers</h5><p>$0.03 each</p></div>
                                        </div>
                                        <div class="demo-service">
                                            <div class="demo-service-icon">✅</div>
                                            <div class="demo-service-info"><h5>Bluetick</h5><p>$107.00</p></div>
                                        </div>
                                        <button class="demo-btn">Order Now</button>
                                    </div>
                                    <div class="demo-slide" data-slide="1">
                                        <h3>💰 Add Funds</h3>
                                        <div class="demo-form">
                                            <input type="number" placeholder="Amount" value="100">
                                            <button class="demo-btn">Proceed</button>
                                        </div>
                                    </div>
                                    <div class="demo-slide" data-slide="2">
                                        <h3>🎉 Success!</h3>
                                        <div style="text-align: center; padding: 10px;">
                                            <div style="font-size: 2.5rem;">✅</div>
                                            <div class="demo-balance"><p>Remaining</p><span>$50.00</span></div>
                                            <div class="demo-card"><h4>Order #12345</h4><p>1000 Likes</p><p style="color: #00ff6b;">Processing</p></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="phone-nav"><span>🏠</span><span>🚀</span><span>📧</span><span>💰</span></div>
                                <div class="demo-progress">
                                    <div class="demo-dot active" onclick="showSlide2(0)"></div>
                                    <div class="demo-dot" onclick="showSlide2(1)"></div>
                                    <div class="demo-dot" onclick="showSlide2(2)"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Ticker -->
    <div class="delivery-ticker" style="max-width: 900px; margin: 0 auto 3rem;">
        <h3>🔥 Orders Delivered Just Now</h3>
        <div class="ticker-content">
            <div class="ticker-item">👍 <span>1000 likes delivered</span> <span class="time">2 mins ago</span></div>
            <div class="ticker-item">👁️ <span>500 views delivered</span> <span class="time">6 mins ago</span></div>
            <div class="ticker-item">👥 <span>2000 followers delivered</span> <span class="time">42 mins ago</span></div>
            <div class="ticker-item">👥 <span>5000 followers delivered</span> <span class="time">29 mins ago</span></div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats">
        <div class="stat-item"><div class="stat-number">10K+</div><div class="stat-label">Active Users</div></div>
        <div class="stat-item"><div class="stat-number">5M+</div><div class="stat-label">Likes Delivered</div></div>
        <div class="stat-item"><div class="stat-number">1M+</div><div class="stat-label">Followers Gained</div></div>
        <div class="stat-item"><div class="stat-number">500+</div><div class="stat-label">Verified Accounts</div></div>
    </div>

    <!-- Trust Section -->
    <div class="trust-section">
        <h3>As Seen In</h3>
        <div class="trust-logos">
            <span class="trust-logo">Men's Journal</span>
            <span class="trust-logo">US Weekly</span>
            <span class="trust-logo">303 Magazine</span>
            <span class="trust-logo">TechCrunch</span>
            <span class="trust-logo">Forbes</span>
        </div>
    </div>

    <!-- Services Section -->
    <section class="section-padding services" id="services">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Amplify your social media impact with our comprehensive services</p>
        </div>

        <div class="platform-tabs">
            <div class="platform-tab active" onclick="showPlatform('instagram')">📸 Instagram</div>
            <div class="platform-tab" onclick="showPlatform('tiktok')">🎵 TikTok</div>
            <div class="platform-tab" onclick="showPlatform('facebook')">📘 Facebook</div>
            <div class="platform-tab" onclick="showPlatform('youtube')">▶️ YouTube</div>
            <div class="platform-tab" onclick="showPlatform('twitter')">𝕏 Twitter</div>
            <div class="platform-tab" onclick="showPlatform('telegram')">✈️ Telegram</div>
            <div class="platform-tab" onclick="showPlatform('linkedin')">💼 LinkedIn</div>
            <div class="platform-tab" onclick="showPlatform('discord')">🎮 Discord</div>
        </div>

<!-- Instagram Services -->
        <div class="services-grid" id="instagram-services">
            <div class="service-card">
                <h3>📸 Instagram Followers</h3>
                <div class="price">$0.48 <span>/ follower</span></div>
                <p>100% legitimate followers that keep your account safe</p>
                <div class="features"><span class="feature-tag">Real Followers</span><span class="feature-tag">Instant Delivery</span><span class="feature-tag">Secure</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>👍 Instagram Likes</h3>
                <div class="price">$0.20 <span>/ like</span></div>
                <p>High-quality likes that boost your engagement</p>
                <div class="features"><span class="feature-tag">Real Likes</span><span class="feature-tag">Fast Delivery</span><span class="feature-tag">Non-Drop</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>👁️ Instagram Views</h3>
                <div class="price">$0.20 <span>/ view</span></div>
                <p>Get more views and reach the explore page</p>
                <div class="features"><span class="feature-tag">HD Views</span><span class="feature-tag">Instant Start</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>💬 Instagram Comments</h3>
                <div class="price">$0.30 <span>/ comment</span></div>
                <p>Unique, AI-generated comments for your posts</p>
                <div class="features"><span class="feature-tag">Custom Comments</span><span class="feature-tag">Real Users</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>📱 Instagram Story Views</h3>
                <div class="price">$0.15 <span>/ view</span></div>
                <p>Get views on your Instagram stories</p>
                <div class="features"><span class="feature-tag">Instant</span><span class="feature-tag">Real Views</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>🎬 Instagram Reel Views</h3>
                <div class="price">$0.18 <span>/ view</span></div>
                <p>Get views on your Instagram Reels</p>
                <div class="features"><span class="feature-tag">Viral Reach</span><span class="feature-tag">Fast Delivery</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>🔖 Instagram Saves</h3>
                <div class="price">$0.25 <span>/ save</span></div>
                <p>Get saves on your Instagram posts</p>
                <div class="features"><span class="feature-tag">High Value</span><span class="feature-tag">Real Users</span></div>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
            <div class="service-card">
                <h3>✅ Bluetick Verification</h3>
                <div class="price">$150.00 <span>/ verification</span></div>
                <p>Get verified bluetick badges for your account</p>
                <div class="features"><span class="feature-tag">Official Badge</span><span class="feature-tag">Instagram & Facebook</span><span class="feature-tag" style="background: rgba(255,165,0,0.2); color: #ffa500;">Manual Process</span></div>
                <p style="font-size: 0.8rem; color: rgba(255,255,255,0.5); margin-top: 0.5rem;">⏱️ Processing: 1-3 weeks (requires media coverage)</p>
                <a href="{{ route('register') }}" class="btn btn-primary">Order Now</a>
            </div>
        </div>

        <!-- TikTok Services -->
        <div class="services-grid" id="tiktok-services" style="display: none;">
            <div class="service-card"><h3>🎵 TikTok Followers</h3><div class="price">$1.38 <span>/ follower</span></div><p>Grow your TikTok following with real users</p><div class="features"><span class="feature-tag">Real Followers</span><span class="feature-tag">Instant Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>❤️ TikTok Likes</h3><div class="price">$0.26 <span>/ like</span></div><p>Get more likes and boost your videos</p><div class="features"><span class="feature-tag">Real Likes</span><span class="feature-tag">Fast Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👁️ TikTok Views</h3><div class="price">$0.30 <span>/ view</span></div><p>Increase your views and go viral</p><div class="features"><span class="feature-tag">High Retention</span><span class="feature-tag">Algorithm Boost</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>💬 TikTok Comments</h3><div class="price">$3.74 <span>/ comment</span></div><p>Get comments on your TikTok videos</p><div class="features"><span class="feature-tag">Real Comments</span><span class="feature-tag">Engagement</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>🔄 TikTok Shares</h3><div class="price">$0.50 <span>/ share</span></div><p>Get shares to boost your content reach</p><div class="features"><span class="feature-tag">Viral Growth</span><span class="feature-tag">Real Shares</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>

        <!-- Facebook Services -->
        <div class="services-grid" id="facebook-services" style="display: none;">
            <div class="service-card"><h3>📘 Facebook Followers</h3><div class="price">$0.40 <span>/ follower</span></div><p>Get more followers for your page or profile</p><div class="features"><span class="feature-tag">Real Followers</span><span class="feature-tag">Instant Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👍 Facebook Likes</h3><div class="price">$3.70 <span>/ like</span></div><p>Boost your Facebook posts with real likes</p><div class="features"><span class="feature-tag">Real Likes</span><span class="feature-tag">Fast Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>📘 Facebook Page Likes</h3><div class="price">$2.70 <span>/ like</span></div><p>Get likes for your Facebook Page</p><div class="features"><span class="feature-tag">Page Growth</span><span class="feature-tag">Instant</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👥 Facebook Group Members</h3><div class="price">$2.50 <span>/ member</span></div><p>Get members for your Facebook group</p><div class="features"><span class="feature-tag">Real Members</span><span class="feature-tag">Active</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>📹 Facebook Video Views</h3><div class="price">$1.00 <span>/ view</span></div><p>Get views on your Facebook videos</p><div class="features"><span class="feature-tag">High Retention</span><span class="feature-tag">Instant</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>

        <!-- YouTube Services -->
        <div class="services-grid" id="youtube-services" style="display: none;">
            <div class="service-card"><h3>▶️ YouTube Subscribers</h3><div class="price">$0.20 <span>/ subscriber</span></div><p>Grow your YouTube channel subscribers</p><div class="features"><span class="feature-tag">Real Subscribers</span><span class="feature-tag">Monetization Ready</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👍 YouTube Likes</h3><div class="price">$0.60 <span>/ like</span></div><p>Get more likes on your videos</p><div class="features"><span class="feature-tag">Real Likes</span><span class="feature-tag">Fast Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👁️ YouTube Views</h3><div class="price">$1.62 <span>/ view</span></div><p>Increase your YouTube video views</p><div class="features"><span class="feature-tag">High Retention</span><span class="feature-tag">Watch Time Boost</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>💬 YouTube Comments</h3><div class="price">$3.50 <span>/ comment</span></div><p>Get comments on your YouTube videos</p><div class="features"><span class="feature-tag">Real Comments</span><span class="feature-tag">Engagement</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>🔴 YouTube Live Viewers</h3><div class="price">$3.00 <span>/ viewer</span></div><p>Get viewers for your live streams</p><div class="features"><span class="feature-tag">Real Viewers</span><span class="feature-tag">Interactive</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>

        <!-- Twitter/X Services -->
        <div class="services-grid" id="twitter-services" style="display: none;">
            <div class="service-card"><h3>𝕏 Twitter Followers</h3><div class="price">$4.32 <span>/ follower</span></div><p>Grow your Twitter/X following</p><div class="features"><span class="feature-tag">Real Followers</span><span class="feature-tag">Instant Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>❤️ Twitter Likes</h3><div class="price">$4.32 <span>/ like</span></div><p>Get likes on your tweets</p><div class="features"><span class="feature-tag">Real Likes</span><span class="feature-tag">Fast Delivery</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>🔁 Twitter Retweets</h3><div class="price">$4.50 <span>/ retweet</span></div><p>Get retweets to amplify your reach</p><div class="features"><span class="feature-tag">Viral Growth</span><span class="feature-tag">Real Retweets</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👁️ Twitter Views</h3><div class="price">$0.078 <span>/ view</span></div><p>Get more views on your tweets</p><div class="features"><span class="feature-tag">Impression Boost</span><span class="feature-tag">Algorithm</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>

<!-- Telegram Services -->
        <div class="services-grid" id="telegram-services" style="display: none;">
            <div class="service-card"><h3>✈️ Telegram Subscribers</h3><div class="price">$8.64 <span>/ subscriber</span></div><p>Get real subscribers for your Telegram channel</p><div class="features"><span class="feature-tag">Real Subscribers</span><span class="feature-tag">Instant Delivery</span><span class="feature-tag">Non-Drop</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👥 Telegram Group Members</h3><div class="price">$8.64 <span>/ member</span></div><p>Get members for your Telegram group</p><div class="features"><span class="feature-tag">Real Members</span><span class="feature-tag">Active</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👁️ Telegram Post Views</h3><div class="price">$0.99 <span>/ view</span></div><p>Get views on your Telegram posts</p><div class="features"><span class="feature-tag">High Views</span><span class="feature-tag">Instant</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👍 Telegram Reactions</h3><div class="price">$0.99 <span>/ reaction</span></div><p>Get reactions on your posts</p><div class="features"><span class="feature-tag">Multiple Reactions</span><span class="feature-tag">Real Users</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>

        <!-- LinkedIn Services -->
        <div class="services-grid" id="linkedin-services" style="display: none;">
            <div class="service-card"><h3>💼 LinkedIn Followers</h3><div class="price">$1.58 <span>/ follower</span></div><p>Get followers for your profile/page</p><div class="features"><span class="feature-tag">Professional</span><span class="feature-tag">Real Users</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>🤝 LinkedIn Connections</h3><div class="price">$3.00 <span>/ connection</span></div><p>Get connections on your profile</p><div class="features"><span class="feature-tag">Targeted</span><span class="feature-tag">Real Users</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👍 LinkedIn Post Likes</h3><div class="price">$2.00 <span>/ like</span></div><p>Get likes on your LinkedIn posts</p><div class="features"><span class="feature-tag">Professional</span><span class="feature-tag">Engagement</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>💬 LinkedIn Comments</h3><div class="price">$4.00 <span>/ comment</span></div><p>Get comments on your posts</p><div class="features"><span class="feature-tag">Quality Comments</span><span class="feature-tag">Real Users</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>

        <!-- Discord Services -->
        <div class="services-grid" id="discord-services" style="display: none;">
            <div class="service-card"><h3>🎮 Discord Server Members</h3><div class="price">$5.68 <span>/ member</span></div><p>Get members for your Discord server</p><div class="features"><span class="feature-tag">Active Members</span><span class="feature-tag">Real Users</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
            <div class="service-card"><h3>👤 Discord Friend Requests</h3><div class="price">$6.00 <span>/ request</span></div><p>Get friend requests for your account</p><div class="features"><span class="feature-tag">Real Users</span><span class="feature-tag">Profile Boost</span></div><a href="{{ route('register') }}" class="btn btn-primary">Order Now</a></div>
        </div>
    </section>

    <!-- Social Reach & Exposure -->
    <section class="section-padding social-reach">
        <div class="section-title">
            <h2>Social Reach & Exposure</h2>
        </div>
        <div class="reach-content">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <div style="background: rgba(255,255,255,0.1); border-radius: 20px; padding: 10px; border: 1px solid rgba(0,210,255,0.3);">
                    <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=400&h=250&fit=crop" alt="Social Media Growth" style="width: 100%; height: 250px; object-fit: cover; border-radius: 15px;">
                </div>
                <div style="background: rgba(255,255,255,0.1); border-radius: 20px; padding: 10px; border: 1px solid rgba(138,43,226,0.3);">
                    <img src="https://images.unsplash.com/photo-1611162616475-46b635cb6868?w=400&h=250&fit=crop" alt="Engagement Boost" style="width: 100%; height: 250px; object-fit: cover; border-radius: 15px;">
                </div>
            </div>
            <p>With <strong>Instagram and TikTok dominating global social media</strong>, gaining visibility and meaningful engagement for your content has never been more important. This drives greater engagement on your Instagram and TikTok pages, helping you become more popular, influential, and recognized across the platforms.</p>
            <p>SocialViralHub makes it possible! With our Instagram and TikTok engagement packages, you'll see <strong>instant results, guaranteed account safety, and rapid, organic growth</strong> across your profile, pages, and posts.</p>
            <div class="reach-highlight">
                <h3>🚀 Accelerated Profile Growth</h3>
                <p>Our IG or TikTok engagement packages arrive immediately, your account stays safe, and you see fast organic growth for your profile, pages, and posts!</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section-padding" id="why-us">
        <div class="section-title">
            <h2>Why Choose SocialViralHub?</h2>
            <p>We combine quality, safety, and results to ensure you feel confident using our services</p>
        </div>
        <div class="why-us-grid">
            <div class="why-us-card"><div class="icon">🛡️</div><h3>Account Safety</h3><p>Your account security is our top priority. We use industry-leading safety precautions to keep your account safe.</p></div>
            <div class="why-us-card"><div class="icon">⚡</div><h3>Instant Delivery</h3><p>Most orders start processing within minutes. Get fast results with our quick delivery system.</p></div>
            <div class="why-us-card"><div class="icon">🎯</div><h3>Real Engagement</h3><p>All followers, likes, views and comments come from genuine, high-quality active users.</p></div>
            <div class="why-us-card"><div class="icon">💰</div><h3>Best Prices</h3><p>We offer the most competitive prices in the market with no hidden fees or surprises.</p></div>
            <div class="why-us-card"><div class="icon">🎧</div><h3>24/7 Support</h3><p>Our customer support team is available around the clock to assist you with any questions.</p></div>
            <div class="why-us-card"><div class="icon">🔄</div><h3>Refill Guarantee</h3><p>We offer automatic refills for partial deliveries to ensure you get full value for your money.</p></div>
        </div>
    </section>

    <!-- World-Class Services -->
    <section class="section-padding" style="background: rgba(0,0,0,0.3);">
        <div class="section-title">
            <h2>World-Class Services</h2>
            <p>For over a decade, we've been the leading provider of high-quality, real followers, likes, and video views</p>
        </div>
        <div class="reach-content">
            <p>Recognized as a <strong>top-ranked growth service</strong>, we've also been featured in trusted publications such as <strong>Men's Journal, US Weekly, and 303 Magazine</strong>. When TikTok was first open for American and European signups, we added TikTok services to our menu almost immediately and rapidly became the highest-rated TikTok provider as well.</p>
            <div class="reach-highlight">
                <h3>Your Reliable Social Media Growth Team</h3>
                <p>Since we began operations, we've delivered billions of Instagram interactions and hundreds of thousands of TikTok ones. Many big-name influencers, and large and small businesses, make up a large portion of our repeat client base.</p>
                <p style="margin-top: 1rem;">They all trust SocialViralHub because we deliver the <strong>best results available</strong> from any social media service provider. That's all thanks to our expert and experienced staff, who understand the fastest and most effective ways to generate real engagement.</p>
            </div>
        </div>
    </section>

    <!-- Our Commitment / Guarantees -->
    <section class="section-padding" id="features">
        <div class="section-title">
            <h2>Our Commitment</h2>
            <p>We take pride in delivering exceptional quality, unmatched security, and outstanding customer service</p>
        </div>
        <div class="features-grid">
            <div class="feature-card"><div class="feature-icon">📧</div><h3>Bulk Email Campaigns</h3><p>Create and send professional email campaigns with beautiful templates to your subscriber list.</p></div>
            <div class="feature-card"><div class="feature-icon">💬</div><h3>WhatsApp Marketing</h3><p>Send bulk WhatsApp messages to your customers with our easy-to-use campaign tools.</p></div>
            <div class="feature-card"><div class="feature-icon">💰</div><h3>Secure Payments</h3><p>Deposit funds via cryptocurrency (TrustWallet). All deposits are admin-approved for security.</p></div>
            <div class="feature-card"><div class="feature-icon">🎁</div><h3>Referral Program</h3><p>Earn bonus funds by referring friends. Get rewarded for every successful referral.</p></div>
            <div class="feature-card"><div class="feature-icon">📊</div><h3>Real-time Analytics</h3><p>Track your orders, deliveries, and account growth with our comprehensive dashboard.</p></div>
<div class="feature-card"><div class="feature-icon">✅</div><h3>Verified Badges</h3><p>Get official bluetick verification badges for Instagram and Facebook accounts.</p></div>
        </div>
    </section>

<!-- Virtual Numbers Section -->
    <section class="section-padding" style="background: linear-gradient(135deg, rgba(0, 210, 255, 0.05), rgba(138, 43, 226, 0.05));">
        <div class="section-title">
            <h2>📱 Virtual Phone Numbers</h2>
            <p>Get instant virtual numbers for SMS verification - WhatsApp, Telegram, Google, Instagram & more</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; max-width: 1100px; margin: 0 auto;">
            <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(0,210,255,0.3); border-radius: 20px; padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💬</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">WhatsApp</h3>
                <p style="color: #00d2ff; font-weight: 700; font-size: 1.4rem;">$3.00</p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 0.5rem;">OTP in seconds</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">✈️</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Telegram</h3>
                <p style="color: #00d2ff; font-weight: 700; font-size: 1.4rem;">$3.00</p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 0.5rem;">OTP in seconds</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📸</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Instagram</h3>
                <p style="color: #00d2ff; font-weight: 700; font-size: 1.4rem;">$4.00</p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 0.5rem;">OTP in seconds</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📧</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Google</h3>
                <p style="color: #00d2ff; font-weight: 700; font-size: 1.4rem;">$3.00</p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 0.5rem;">OTP in seconds</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📘</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">Facebook</h3>
                <p style="color: #00d2ff; font-weight: 700; font-size: 1.4rem;">$4.00</p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 0.5rem;">OTP in seconds</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 2rem; text-align: center;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔐</div>
                <h3 style="color: white; margin-bottom: 0.5rem;">OpenAI</h3>
                <p style="color: #00d2ff; font-weight: 700; font-size: 1.4rem;">$6.00</p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 0.5rem;">OTP in seconds</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('login') }}" class="btn btn-primary" style="display: inline-block; padding: 1rem 3rem;">Get Virtual Number</a>
            <p style="color: rgba(255,255,255,0.6); margin-top: 1rem; font-size: 0.9rem;">✅ 180+ countries • ✅ Instant delivery • ✅ No SMS, fully refunded</p>
        </div>
    </section>

    <!-- Trustpilot Reviews -->
    <section class="section-padding" style="background: rgba(0,0,0,0.3);">
        <div class="section-title">
            <h2>⭐ Trusted by 10,000+ Users</h2>
            <p>See what our customers say about us</p>
        </div>
        <div style="display: flex; justify-content: center; align-items: center; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
            <div style="display: flex; gap: 0.3rem;">
                <span style="color: #00d2ff; font-size: 1.5rem;">★</span>
                <span style="color: #00d2ff; font-size: 1.5rem;">★</span>
                <span style="color: #00d2ff; font-size: 1.5rem;">★</span>
                <span style="color: #00d2ff; font-size: 1.5rem;">★</span>
                <span style="color: #00d2ff; font-size: 1.5rem;">★</span>
            </div>
            <span style="color: white; font-weight: 600;">4.1/5 on Trustpilot</span>
            <span style="color: rgba(255,255,255,0.5);">•</span>
            <a href="https://trustpilot.com/review/pvapins.com" target="_blank" style="color: #00d2ff; text-decoration: none;">Read PVAPins Reviews →</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; max-width: 1000px; margin: 0 auto;">
            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 1.5rem; border: 1px solid rgba(255,255,255,0.1);">
                <div style="display: flex; gap: 0.3rem; margin-bottom: 0.5rem;">
                    <span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span>
                </div>
                <p style="color: white; font-weight: 600; margin-bottom: 0.5rem;">Excellent service!</p>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">"Fast delivery and reliable service. I have been using this platform for months and it never disappoints."</p>
                <p style="color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 0.5rem;">- Prince C. ⭐⭐⭐⭐⭐</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 1.5rem; border: 1px solid rgba(255,255,255,0.1);">
                <div style="display: flex; gap: 0.3rem; margin-bottom: 0.5rem;">
                    <span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span>
                </div>
                <p style="color: white; font-weight: 600; margin-bottom: 0.5rem;">Very good and reliable</p>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">"Works perfectly for WhatsApp verification. Got my code in seconds. Highly recommend!"</p>
                <p style="color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 0.5rem;">- Daniel K. ⭐⭐⭐⭐⭐</p>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 15px; padding: 1.5rem; border: 1px solid rgba(255,255,255,0.1);">
                <div style="display: flex; gap: 0.3rem; margin-bottom: 0.5rem;">
                    <span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span><span style="color: #ffc107;">★</span>
                </div>
                <p style="color: white; font-weight: 600; margin-bottom: 0.5rem;">Best platform ever</p>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">"Been a customer for over 5 years. Best platform out there for virtual numbers. Excellent support!"</p>
                <p style="color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 0.5rem;">- Trusted User ⭐⭐⭐⭐⭐</p>
            </div>
        </div>
    </section>

    <!-- Why SocialViralHub Section -->
    <section class="section-padding" style="background: linear-gradient(135deg, rgba(138, 43, 226, 0.1), rgba(0, 210, 255, 0.1));">
        <div class="section-title">
            <h2>Why SocialViralHub?</h2>
            <p>We're not just another social media service - we're your growth partners</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto;">
            <div style="background: rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=400&h=250&fit=crop" alt="Real Results" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 1.5rem;">
                    <h3 style="color: white; margin-bottom: 0.5rem;">🚀 Real Results</h3>
                    <p style="color: rgba(255,255,255,0.7);">Our services deliver genuine engagement that translates to real followers, likes, and growth that matters.</p>
                </div>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=400&h=250&fit=crop" alt="Expert Support" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 1.5rem;">
                    <h3 style="color: white; margin-bottom: 0.5rem;">🎯 Expert Support</h3>
                    <p style="color: rgba(255,255,255,0.7);">Our team of social media experts is available 24/7 to help you maximize your growth potential.</p>
                </div>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=250&fit=crop" alt="Proven Track Record" style="width: 100%; height: 200px; object-fit: cover;">
                <div style="padding: 1.5rem;">
                    <h3 style="color: white; margin-bottom: 0.5rem;">📈 Proven Track Record</h3>
                    <p style="color: rgba(255,255,255,0.7);">Over 10 years of experience helping influencers and businesses achieve their social media goals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rapid Profile Growth Section -->
    <section class="section-padding">
        <div class="section-title">
            <h2>Rapid Profile Growth</h2>
            <p>Watch your social media presence explode with our powerful growth tools</p>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto; align-items: center;">
            <div style="background: rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden; border: 1px solid rgba(0, 210, 255, 0.3);">
                <img src="https://images.unsplash.com/photo-1611605698335-8b1569810432?w=400&h=280&fit=crop" alt="Instagram Growth" style="width: 100%; height: 250px; object-fit: cover;">
                <div style="padding: 1.5rem; text-align: center;">
                    <h3 style="color: #00d2ff; margin-bottom: 0.5rem;">📸 Instagram Growth</h3>
                    <p style="color: rgba(255,255,255,0.7);">Get thousands of real followers and likes to boost your profile visibility</p>
                </div>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 20px; overflow: hidden; border: 1px solid rgba(138, 43, 226, 0.3);">
                <img src="https://images.unsplash.com/photo-1611162616475-46b635cb6868?w=400&h=280&fit=crop" alt="TikTok Virality" style="width: 100%; height: 250px; object-fit: cover;">
                <div style="padding: 1.5rem; text-align: center;">
                    <h3 style="color: #8a2be2; margin-bottom: 0.5rem;">🎵 TikTok Virality</h3>
                    <p style="color: rgba(255,255,255,0.7);">Amplify your TikTok reach with views, likes, and followers that matter</p>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('register') }}" class="btn btn-primary" style="display: inline-block;">Start Growing Now</a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding cta-section">
        <h2>Ready to Grow Your Social Media?</h2>
        <p>Join thousands of satisfied customers and start boosting your presence today!</p>
        <div class="hero-buttons" style="justify-content: center;">
            <a href="{{ route('register') }}" class="btn btn-primary">Create Free Account</a>
            <a href="{{ route('deposit') }}" class="btn btn-secondary">Deposit Funds</a>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding" id="faq">
        <div class="section-title">
            <h2>Frequently Asked Questions</h2>
            <p>Got questions? We've got answers!</p>
        </div>
        <div class="faq-container">
            <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)"><span>Is it safe to buy followers and likes?</span><span>+</span></div><div class="faq-answer"><p>Yes! We implement industry-leading safety precautions and use proprietary methods to ensure your account stays safe. Our top priority is ensuring your account's security and privacy.</p></div></div>
            <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)"><span>Are the followers and likes real?</span><span>+</span></div><div class="faq-answer"><p>Yes! All of our Instagram and TikTok followers, likes, views, and comments come from the highest-quality active users. We never use bot-generated fake followers.</p></div></div>
            <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)"><span>How long does delivery take?</span><span>+</span></div><div class="faq-answer"><p>Most orders start processing within minutes. Delivery time depends on the quantity ordered - typically 1-24 hours for small orders, 1-7 days for larger ones.</p></div></div>
            <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)"><span>What payment methods do you accept?</span><span>+</span></div><div class="faq-answer"><p>We accept major cryptocurrencies (Bitcoin, Ethereum, USDT, Litecoin, Solana, Tron). All deposits are admin-approved for security.</p></div></div>
            <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)"><span>Do you offer refunds?</span><span>+</span></div><div class="faq-answer"><p>We offer refunds for orders that cannot be completed. Please contact our support team within 7 days of your order if you encounter any issues.</p></div></div>
            <div class="faq-item"><div class="faq-question" onclick="toggleFaq(this)"><span>Can I get a bluetick verification?</span><span>+</span></div><div class="faq-answer"><p>Yes! We offer bluetick verification services for Instagram and Facebook accounts. The process requires manual submission through our media partners and typically takes 1-3 weeks. You'll receive guidance from our team on the required documentation.</p></div></div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-links">
            <a href="#">Home</a><a href="#services">Services</a><a href="#features">Features</a><a href="#faq">FAQ</a><a href="#">Contact</a><a href="#">Privacy Policy</a><a href="#">Terms of Service</a>
        </div>
<p class="footer-bottom">© 2026 SocialViralHub. All rights reserved. | Powered by innovation, driven by results.</p>
    </footer>

    <script>
        // Platform Tabs
        function showPlatform(platform) {
            document.querySelectorAll('.platform-tab').forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
            ['instagram', 'tiktok', 'facebook', 'youtube', 'twitter', 'telegram', 'linkedin', 'discord'].forEach(p => {
                const el = document.getElementById(p + '-services');
                if (el) el.style.display = 'none';
            });
            const targetEl = document.getElementById(platform + '-services');
            if (targetEl) targetEl.style.display = 'grid';
        }

// FAQ Toggle
        function toggleFaq(element) {
            const item = element.parentElement;
            item.classList.toggle('active');
            element.querySelector('span:last-child').textContent = item.classList.contains('active') ? '-' : '+';
        }

        // WhatsApp Chat Toggle
        function toggleWaChat() {
            const chat = document.getElementById('wa-chat');
            chat.style.display = chat.style.display === 'none' ? 'block' : 'none';
        }

        // Phone 1 Slideshow
        let currentSlide1 = 0;
        const slides1 = document.querySelectorAll('.hero-phones > .phone-demo:first-child .demo-slide');
        function showSlide(index) {
            slides1.forEach(s => s.classList.remove('active'));
            slides1[index].classList.add('active');
            currentSlide1 = index;
            document.querySelectorAll('.hero-phones > .phone-demo:first-child .demo-dot').forEach((d, i) => d.classList.toggle('active', i === index));
        }
        setInterval(() => showSlide((currentSlide1 + 1) % slides1.length), 4000);

        // Phone 2 Slideshow
        let currentSlide2 = 0;
        const slides2 = document.querySelectorAll('.hero-phones > .phone-demo:last-child .demo-slide');
        function showSlide2(index) {
            slides2.forEach(s => s.classList.remove('active'));
            slides2[index].classList.add('active');
            currentSlide2 = index;
            document.querySelectorAll('.hero-phones > .phone-demo:last-child .demo-dot').forEach((d, i) => d.classList.toggle('active', i === index));
        }
        setInterval(() => showSlide2((currentSlide2 + 1) % slides2.length), 4000);

        // Demo buttons cycle
        document.querySelectorAll('.demo-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const parentPhone = btn.closest('.phone-demo');
                if (parentPhone) {
                    const isFirst = document.querySelector('.hero-phones > .phone-demo:first-child').contains(btn);
                    if (isFirst) showSlide((currentSlide1 + 1) % slides1.length);
                    else showSlide2((currentSlide2 + 1) % slides2.length);
                }
            });
        });

// Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Banner/Popup handling
        function checkBanner() {
            if (!localStorage.getItem('banner_' + bannerId + '_closed')) {
                document.getElementById('bannerPopup').style.display = 'block';
            }
        }
        function closeBanner() {
            document.getElementById('bannerPopup').style.display = 'none';
            localStorage.setItem('banner_' + bannerId + '_closed', 'true');
        }
        function bannerLink() {
            if (bannerLinkUrl) window.location.href = bannerLinkUrl;
        }
    </script>
    
    <!-- Banner/Popup -->
    <div id="bannerPopup" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 9999; background: rgba(0,0,0,0.8);">
        <div style="position: relative; max-width: 600px; margin: 10% auto; background: linear-gradient(135deg, #1a1a2e, #16162a); border-radius: 20px; padding: 40px; text-align: center; border: 2px solid rgba(0,210,255,0.3); box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
            <button onclick="closeBanner()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; color: rgba(255,255,255,0.5); font-size: 1.5rem; cursor: pointer;">✕</button>
            <h2 style="color: #00d2ff; margin-bottom: 20px; font-size: 1.5rem;">🎉 Special Offer!</h2>
            <p style="color: white; margin-bottom: 25px; line-height: 1.6;">Get 20% off on your first order! Use code <strong style="color: #00d2ff;">WELCOME20</strong></p>
            <img src="https://images.unsplash.com/photo-1611162616305-c69b303d6e2b?w=400&h=200&fit=crop" alt="Special Offer" style="width: 100%; border-radius: 10px; margin-bottom: 20px;">
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button onclick="closeBanner()" class="btn btn-secondary" style="padding: 12px 30px;">Maybe Later</button>
                <a href="/register" class="btn btn-primary" style="padding: 12px 30px;">Get Discount 💜</a>
            </div>
        </div>
    </div>
    
    <script>
        var bannerId = 1;
        var bannerLinkUrl = '/register';
        checkBanner();
    </script>
</body>
</html>
