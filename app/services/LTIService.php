<?php
namespace App\Services;

class LTIService {

    public function validate(array $data): bool
    {
        $key    = $_ENV['LTI_KEY']    ?? null;
        $secret = $_ENV['LTI_SECRET'] ?? null;

        if (!$key || !$secret) {
            return false;
        }

        if (!isset($data['oauth_consumer_key']) || $data['oauth_consumer_key'] !== $key) {
            return false;
        }

        if (!isset($data['oauth_signature'])) {
            return false;
        }

        $signature = $data['oauth_signature'];
        unset($data['oauth_signature']);

        ksort($data);

        $baseParams = http_build_query($data, '', '&', PHP_QUERY_RFC3986);
        $baseString = implode('&', [
            'POST',
            rawurlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']),
            rawurlencode($baseParams)
        ]);

        $signingKey        = rawurlencode($secret) . '&';
        $expectedSignature = base64_encode(hash_hmac('sha1', $baseString, $signingKey, true));
        return hash_equals($expectedSignature, $signature);
    }
}