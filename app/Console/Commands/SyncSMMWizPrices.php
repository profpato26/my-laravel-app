<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Service;

class SyncSMMWizPrices extends Command
{
    protected $signature = 'smmwiz:sync-prices';
    protected $description = 'Sync services from SMMWiz with 3x markup pricing';

    private $apiKey = '5b9b4d50c2156bf5bff68d3e482852b8';
    private $apiUrl = 'https://smmwiz.com/api/v2';
    private $markup = 3.0;

    public function handle()
    {
        $this->info('Fetching services from SMMWiz...');

        try {
            $response = Http::timeout(30)->post($this->apiUrl, [
                'key' => $this->apiKey,
                'action' => 'services',
            ]);

            $services = $response->json();

            if (!is_array($services) || empty($services)) {
                $this->error('No services returned from SMMWiz');
                return;
            }

            $this->info('Found ' . count($services) . ' services');

            // Map SMMWiz service IDs to your service types
            $mappings = [
                // Instagram
                18713 => ['name' => 'Instagram Followers', 'type' => 'follower', 'platform' => 'instagram'],
                18714 => ['name' => 'Instagram Likes', 'type' => 'like', 'platform' => 'instagram'],
                18715 => ['name' => 'Instagram Views', 'type' => 'view', 'platform' => 'instagram'],
                18716 => ['name' => 'Instagram Comments', 'type' => 'comment', 'platform' => 'instagram'],
                18717 => ['name' => 'Instagram Story Views', 'type' => 'story_view', 'platform' => 'instagram'],
                18718 => ['name' => 'Instagram Saves', 'type' => 'save', 'platform' => 'instagram'],
                18719 => ['name' => 'Instagram Reel Views', 'type' => 'reel_view', 'platform' => 'instagram'],
                
                // TikTok
                18575 => ['name' => 'TikTok Followers', 'type' => 'follower', 'platform' => 'tiktok'],
                17704 => ['name' => 'TikTok Likes', 'type' => 'like', 'platform' => 'tiktok'],
                17688 => ['name' => 'TikTok Views', 'type' => 'view', 'platform' => 'tiktok'],
                18511 => ['name' => 'TikTok Comments', 'type' => 'comment', 'platform' => 'tiktok'],
                18512 => ['name' => 'TikTok Shares', 'type' => 'share', 'platform' => 'tiktok'],
                
                // YouTube
                17265 => ['name' => 'YouTube Subscribers', 'type' => 'subscriber', 'platform' => 'youtube'],
                2955 => ['name' => 'YouTube Views', 'type' => 'view', 'platform' => 'youtube'],
                20220 => ['name' => 'YouTube Likes', 'type' => 'like', 'platform' => 'youtube'],
                20221 => ['name' => 'YouTube Comments', 'type' => 'comment', 'platform' => 'youtube'],
                
                // Facebook
                9945 => ['name' => 'Facebook Likes', 'type' => 'like', 'platform' => 'facebook'],
                18462 => ['name' => 'Facebook Followers', 'type' => 'follower', 'platform' => 'facebook'],
                18464 => ['name' => 'Facebook Page Likes', 'type' => 'page_like', 'platform' => 'facebook'],
                18465 => ['name' => 'Facebook Shares', 'type' => 'share', 'platform' => 'facebook'],
                18466 => ['name' => 'Facebook Video Views', 'type' => 'video_view', 'platform' => 'facebook'],
                
                // Twitter
                18534 => ['name' => 'Twitter Followers', 'type' => 'follower', 'platform' => 'twitter'],
                18533 => ['name' => 'Twitter Likes', 'type' => 'like', 'platform' => 'twitter'],
                18535 => ['name' => 'Twitter Retweets', 'type' => 'retweet', 'platform' => 'twitter'],
                18536 => ['name' => 'Twitter Views', 'type' => 'view', 'platform' => 'twitter'],
                
                // Telegram
                18540 => ['name' => 'Telegram Channel Members', 'type' => 'subscriber', 'platform' => 'telegram'],
                18541 => ['name' => 'Telegram Group Members', 'type' => 'member', 'platform' => 'telegram'],
                18542 => ['name' => 'Telegram Post Views', 'type' => 'view', 'platform' => 'telegram'],
                18543 => ['name' => 'Telegram Reactions', 'type' => 'reaction', 'platform' => 'telegram'],
                18544 => ['name' => 'Telegram Subscribers', 'type' => 'subscriber', 'platform' => 'telegram'],
                18545 => ['name' => 'Telegram Members', 'type' => 'member', 'platform' => 'telegram'],
                18546 => ['name' => 'Telegram Views', 'type' => 'view', 'platform' => 'telegram'],
                
                // LinkedIn
                9330 => ['name' => 'LinkedIn Followers', 'type' => 'follower', 'platform' => 'linkedin'],
                9332 => ['name' => 'LinkedIn Post Likes', 'type' => 'like', 'platform' => 'linkedin'],
            ];

            $count = 0;
            foreach ($services as $smService) {
                $serviceId = $smService['service'] ?? null;
                if (!$serviceId || !isset($mappings[$serviceId])) {
                    continue;
                }

                $mapping = $mappings[$serviceId];
                $costPrice = floatval($smService['rate'] ?? 0);
                $sellPrice = $costPrice * $this->markup;

                // Find or create service
                $service = Service::where('service_type', $mapping['type'])
                    ->where('platform', $mapping['platform'])
                    ->first();

                if ($service) {
                    $service->update([
                        'price_per_unit' => $sellPrice,
                        'is_active' => 1,
                    ]);
                    $this->line("Updated: {$mapping['name']} = \${$sellPrice} (cost: \${$costPrice})");
                } else {
                    Service::create([
                        'service_name' => $mapping['name'],
                        'service_type' => $mapping['type'],
                        'platform' => $mapping['platform'],
                        'price_per_unit' => $sellPrice,
                        'description' => $mapping['name'] . ' - Price is 3x wholesale',
                        'is_active' => 1,
                    ]);
                    $this->info("Created: {$mapping['name']} = \${$sellPrice}");
                }
                $count++;
            }

            $this->info("Synced {$count} services with 3x markup!");
            $this->info("Run 'php artisan db:seed --class=ServiceSeeder' if needed");

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}