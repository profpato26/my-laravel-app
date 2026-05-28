<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to SocialViralHub</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%);">
    <div style="max-width: 600px; margin: 0 auto; padding: 40px 20px;">
        <div style="background: rgba(255,255,255,0.05); border-radius: 20px; padding: 40px; text-align: center; border: 1px solid rgba(0,210,255,0.3);">
            <h1 style="color: #00d2ff; font-size: 2rem; margin-bottom: 10px;">🎉 Welcome to SocialViralHub!</h1>
            
            <p style="color: #fff; font-size: 1.1rem; margin-bottom: 30px;">Hi {{ $user->name }},</p>
            
            <p style="color: rgba(255,255,255,0.8); font-size: 1rem; line-height: 1.6;">
                Thank you for joining <strong style="color: #00d2ff;">SocialViralHub</strong>! We're excited to have you on board.
            </p>
            
            <div style="background: rgba(0,210,255,0.1); border-radius: 15px; padding: 25px; margin: 25px 0;">
                <h2 style="color: #00d2ff; font-size: 1.3rem; margin-bottom: 15px;">🚀 What You Can Do:</h2>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;">📸 Buy Instagram Followers, Likes, Views</p>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;">🎵 Grow TikTok Followers & Views</p>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;">✈️ Get Telegram Subscribers</p>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;">📱 Virtual Phone Numbers for Verification</p>
            </div>
            
            <a href="{{ url('/dashboard') }}" style="display: inline-block; background: linear-gradient(135deg, #00d2ff, #8a2be2); color: white; padding: 15px 40px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 1.1rem; margin: 20px 0;">Get Started Now →</a>
            
            <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 30px;">
                Need help? Reply to this email or contact us anytime.
            </p>
            
            <p style="color: #00d2ff; font-weight: 600;">Best regards,<br>The SocialViralHub Team 💜</p>
        </div>
        
        <p style="color: rgba(255,255,255,0.4); font-size: 0.8rem; text-align: center; margin-top: 20px;">
            © 2026 SocialViralHub. All rights reserved.<br>
            This email was sent to {{ $user->email }}
        </p>
    </div>
</body>
</html>