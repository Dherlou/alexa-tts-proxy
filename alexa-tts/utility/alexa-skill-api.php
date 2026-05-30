<?php

    class AlexaSkillApi {

        private Config $config;

        public function __construct()
        {
            $this->config = new Config();
        }

        public function sendText(string $text): void {
            if (empty($text) === true) {
                return;
            }

            $url = $this->config->get('voice_monkey_webhook_url');
            $data = ['text' => $text];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            if (getenv('DEVELOPMENT_MODE') !== false) {
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            }

            $response = curl_exec($ch);

            if ($response === false) {
                throw new Exception(
                    "Curl Request failed: " . curl_error($ch)
                );
            }
        }
        
    }
