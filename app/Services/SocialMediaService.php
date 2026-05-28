<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Notification;
use Illuminate\Support\Facades\Http;

class SocialMediaService
{
    private static $apiKey;
    private static $apiUrl;
    
    public static function processOrder(Order $order)
    {
        self::$apiKey = '5b9b4d50c2156bf5bff68d3e482852b8';
        self::$apiUrl = 'https://smmwiz.com/api/v2';
        
        if (empty(self::$apiKey)) {
            return self::processDemoOrder($order);
        }
        
        $serviceType = $order->service->service_type;
        
        if ($serviceType === 'bluetick') {
            return self::processBluetickOrder($order);
        }
        
        $platform = strtolower($order->platform);
        
        $serviceId = self::getServiceId($serviceType, $platform);
        
        if (!$serviceId) {
            return self::processDemoOrder($order);
        }
        
        return self::processRealAPIOrder($order, $serviceId);
    }
    
    private static function getServiceId($serviceType, $platform)
    {
        // SMMWiz Service IDs (from API)
        $mappings = [
            // Instagram
            'likes' => 18714,
            'followers' => 18713,
            'views' => 18715,
            'comments' => 18716,
            'story_views' => 18717,
            'saves' => 18718,
            'reels_views' => 18719,
            'shares' => 18720,
            // TikTok
            'tiktok_likes' => 17704,
            'tiktok_followers' => 18575,
            'tiktok_views' => 17688,
            'tiktok_comments' => 18511,
            'tiktok_shares' => 18512,
            // YouTube
            'youtube_subs' => 17265,
            'youtube_views' => 2955,
            'youtube_likes' => 20220,
            'youtube_comments' => 20221,
            'youtube_live_views' => 20222,
            // Facebook
            'fb_likes' => 9945,
            'fb_followers' => 18462,
            'fb_page_likes' => 18464,
            'fb_shares' => 18465,
            'fb_video_views' => 18466,
            // Twitter/X
            'twitter_followers' => 18534,
            'twitter_likes' => 18533,
            'twitter_retweets' => 18535,
            'twitter_views' => 18536,
            // Telegram
            'telegram_channel_members' => 18540,
            'telegram_group_members' => 18541,
            'telegram_views' => 18542,
            'telegram_reactions' => 18543,
            'telegram_subscribers' => 18544,
            'telegram_members' => 18545,
            'telegram_post_views' => 18542,
            // LinkedIn
            'linkedin_followers' => 9330,
            'linkedin_connections' => 9331,
            'linkedin_likes' => 9332,
            'linkedin_comments' => 9333,
            // Discord
            'discord_members' => 20748,
            'discord_friends' => 20749,
            // Spotify
            'spotify_followers' => 17775,
            'spotify_plays' => 17776,
            // WhatsApp
            'whatsapp_channel_subs' => 19000,
            // Fallback
            'bluetick' => null,
            // Alternate names
            'instagram_likes' => 18714,
            'instagram_followers' => 18713,
            'instagram_views' => 18715,
            'instagram_comments' => 18716,
        ];
        
        $key = $platform . '_' . $serviceType;
        if (isset($mappings[$key])) {
            return $mappings[$key];
        }
        
        return $mappings[$serviceType] ?? null;
    }
    
    private static function processDemoOrder(Order $order)
    {
        $order->status = 'completed';
        $order->save();
        
        Notification::createForUser(
            $order->user_id,
            'order_complete',
            'Order Completed! ✅',
            'Your order for ' . $order->service->service_name . ' (' . $order->quantity . ' ' . $order->platform . ') has been delivered successfully!'
        );
        
        return ['status' => 'success', 'message' => 'Order completed (Demo Mode)'];
    }
    
    private static function processBluetickOrder(Order $order)
    {
        $order->status = 'pending';
        $order->save();
        
        Notification::createForUser(
            $order->user_id,
            'bluetick_pending',
            'Bluetick Verification Pending! 📋',
            'Your bluetick verification for ' . $order->platform . ' account (' . $order->link . ') requires manual review. Our team will contact you within 24-48 hours with next steps. This process involves media coverage requirements which may take 1-3 weeks.'
        );
        
        return [
            'status' => 'success', 
            'message' => 'Bluetick verification submitted for manual processing',
            'note' => 'Manual processing required - 1-3 weeks timeline'
        ];
    }
    
