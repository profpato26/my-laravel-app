<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New User Registration</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%);">
    <div style="max-width: 600px; margin: 0 auto; padding: 40px 20px;">
        <div style="background: rgba(255,255,255,0.05); border-radius: 20px; padding: 40px; text-align: center; border: 1px solid rgba(0,210,255,0.3);">
            <h1 style="color: #ff6b6b; font-size: 1.8rem; margin-bottom: 10px;">👤 New User Registration!</h1>
            
            <div style="background: rgba(0,255,136,0.1); border-radius: 15px; padding: 25px; margin: 25px 0; text-align: left;">
                <h2 style="color: #00ff88; font-size: 1.2rem; margin-bottom: 15px;">User Details:</h2>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;"><strong>Name:</strong> {{ $user->name }}</p>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;"><strong>Email:</strong> {{ $user->email }}</p>
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;"><strong>Registered:</strong> {{ $user->created_at->format('M d, Y H:i') }}</p>
                @if($user->referrer)
                <p style="color: rgba(255,255,255,0.8); margin: 8px 0;"><strong>Referred by:</strong> {{ $user->referrer->name }}</p>
                @endif
            </div>
            
            <a href="{{ url('/admin/users/' . $user->id) }}" style="display: inline-block; background: linear-gradient(135deg, #ff6b6b, #ff0000); color: white; padding: 15px 40px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 1.1rem; margin: 20px 0;">View User Profile →</a>
            
            <p style="color: #00d2ff; font-weight: 600; margin-top: 20px;">SocialViralHub Admin Panel</p>
        </div>
        
        <p style="color: rgba(255,255,255,0.4); font-size: 0.8rem; text-align: center; margin-top: 20px;">
            © 2026 SocialViralHub Admin Notification
        </p>
    </div>
</body>
</html>