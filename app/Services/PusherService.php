<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PusherService
{
    private $appId;
    private $key;
    private $secret;
    private $cluster;
    private $useTLS;

    public function __construct()
    {
        $this->appId = env('PUSHER_APP_ID');
        $this->key = env('PUSHER_APP_KEY');
        $this->secret = env('PUSHER_APP_SECRET');
        $this->cluster = env('PUSHER_APP_CLUSTER', 'us2');
        $this->useTLS = env('PUSHER_USE_TLS', true);
    }

    /**
     * Trigger an event on a channel
     */
    public function trigger($channel, $event, $data)
    {
        if (!$this->isConfigured()) {
            \Log::warning('Pusher not configured, skipping broadcast');
            return false;
        }

        $url = $this->getApiUrl() . '/apps/' . $this->appId . '/events';
        
        $body = [
            'name' => $event,
            'data' => json_encode($data), // Pusher API expects data as JSON string
            'channels' => [$channel]
        ];

        // Use Pusher's signature-based authentication
        $timestamp = time();
        $bodyString = json_encode($body);
        $stringToSign = "POST\n/apps/{$this->appId}/events\nauth_key={$this->key}&auth_timestamp={$timestamp}&auth_version=1.0&body_md5=" . md5($bodyString) . "\n" . $bodyString;
        $signature = hash_hmac('sha256', $stringToSign, $this->secret);
        
        $urlWithAuth = $url . "?auth_key={$this->key}&auth_timestamp={$timestamp}&auth_version=1.0&body_md5=" . md5($bodyString) . "&auth_signature={$signature}";

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post($urlWithAuth, $body);

            if ($response->successful()) {
                \Log::info('Pusher event triggered successfully', [
                    'channel' => $channel,
                    'event' => $event
                ]);
                return $response->json();
            } else {
                \Log::error('Pusher API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'url' => $url,
                    'body_data' => $body
                ]);
                return false;
            }
        } catch (\Exception $e) {
            \Log::error('Pusher trigger failed', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Check if Pusher is properly configured
     */
    private function isConfigured()
    {
        return !empty($this->appId) && !empty($this->key) && !empty($this->secret);
    }

    /**
     * Get the Pusher API URL
     */
    private function getApiUrl()
    {
        $protocol = $this->useTLS ? 'https' : 'http';
        // Try main API endpoint first, fallback to cluster-specific if needed
        return $protocol . '://api.pusherapp.com';
    }

    /**
     * Get Pusher configuration for JavaScript client
     */
    public function getConfig()
    {
        return [
            'key' => $this->key,
            'cluster' => $this->cluster,
            'useTLS' => $this->useTLS,
            'enabled' => $this->isConfigured()
        ];
    }
}