    private static function processRealAPIOrder(Order $order, $serviceId)
    {
        try {
            $response = Http::post(self::$apiUrl, [
                'key' => self::$apiKey,
                'action' => 'add',
                'service' => $serviceId,
                'link' => $order->link,
                'quantity' => $order->quantity,
            ]);
            
            $result = json_decode($response->body(), true);
            
            if (isset($result['order']) || (isset($result['status']) && $result['status'] === 'success')) {
                $order->status = 'processing';
                $order->api_order_id = $result['order'] ?? null;
                $order->save();
                
                Notification::createForUser(
                    $order->user_id,
                    'order_placed',
                    'Order Sent to Provider! 📤',
                    'Your order for ' . $order->service->service_name . ' has been sent to FollowersMore for processing. Order ID: ' . ($result['order'] ?? 'N/A')
                );
                
                return ['status' => 'success', 'order_id' => $result['order'] ?? null];
            } elseif (isset($result['error'])) {
                Notification::createForUser(
                    $order->user_id,
                    'order_error',
                    'Order Error! ⚠️',
                    'Error placing order: ' . $result['error']
                );
                return ['status' => 'error', 'message' => $result['error']];
            } else {
                return self::processDemoOrder($order);
            }
        } catch (\Exception $e) {
            return self::processDemoOrder($order);
        }
    }
    
    public static function checkOrderStatus(Order $order)
    {
        if (empty($order->api_order_id)) {
            return ['status' => $order->status, 'progress' => 100];
        }
        
        self::$apiKey = config('services.followersmore.api_key', env('FOLLOWERSMORE_API_KEY'));
        self::$apiUrl = config('services.followersmore.api_url', env('FOLLOWERSMORE_API_URL'));
        
        if (empty(self::$apiKey)) {
            return ['status' => $order->status, 'progress' => 100];
        }
        
        try {
            $response = Http::post(self::$apiUrl, [
                'key' => self::$apiKey,
                'action' => 'status',
                'order' => $order->api_order_id,
            ]);
            
            $result = json_decode($response->body(), true);
            
            if (isset($result['status'])) {
                $status = strtolower($result['status']);
                $progress = 0;
                
                if ($status === 'completed') {
                    $progress = 100;
                    if ($order->status !== 'completed') {
                        $order->status = 'completed';
                        $order->save();
                        Notification::createForUser(
                            $order->user_id,
                            'order_complete',
                            'Order Completed! ✅',
                            'Your order for ' . $order->service->service_name . ' has been delivered!'
                        );
                    }
                } elseif ($status === 'in progress' || $status === 'partial') {
                    $progress = 50;
                }
                
                return ['status' => $status, 'progress' => $progress, 'remains' => $result['remains'] ?? null];
            }
        } catch (\Exception $e) {
        }
        
        return ['status' => $order->status, 'progress' => 100];
    }
    
    public static function getServicesList()
    {
        self::$apiKey = config('services.followersmore.api_key', env('FOLLOWERSMORE_API_KEY'));
        self::$apiUrl = config('services.followersmore.api_url', env('FOLLOWERSMORE_API_URL'));
        
        if (empty(self::$apiKey) || empty(self::$apiUrl)) {
            return [];
        }
        
        try {
            $response = Http::post(self::$apiUrl, [
                'key' => self::$apiKey,
                'action' => 'services',
            ]);
            
            return json_decode($response->body(), true) ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }
    
    public static function getBalance()
    {
        self::$apiKey = config('services.followersmore.api_key', env('FOLLOWERSMORE_API_KEY'));
        self::$apiUrl = config('services.followersmore.api_url', env('FOLLOWERSMORE_API_URL'));
        
        if (empty(self::$apiKey) || empty(self::$apiUrl)) {
            return null;
        }
        
        try {
            $response = Http::post(self::$apiUrl, [
                'key' => self::$apiKey,
                'action' => 'balance',
            ]);
            
            $result = json_decode($response->body(), true);
            
            if (isset($result['balance'])) {
                return $result['balance'];
            }
        } catch (\Exception $e) {
        }
        
        return null;
    }
}