<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ApiSettingsController extends Controller
{
    public function index()
    {
        return view('admin.api-settings');
    }

    public function store(Request $request)
    {
        $configs = [
            'LIKES_PROVIDER' => $request->input('likes_provider', 'demo'),
            'LIKES_API_KEY' => $request->input('likes_api_key', ''),
            'LIKES_API_URL' => $request->input('likes_api_url', ''),
            'FOLLOWERS_PROVIDER' => $request->input('followers_provider', 'demo'),
            'FOLLOWERS_API_KEY' => $request->input('followers_api_key', ''),
            'FOLLOWERS_API_URL' => $request->input('followers_api_url', ''),
            'COMMENTS_PROVIDER' => $request->input('comments_provider', 'demo'),
            'COMMENTS_API_KEY' => $request->input('comments_api_key', ''),
            'COMMENTS_API_URL' => $request->input('comments_api_url', ''),
            'EMAIL_PROVIDER' => $request->input('email_provider', 'demo'),
            'EMAIL_API_KEY' => $request->input('email_api_key', ''),
            'EMAIL_API_URL' => $request->input('email_api_url', ''),
            'WHATSAPP_PROVIDER' => $request->input('whatsapp_provider', 'demo'),
            'WHATSAPP_API_KEY' => $request->input('whatsapp_api_key', ''),
            'WHATSAPP_API_URL' => $request->input('whatsapp_api_url', ''),
        ];

        foreach ($configs as $key => $value) {
            if (!empty($value)) {
                self::updateEnv($key, $value);
            }
        }

        // Clear config cache
        Artisan::call('config:clear');

        return back()->with('success', 'API Settings saved! System will use these credentials for real-time delivery.');
    }

    private static function updateEnv($key, $value)
    {
        $path = base_path('.env');
        $content = file_get_contents($path);
        
        if (preg_match("/^{$key}=/m", $content)) {
            $content = preg_replace("/^{$key}=.*$/m", "{$key}={$value}", $content);
        } else {
            $content .= "\n{$key}={$value}";
        }
        
        file_put_contents($path, $content);
    }
}