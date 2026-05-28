<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class VirtualNumberService
{
    private $apiKey;
    private $baseUrl = 'https://hero-sms.com/stubs/handler_api.php';
    private $markup = 3.0;

    public function __construct()
    {
        $dbKey = \DB::table('site_settings')->where('key', 'smsactivate_api_key')->first();
        $this->apiKey = $dbKey ? $dbKey->value : (config('app.smsactivate_key', env('SMSACTIVATE_API_KEY')));
    }

    private function getApiKey()
    {
        if (empty($this->apiKey)) {
            $dbKey = \DB::table('site_settings')->where('key', 'smsactivate_api_key')->first();
            $this->apiKey = $dbKey ? $dbKey->value : '';
        }
        return $this->apiKey;
    }

    public function getBalance()
    {
        $response = Http::get($this->baseUrl, [
            'action' => 'getBalance',
            'api_key' => $this->getApiKey(),
        ]);

        return $response->json();
    }

    public function getCountries()
    {
        $cacheKey = 'herosms_countries';
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::timeout(10)->get($this->baseUrl, [
                'action' => 'getCountries',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data) && !empty($data)) {
                    $countries = [];
                    foreach ($data as $country) {
                        if (is_array($country)) {
                            $countries[] = [
                                'id' => $country['country'] ?? $country['id'] ?? '',
                                'full_name' => $country['name'] ?? $country['country'] ?? 'Unknown',
                                'count' => $country['count'] ?? 0
                            ];
                        }
                    }
                    if (!empty($countries)) {
                        Cache::put($cacheKey, ['success' => true, 'countries' => $countries], 3600);
                        return ['success' => true, 'countries' => $countries];
                    }
                }
            }
        } catch (\Exception $e) {
            // Fall through
        }

        return $this->getFallbackCountries();
    }

    public function getServices()
    {
        $cacheKey = 'herosms_services';
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::timeout(10)->get($this->baseUrl, [
                'action' => 'getServicesList',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data)) {
                    $services = [];
                    foreach ($data as $code => $service) {
                        if (is_array($service)) {
                            $services[] = [
                                'id' => $code,
                                'name' => $service['name'] ?? $code,
                                'price' => $service['price'] ?? 0,
                                'count' => $service['count'] ?? 0
                            ];
                        }
                    }
                    if (!empty($services)) {
                        Cache::put($cacheKey, ['success' => true, 'services' => $services], 3600);
                        return ['success' => true, 'services' => $services];
                    }
                }
            }
        } catch (\Exception $e) {
            // Fall through
        }

        return $this->getFallbackServices();
    }

    public function getServicesByCountry($countryId)
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl, [
                'action' => 'getOperators',
                'country' => $countryId,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data)) {
                    $services = [];
                    foreach ($data as $code => $service) {
                        if (is_array($service)) {
                            $services[] = [
                                'id' => $code,
                                'name' => $service['name'] ?? $code,
                                'price' => $service['price'] ?? 0,
                                'count' => $service['count'] ?? 0
                            ];
                        }
                    }
                    return ['success' => true, 'services' => $services];
                }
            }
        } catch (\Exception $e) {
            // Fall through
        }

        return $this->getFallbackServices();
    }

    public function getPrice($countryCode, $serviceCode)
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl, [
                'action' => 'getPrice',
                'country' => $countryCode,
                'service' => $serviceCode,
                'api_key' => $this->getApiKey(),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['price'])) {
                    $cost = floatval($data['price']);
                    return [
                        'cost' => $cost,
                        'sell_price' => $cost * $this->markup,
                        'markup' => $cost * ($this->markup - 1),
                        'count' => $data['count'] ?? 0
                    ];
                }
            }
        } catch (\Exception $e) {
            // Fall through
        }

        return null;
    }

    public function orderNumber($countryCode, $serviceCode)
    {
        $response = Http::timeout(30)->get($this->baseUrl, [
            'action' => 'getNumber',
            'api_key' => $this->getApiKey(),
            'service' => $serviceCode,
            'country' => $countryCode,
        ]);

        return $response->json();
    }

    public function getStatus($activationId)
    {
        $response = Http::get($this->baseUrl, [
            'action' => 'getStatus',
            'api_key' => $this->getApiKey(),
            'activation_id' => $activationId,
        ]);

        return $response->json();
    }

    public function setStatus($activationId, $status)
    {
        $statusCode = is_numeric($status) ? $status : $status;

        $response = Http::get($this->baseUrl, [
            'action' => 'setStatus',
            'api_key' => $this->getApiKey(),
            'activation_id' => $activationId,
            'status' => $statusCode,
        ]);

        return $response->json();
    }

    public function cancelOrder($activationId)
    {
        return $this->setStatus($activationId, 8);
    }

    public function getOtp($activationId)
    {
        $statusResponse = $this->getStatus($activationId);

        if (isset($statusResponse['response'])) {
            $status = $statusResponse['response'];

            if (isset($status['sms']) && is_array($status['sms'])) {
                foreach ($status['sms'] as $sms) {
                    if (isset($sms['text']) && preg_match('/(\d{4,8})/', $sms['text'], $matches)) {
                        return $matches[1];
                    }
                }
            }

            if (isset($status['full_sms']) && preg_match('/(\d{4,8})/', $status['full_sms'], $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    public function finishOrder($activationId)
    {
        return $this->setStatus($activationId, 1);
    }

    private function getFallbackCountries()
    {
        $countries = [
            ['id' => 0, 'full_name' => 'Russia', 'count' => 50],
            ['id' => 1, 'full_name' => 'Ukraine', 'count' => 40],
            ['id' => 2, 'full_name' => 'Kazakhstan', 'count' => 35],
            ['id' => 3, 'full_name' => 'China', 'count' => 30],
            ['id' => 4, 'full_name' => 'Philippines', 'count' => 25],
            ['id' => 5, 'full_name' => 'Myanmar', 'count' => 20],
            ['id' => 6, 'full_name' => 'Indonesia', 'count' => 25],
            ['id' => 7, 'full_name' => 'Kenya', 'count' => 15],
            ['id' => 8, 'full_name' => 'Tanzania', 'count' => 15],
            ['id' => 9, 'full_name' => 'Egypt', 'count' => 20],
            ['id' => 10, 'full_name' => 'USA', 'count' => 50],
            ['id' => 11, 'full_name' => 'UK', 'count' => 40],
            ['id' => 12, 'full_name' => 'Canada', 'count' => 30],
        ];
        return ['success' => true, 'countries' => $countries];
    }

    private function getFallbackServices()
    {
        $services = [
            ['id' => 'wa', 'name' => 'WhatsApp', 'price' => 0.8, 'count' => 20],
            ['id' => 'tg', 'name' => 'Telegram', 'price' => 0.7, 'count' => 20],
            ['id' => 'go', 'name' => 'Google', 'price' => 0.5, 'count' => 30],
            ['id' => 'ig', 'name' => 'Instagram', 'price' => 0.8, 'count' => 20],
            ['id' => 'fb', 'name' => 'Facebook', 'price' => 0.7, 'count' => 25],
            ['id' => 'am', 'name' => 'Amazon', 'price' => 0.5, 'count' => 15],
            ['id' => 'oi', 'name' => 'OpenAI', 'price' => 1.5, 'count' => 10],
            ['id' => 'vk', 'name' => 'VK', 'price' => 0.4, 'count' => 30],
            ['id' => 'tw', 'name' => 'Twitter', 'price' => 0.7, 'count' => 20],
            ['id' => 'tt', 'name' => 'TikTok', 'price' => 0.8, 'count' => 15],
        ];
        return ['success' => true, 'services' => $services];
    }
}