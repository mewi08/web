<?php
class LTIService {

    public function validate($data)
    {
        $key    = $_ENV['LTI_KEY'];
        $secret = $_ENV['LTI_SECRET'];

        if (!isset($data['oauth_consumer_key']) || $data['oauth_consumer_key'] !== $key) {
            return false;
        }

        if (!isset($data['oauth_signature'])) {
            return false;
        }

        return true; 
    }
}