<?php use Illuminate\Support\Facades\DB; $waNumber = DB::table('site_settings')->where('key', 'whatsapp_number')->first()?->value ?? '+27622131095'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SocialViralHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%, #0d1b2a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
        }
        .logo {
            text-align: center;
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
        }
        h2 {
            color: white;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            color: white;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        input {
            width: 100%;
            padding: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            font-size: 1rem;
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #00d2ff;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.2);
        }
        input::placeholder { color: rgba(255, 255, 255, 0.5); }
        .btn {
            width: 100%;
            padding: 1rem;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #00d2ff, #8a2be2);
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 210, 255, 0.4);
        }
        .links {
            text-align: center;
            margin-top: 1.5rem;
        }
        .links a {
            color: #00d2ff;
            text-decoration: none;
        }
        .links a:hover { text-decoration: underline; }
        .error {
            color: #ff6b6b;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('home') }}">
            <img src="{{ asset('logo.svg') }}" alt="SocialViralHub" style="height: 50px; margin-bottom: 1rem;">
        </a>
        <h2>Create Account</h2>
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm password" required>
            </div>
            <div class="form-group">
                <label>Referral Code (Optional)</label>
                <input type="text" name="referral_code" placeholder="Enter referral code if you have one" value="{{ request('ref') }}">
            </div>
            <button type="submit" class="btn">Register Now</button>
        </form>
<div class="links">
            <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
        </div>
    </div>
    
    <!-- WhatsApp Chat Widget -->
    <div style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;">
        <div id="wa-chat" style="display: none; position: absolute; bottom: 70px; right: 0; width: 320px; background: #1a1a2e; border-radius: 15px; border: 1px solid rgba(0,210,255,0.3); padding: 1.5rem; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 50px; height: 50px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">💬</div>
                <div>
                    <h4 style="color: white; margin: 0; font-size: 1rem;">SocialViralHub Support</h4>
                    <p style="color: #25D366; margin: 0; font-size: 0.8rem;">Online now</p>
                </div>
            </div>
            <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 1rem; margin-bottom: 1rem;">
                <p style="color: rgba(255,255,255,0.8); font-size: 0.9rem; margin: 0;">Hi! 👋 How can we help you today?</p>
            </div>
            <a href="https://wa.me/{{ str_replace('+', '', $waNumber) }}" target="_blank" style="display: block; background: #25D366; color: white; text-align: center; padding: 0.8rem; border-radius: 10px; text-decoration: none; font-weight: 600;">Chat on WhatsApp 💬</a>
        </div>
        <button onclick="document.getElementById('wa-chat').style.display = document.getElementById('wa-chat').style.display === 'none' ? 'block' : 'none'" style="width: 60px; height: 60px; background: #25D366; border: none; border-radius: 50%; cursor: pointer; box-shadow: 0 5px 20px rgba(37,211,102,0.4); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
            💬
        </button>
    </div>
</body>
</html>
