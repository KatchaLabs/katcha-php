<?php

namespace Katcha;

use GuzzleHttp\Exception\GuzzleException;
use Katcha\Adapter\Http;

class Katcha
{
    /**
     * Script Url
     * @var string
     */
    protected const SCRIPT_URL = 'https://widget.katcha.eu/1/api.js';

    /**
     * User Site Key
     * @var string
     */
    protected $site_key;

    /**
     * User Secret Key
     * @var string
     */
    protected $secret_key;

    /**
     * Widget Color
     * @var string
     */
    protected $color;

    /**
     * Widget Language
     * @var string
     */
    protected $lang;

    /**
     * Widget size (invisible or normal)
     * @var string
     */
    protected $size;

    /**
     * Widget theme
     * @var string
     */
    protected $theme;

    /**
     * Callback function name after challenge is solved
     * @var string
     */
    protected $callback;

    /**
     * Http Adapter
     * @var Http
     */
    protected $http;

    protected $verify_url;

    /**
     * Katcha Constructor
     * @param string $site_key
     * @param string $secret_key
     * @param array $options
     */
    public function __construct(string $site_key, string $secret_key, array $options = [])
    {
        $this->site_key = $site_key;
        $this->secret_key = $secret_key;
        $this->color = $options['color'] ?? 'normal';
        $this->lang = $options['lang'] ?? 'fa';
        $this->size = $options['size'] ?? 'normal';
        $this->theme = $options['theme'] ?? 'light';
        $this->callback = $options['callback'] ?? '';
        $this->verify_url = $options['verify_url'] ?? (getenv('KATCHA_VERIFY_URL') ?: '');
        $this->http = new Http($this->site_key, $this->secret_key, '');
    }

    /**
     * Get Katcha Script
     * @return string
     */
    public function getScript(): string
    {
        return sprintf('<script src="%s" async defer></script>', self::SCRIPT_URL);
    }

    /**
     * Get Katcha Widget
     * @return string
     */
    public function getWidget(array $options = []): string
    {
        $escape = static function (string $value): string {
            return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        return sprintf(
            '<div class="katcha" data-site-key="%s" data-color="%s" data-lang="%s" data-size="%s" data-theme="%s" data-callback="%s"></div>',
            $escape($this->site_key),
            $escape($options['color'] ?? $this->color),
            $escape($options['lang'] ?? $this->lang),
            $escape($options['size'] ?? $this->size),
            $escape($options['theme'] ?? $this->theme),
            $escape($options['callback'] ?? $this->callback)
        );
    }

    /**
     * Verify Captcha challenge id
     * @param string $challenge_id
     * @return bool
     */
    public function verify(string $challenge_id): bool
    {
        $endpoint = parse_url($this->verify_url);
        if (($endpoint['scheme'] ?? '') !== 'https' || empty($endpoint['host']) ||
            isset($endpoint['user']) || isset($endpoint['pass']) || trim($challenge_id) === '' ||
            trim($this->site_key) === '' || trim($this->secret_key) === '') {
            return false;
        }

        try {
            $response = $this->http->submit($this->verify_url, $challenge_id);
        } catch (GuzzleException | \InvalidArgumentException $e) {
            return false;
        }
        return ($response['success'] ?? false) === true;
    }
}
