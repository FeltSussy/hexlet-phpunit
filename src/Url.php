<?php

namespace Php\Package;

require_once '../vendor/autoload.php';

class Url
{
    private $url;
    private $queryParams;

    public function __construct($url)
    {
        $this->url = parse_url($url);
        $this->queryParams = [];

        if (isset($this->url['query'])) {
            parse_str($this->url['query'], $this->queryParams);
        }
    }
  
    public function getScheme()
    {
        return $this->url['scheme'];
    }
  
    public function getHostName()
    {
        return $this->url['host'];
    }
  
    public function getQueryParams()
    {
        return $this->queryParams;
    }
  
    public function getQueryParam($key, $defaultValue = null)
    {
        return $this->queryParams[$key] ?? $defaultValue;
    }
  
    public function equals(Url $url)
    {
        return $this == $url;
    }
}

$url = new Url('https://google.com:80?a=b&c=d&lala=value');
print_r($url->getQueryParam('c'));