<?php

    class Config {

        private array $config = [];

        public function __construct()
        {
            $secrets_file = "/etc/alexa-tts/secrets.json";
            $parsedConfig = json_decode(file_get_contents($secrets_file), true);

            if ($parsedConfig === null) {
                throw new Exception("Could not load or parse the config file.");
            }

            $this->config = $parsedConfig;
        }

        public function get(string $key): string
        {
            $value = $this->config[$key] ?? null;

            if ($value === null) {
                throw new Exception("The config file is missing the following property: " . $key);
            }

            return $value;
        }

    }
