<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
        ]);

        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        Service::truncate();

        // Instagram Services (SMMWiz prices x 2)
        Service::create(['service_name' => 'Instagram Likes', 'service_type' => 'likes', 'price_per_unit' => 0.20, 'description' => 'Get likes for your Instagram posts', 'is_active' => true]);
        Service::create(['service_name' => 'Instagram Followers', 'service_type' => 'followers', 'price_per_unit' => 0.48, 'description' => 'Get followers for your Instagram account', 'is_active' => true]);
        Service::create(['service_name' => 'Instagram Views', 'service_type' => 'views', 'price_per_unit' => 0.20, 'description' => 'Get views for your Instagram videos', 'is_active' => true]);
        Service::create(['service_name' => 'Instagram Comments', 'service_type' => 'comments', 'price_per_unit' => 0.30, 'description' => 'Get comments on your Instagram posts', 'is_active' => true]);
        Service::create(['service_name' => 'Instagram Story Views', 'service_type' => 'instagram_story_views', 'price_per_unit' => 0.15, 'description' => 'Get views on your Instagram stories', 'is_active' => true]);
        Service::create(['service_name' => 'Instagram Reel Views', 'service_type' => 'instagram_reel_views', 'price_per_unit' => 0.18, 'description' => 'Get views on your Instagram Reels', 'is_active' => true]);
        Service::create(['service_name' => 'Instagram Saves', 'service_type' => 'instagram_saves', 'price_per_unit' => 0.25, 'description' => 'Get saves on your Instagram posts', 'is_active' => true]);
        Service::create(['service_name' => 'Bluetick Verification', 'service_type' => 'bluetick', 'price_per_unit' => 150.00, 'description' => 'Get verified bluetick on Instagram/Facebook', 'is_active' => true]);

        // TikTok Services
        Service::create(['service_name' => 'TikTok Likes', 'service_type' => 'tiktok_likes', 'price_per_unit' => 0.26, 'description' => 'Get likes for your TikTok videos', 'is_active' => true]);
        Service::create(['service_name' => 'TikTok Followers', 'service_type' => 'tiktok_followers', 'price_per_unit' => 1.38, 'description' => 'Get followers for your TikTok account', 'is_active' => true]);
        Service::create(['service_name' => 'TikTok Views', 'service_type' => 'tiktok_views', 'price_per_unit' => 0.30, 'description' => 'Get views for your TikTok videos', 'is_active' => true]);
        Service::create(['service_name' => 'TikTok Comments', 'service_type' => 'tiktok_comments', 'price_per_unit' => 3.74, 'description' => 'Get comments on your TikTok videos', 'is_active' => true]);
        Service::create(['service_name' => 'TikTok Shares', 'service_type' => 'tiktok_shares', 'price_per_unit' => 0.50, 'description' => 'Get shares on your TikTok videos', 'is_active' => true]);

        // YouTube Services
        Service::create(['service_name' => 'YouTube Subscribers', 'service_type' => 'youtube_subs', 'price_per_unit' => 0.20, 'description' => 'Get subscribers for your YouTube channel', 'is_active' => true]);
        Service::create(['service_name' => 'YouTube Views', 'service_type' => 'youtube_views', 'price_per_unit' => 1.62, 'description' => 'Get views for your YouTube videos', 'is_active' => true]);
        Service::create(['service_name' => 'YouTube Likes', 'service_type' => 'youtube_likes', 'price_per_unit' => 0.60, 'description' => 'Get likes for your YouTube videos', 'is_active' => true]);
        Service::create(['service_name' => 'YouTube Comments', 'service_type' => 'youtube_comments', 'price_per_unit' => 3.50, 'description' => 'Get comments on your YouTube videos', 'is_active' => true]);
        Service::create(['service_name' => 'YouTube Live Viewers', 'service_type' => 'youtube_live_views', 'price_per_unit' => 3.00, 'description' => 'Get viewers for your YouTube live streams', 'is_active' => true]);

        // Facebook Services
        Service::create(['service_name' => 'Facebook Likes', 'service_type' => 'fb_likes', 'price_per_unit' => 3.70, 'description' => 'Get likes for your Facebook posts', 'is_active' => true]);
        Service::create(['service_name' => 'Facebook Followers', 'service_type' => 'fb_followers', 'price_per_unit' => 0.40, 'description' => 'Get followers for your Facebook page', 'is_active' => true]);
        Service::create(['service_name' => 'Facebook Page Likes', 'service_type' => 'fb_page_likes', 'price_per_unit' => 2.70, 'description' => 'Get likes for your Facebook Page', 'is_active' => true]);
        Service::create(['service_name' => 'Facebook Post Shares', 'service_type' => 'fb_shares', 'price_per_unit' => 2.00, 'description' => 'Get shares on your Facebook posts', 'is_active' => true]);
        Service::create(['service_name' => 'Facebook Video Views', 'service_type' => 'fb_video_views', 'price_per_unit' => 1.00, 'description' => 'Get views on your Facebook videos', 'is_active' => true]);
        Service::create(['service_name' => 'Facebook Group Members', 'service_type' => 'fb_group_members', 'price_per_unit' => 2.50, 'description' => 'Get members for your Facebook group', 'is_active' => true]);

        // Twitter/X Services
        Service::create(['service_name' => 'Twitter Followers', 'service_type' => 'twitter_followers', 'price_per_unit' => 4.32, 'description' => 'Get followers for your Twitter/X account', 'is_active' => true]);
        Service::create(['service_name' => 'Twitter Likes', 'service_type' => 'twitter_likes', 'price_per_unit' => 4.32, 'description' => 'Get likes on your tweets', 'is_active' => true]);
        Service::create(['service_name' => 'Twitter Retweets', 'service_type' => 'twitter_retweets', 'price_per_unit' => 4.50, 'description' => 'Get retweets for your tweets', 'is_active' => true]);
        Service::create(['service_name' => 'Twitter Views', 'service_type' => 'twitter_views', 'price_per_unit' => 0.20, 'description' => 'Get views on your tweets', 'is_active' => true]);

        // Telegram Services
        Service::create(['service_name' => 'Telegram Channel Members', 'service_type' => 'telegram_channel_members', 'price_per_unit' => 1.50, 'description' => 'Get members for your Telegram channel', 'is_active' => true]);
        Service::create(['service_name' => 'Telegram Group Members', 'service_type' => 'telegram_group_members', 'price_per_unit' => 1.80, 'description' => 'Get members for your Telegram group', 'is_active' => true]);
        Service::create(['service_name' => 'Telegram Post Views', 'service_type' => 'telegram_views', 'price_per_unit' => 0.10, 'description' => 'Get views on your Telegram posts', 'is_active' => true]);
        Service::create(['service_name' => 'Telegram Reactions', 'service_type' => 'telegram_reactions', 'price_per_unit' => 0.30, 'description' => 'Get reactions on your Telegram posts', 'is_active' => true]);

        // LinkedIn Services
        Service::create(['service_name' => 'LinkedIn Followers', 'service_type' => 'linkedin_followers', 'price_per_unit' => 1.58, 'description' => 'Get followers for your LinkedIn profile/page', 'is_active' => true]);
        Service::create(['service_name' => 'LinkedIn Connections', 'service_type' => 'linkedin_connections', 'price_per_unit' => 3.00, 'description' => 'Get connections on your LinkedIn profile', 'is_active' => true]);
        Service::create(['service_name' => 'LinkedIn Post Likes', 'service_type' => 'linkedin_likes', 'price_per_unit' => 2.00, 'description' => 'Get likes on your LinkedIn posts', 'is_active' => true]);
        Service::create(['service_name' => 'LinkedIn Post Comments', 'service_type' => 'linkedin_comments', 'price_per_unit' => 4.00, 'description' => 'Get comments on your LinkedIn posts', 'is_active' => true]);

        // Discord Services
        Service::create(['service_name' => 'Discord Server Members', 'service_type' => 'discord_members', 'price_per_unit' => 5.68, 'description' => 'Get members for your Discord server', 'is_active' => true]);
        Service::create(['service_name' => 'Discord Friend Requests', 'service_type' => 'discord_friends', 'price_per_unit' => 6.00, 'description' => 'Get friend requests for your Discord account', 'is_active' => true]);

        // WhatsApp Services
        Service::create(['service_name' => 'WhatsApp Channel Subscribers', 'service_type' => 'whatsapp_channel_subs', 'price_per_unit' => 1.50, 'description' => 'Get subscribers for your WhatsApp Channel', 'is_active' => true]);
        Service::create(['service_name' => 'WhatsApp Channel Views', 'service_type' => 'whatsapp_channel_views', 'price_per_unit' => 0.20, 'description' => 'Get views on your WhatsApp Channel posts', 'is_active' => true]);

        // Marketing Services
        Service::create(['service_name' => 'Bulk Email Sending', 'service_type' => 'bulk_email', 'price_per_unit' => 0.10, 'description' => 'Send bulk emails to your subscribers', 'is_active' => true]);
        Service::create(['service_name' => 'WhatsApp Marketing', 'service_type' => 'whatsapp', 'price_per_unit' => 0.20, 'description' => 'Send bulk WhatsApp messages to your customers', 'is_active' => true]);

        // Spotify Services
        Service::create(['service_name' => 'Spotify Followers', 'service_type' => 'spotify_followers', 'price_per_unit' => 0.30, 'description' => 'Get followers for your Spotify profile', 'is_active' => true]);
        Service::create(['service_name' => 'Spotify Plays', 'service_type' => 'spotify_plays', 'price_per_unit' => 0.20, 'description' => 'Get plays for your Spotify tracks', 'is_active' => true]);

        // Email Templates
        EmailTemplate::create(['template_name' => 'Welcome Email', 'subject' => 'Welcome to Our Service!', 'body' => 'Thank you for joining us. We are excited to have you!']);
        EmailTemplate::create(['template_name' => 'Newsletter', 'subject' => 'Your Monthly Newsletter', 'body' => 'Here are the latest updates from our company.']);
        EmailTemplate::create(['template_name' => 'Promotional', 'subject' => 'Special Offer Just for You!', 'body' => 'Check out our latest products and exclusive deals.']);
    }
}