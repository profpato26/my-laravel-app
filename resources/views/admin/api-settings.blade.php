@extends('layouts.main')

@section('title', 'API Settings - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>API Settings</h1>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div class="card" style="background: rgba(0,255,136,0.1); border: 1px solid rgba(0,255,136,0.3);">
    <h2 style="color: #00ff88;">🔥 FollowersMore API Connected</h2>
    <p style="color: rgba(255,255,255,0.9);">
        <strong>Status:</strong> Active | 
        <strong>API Key:</strong> {{ substr(env('FOLLOWERSMORE_API_KEY'), 0, 8) }}...{{ substr(env('FOLLOWERSMORE_API_KEY'), -4) }} |
        <strong>Balance:</strong> $0.05 USD
    </p>
    <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
        Your FollowersMore API is connected with free trial balance ($0.05). 
        Orders will now be sent to FollowersMore for processing. 
        Add more funds on FollowersMore to process more orders.
    </p>
    <a href="https://followersmore.com/my-account/" target="_blank" class="btn btn-primary" style="display: inline-block; margin-top: 0.5rem;">Add Funds on FollowersMore</a>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>Configure API Providers</h2>
    <p style="color: rgba(255,255,255,0.7); margin-bottom: 2rem;">
        Your SMMWiz API is configured. Orders will now be sent to SMMWiz for live delivery.
    </p>
    
    <form method="POST" action="{{ route('admin.api-settings.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
            <!-- Likes API -->
            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: white; margin-bottom: 1rem;">👍 Likes Service</h3>
                <div class="form-group">
                    <label>Provider</label>
                    <select name="likes_provider">
                        <option value="demo">Demo Mode (Testing)</option>
                        <option value="smmwiz">SMMWiz (smmwiz.com)</option>
                        <option value="socialboostkit">SocialViralHubKit (socialboostkit.com)</option>
                        <option value="smmboost">SMM Boost (smmboost.net)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="likes_api_key" placeholder="Enter API key from provider">
                </div>
                <div class="form-group">
                    <label>API URL</label>
                    <input type="url" name="likes_api_url" placeholder="https://provider.com/api/v1">
                </div>
            </div>
            
            <!-- Followers API -->
            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: white; margin-bottom: 1rem;">👥 Followers Service</h3>
                <div class="form-group">
                    <label>Provider</label>
                    <select name="followers_provider">
                        <option value="demo">Demo Mode (Testing)</option>
                        <option value="smmwiz">SMMWiz (smmwiz.com)</option>
                        <option value="socialboostkit">SocialViralHubKit (socialboostkit.com)</option>
                        <option value="smmboost">SMM Boost (smmboost.net)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="followers_api_key" placeholder="Enter API key">
                </div>
                <div class="form-group">
                    <label>API URL</label>
                    <input type="url" name="followers_api_url" placeholder="https://provider.com/api/v1">
                </div>
            </div>
            
            <!-- Comments API -->
            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: white; margin-bottom: 1rem;">💬 Comments Service</h3>
                <div class="form-group">
                    <label>Provider</label>
                    <select name="comments_provider">
                        <option value="demo">Demo Mode (Testing)</option>
                        <option value="smmwiz">SMMWiz (smmwiz.com)</option>
                        <option value="socialboostkit">SocialViralHubKit (socialboostkit.com)</option>
                        <option value="smmboost">SMM Boost (smmboost.net)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="comments_api_key" placeholder="Enter API key">
                </div>
                <div class="form-group">
                    <label>API URL</label>
                    <input type="url" name="comments_api_url" placeholder="https://provider.com/api/v1">
                </div>
            </div>
            
            <!-- Email API -->
            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: white; margin-bottom: 1rem;">📧 Email Service</h3>
                <div class="form-group">
                    <label>Provider</label>
                    <select name="email_provider">
                        <option value="demo">Demo Mode (Testing)</option>
                        <option value="mailgun">Mailgun</option>
                        <option value="sendgrid">SendGrid</option>
                        <option value="aws">AWS SES</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="email_api_key" placeholder="Enter email API key">
                </div>
                <div class="form-group">
                    <label>API URL</label>
                    <input type="url" name="email_api_url" placeholder="https://api.provider.com/send">
                </div>
            </div>
            
            <!-- WhatsApp API -->
            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 12px;">
                <h3 style="color: white; margin-bottom: 1rem;">💬 WhatsApp Service</h3>
                <div class="form-group">
                    <label>Provider</label>
                    <select name="whatsapp_provider">
                        <option value="demo">Demo Mode (Testing)</option>
                        <option value="twilio">Twilio</option>
                        <option value="whatsappbusiness">WhatsApp Business API</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="whatsapp_api_key" placeholder="Enter WhatsApp API key">
                </div>
                <div class="form-group">
                    <label>API URL</label>
                    <input type="url" name="whatsapp_api_url" placeholder="https://api.provider.com/message">
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary" style="margin-top: 2rem;">Save API Settings</button>
    </form>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>🔥 Recommended SMM Panel Providers (Working in 2026)</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
        <div style="background: rgba(0,210,255,0.1); padding: 1rem; border-radius: 10px; border: 1px solid rgba(0,210,255,0.3);">
            <h4 style="color: #00d2ff; margin-bottom: 0.5rem;">⭐ SMMWiz (RECOMMENDED)</h4>
            <p style="color: rgba(255,255,255,0.7); font-size: 0.85rem;">Best overall. 5000+ services. API available. Fast delivery. Refill guarantee.</p>
            <p style="color: #00ff88; font-size: 0.8rem; margin-top: 0.5rem;">Website: smmwiz.com</p>
        </div>
        <div style="background: rgba(138,43,226,0.1); padding: 1rem; border-radius: 10px; border: 1px solid rgba(138,43,226,0.3);">
            <h4 style="color: #8a2be2; margin-bottom: 0.5rem;">SocialViralHubKit</h4>
            <p style="color: rgba(255,255,255,0.7); font-size: 0.85rem;">Clear API docs. Easy integration. JSON API format.</p>
            <p style="color: #00ff88; font-size: 0.8rem; margin-top: 0.5rem;">Website: socialboostkit.com</p>
        </div>
        <div style="background: rgba(0,255,136,0.1); padding: 1rem; border-radius: 10px; border: 1px solid rgba(0,255,136,0.3);">
            <h4 style="color: #00ff88; margin-bottom: 0.5rem;">SMM Boost</h4>
            <p style="color: rgba(255,255,255,0.7); font-size: 0.85rem;">Reliable services. API available. Good for resellers.</p>
            <p style="color: #00ff88; font-size: 0.8rem; margin-top: 0.5rem;">Website: smmboost.net</p>
        </div>
        <div style="background: rgba(255,107,107,0.1); padding: 1rem; border-radius: 10px; border: 1px solid rgba(255,107,107,0.3);">
            <h4 style="color: #ff6b6b; margin-bottom: 0.5rem;">Viral Social Booster</h4>
            <p style="color: rgba(255,255,255,0.7); font-size: 0.85rem;">Cheap prices. API available. Multiple platforms.</p>
            <p style="color: #00ff88; font-size: 0.8rem; margin-top: 0.5rem;">Website: viralsocialbooster.com</p>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>📝 How to Connect Real APIs</h2>
    <div style="color: rgba(255,255,255,0.7); line-height: 1.8;">
        <p><strong>Step 1:</strong> Sign up with one of the providers above (SMMWiz recommended)</p>
        <p><strong>Step 2:</strong> Go to your provider's dashboard and get your API key</p>
        <p><strong>Step 3:</strong> Get the API URL from provider (usually ends with /api/v1)</p>
        <p><strong>Step 4:</strong> Enter your API key and URL in the settings above</p>
        <p><strong>Step 5:</strong> Change provider from "Demo Mode" to the real provider</p>
        <p><strong>Step 6:</strong> Test with a small order first!</p>
        
        <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(255,193,7,0.1); border-radius: 8px;">
            <p style="color: #ffc107;"><strong>💡 Tip:</strong> Start with Demo Mode to test your platform, then switch to real APIs when ready!</p>
        </div>
    </div>
</div>
@endsection
