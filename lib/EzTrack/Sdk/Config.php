<?php
namespace EzTrack\Sdk;

class Config
{
    private $apiKey;
    private $apiUrl;
    private $timeout = 30;
    private $debug = false;
    
    public function __construct($apiKey = null, $apiUrl = null)
    {
        $envApiKey = getenv('EZTRACK_API_KEY') ?: null;
        $envApiUrl = getenv('EZTRACK_BASE_URL') ?: null;

        $this->apiKey = $apiKey ?: $envApiKey;
        $this->apiUrl = $apiUrl ?: $envApiUrl ?: 'http://localhost:8000/local-fleet-api.php';
    }
    
    public function setApiKey($apiKey)
    {
        $this->apiKey = $apiKey;
        return $this;
    }
    
    public function getApiKey()
    {
        return $this->apiKey;
    }
    
    public function setApiUrl($apiUrl)
    {
        $this->apiUrl = $apiUrl;
        return $this;
    }
    
    public function getApiUrl()
    {
        return $this->apiUrl;
    }
    
    public function setTimeout($timeout)
    {
        $this->timeout = $timeout;
        return $this;
    }
    
    public function getTimeout()
    {
        return $this->timeout;
    }
    
    public function setDebug($debug)
    {
        $this->debug = (bool)$debug;
        return $this;
    }
    
    public function getDebug()
    {
        return $this->debug;
    }
}
