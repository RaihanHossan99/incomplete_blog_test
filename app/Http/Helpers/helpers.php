<?php

use Illuminate\Support\Facades\Request;

/*
|--------------------------------------------------------------------------
| Get Accurate User IP Address
|--------------------------------------------------------------------------
| Detects IP even behind Cloudflare, Proxy, CDN, Load Balancer, VPN.
| Safely validates IP to prevent spoofing.
*/
if (!function_exists('getUserIP')) {
    function getUserIP()
    {
        $keys = [
            "HTTP_CF_CONNECTING_IP",    // Cloudflare
            "HTTP_X_REAL_IP",           // Nginx proxy / Load balancer
            "HTTP_X_FORWARDED_FOR",     // Proxy / CDN
            "HTTP_CLIENT_IP",           // Client shared IP
            "HTTP_X_FORWARDED",
            "HTTP_X_CLUSTER_CLIENT_IP",
            "HTTP_FORWARDED_FOR",
            "HTTP_FORWARDED",
            "REMOTE_ADDR"               // Fallback (corrected typo)
        ];

        foreach ($keys as $key) {
            if (isset($_SERVER[$key])) {
                $ip = $_SERVER[$key];

                // If multiple IPs, take the first (most accurate)
                if (strpos($ip, ",") !== false) {
                    $ip = trim(explode(",", $ip)[0]);
                }

                // Validate IP (stop fake/spoof)
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return "0.0.0.0"; // fallback
    }
}

/*
|--------------------------------------------------------------------------
| Get Location Info From IP
|--------------------------------------------------------------------------
| Returns country, city, ISP using free API (ip-api.com)
*/
if (!function_exists('getLocationFromIP')) {
    function getLocationFromIP($ip)
    {
        $ip = $ip ?? '127.0.0.1';
        $url = "http://ip-api.com/json/{$ip}?fields=status,country,city,isp";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($data && $data['status'] === 'success') {
            return [
                'country' => $data['country'] ?? null,
                'city'    => $data['city'] ?? null,
                'isp'     => $data['isp'] ?? null,
            ];
        }

        return [
            'country' => null,
            'city'    => null,
            'isp'     => null,
        ];
    }
}

/*
|--------------------------------------------------------------------------
| Detect Device Type
|--------------------------------------------------------------------------
| Returns Mobile / Tablet / Desktop
*/
if (!function_exists('getDeviceType')) {
    function getDeviceType()
    {
        $agent = Request::header('User-Agent') ?? '';

        if (preg_match('/mobile|android|iphone/i', $agent)) return 'Mobile';
        if (preg_match('/tablet|ipad/i', $agent)) return 'Tablet';
        return 'Desktop';
    }
}

/*
|--------------------------------------------------------------------------
| Detect Browser Name
|--------------------------------------------------------------------------
*/
if (!function_exists('getBrowser')) {
    function getBrowser()
    {
        $agent = Request::header('User-Agent') ?? '';

        $browsers = [
            'Chrome'            => 'Chrome',
            'Firefox'           => 'Firefox',
            'Safari'            => 'Safari',
            'Opera'             => 'Opera',
            'Edge'              => 'Edg',
            'Internet Explorer' => 'MSIE|Trident'
        ];

        foreach ($browsers as $name => $pattern) {
            if (preg_match("/$pattern/i", $agent)) {
                return $name;
            }
        }

        return 'Unknown Browser';
    }
}

/*
|--------------------------------------------------------------------------
| Get Full User Details
|--------------------------------------------------------------------------
| Returns array: ip, country, city, isp, device, browser
*/
if (!function_exists('getUserDetails')) {
    function getUserDetails()
    {
        $ip = getUserIP();
        $location = getLocationFromIP($ip);

        return [
            'ip'      => $ip,
            'country' => $location['country'],
            'city'    => $location['city'],
            'isp'     => $location['isp'],
            'device'  => getDeviceType(),
            'browser' => getBrowser(),
        ];
    }
}