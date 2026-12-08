
<?php

// Konfigurasi API NewsAPI
define('API_KEY', 'MASUKKAN_API_KEY_KAMU');
define('API_URL', 'https://newsapi.org/v2/top-headlines');

// Fungsi mengambil berita dari NewsAPI
function getTechnologyNews()
{
    $url = API_URL . '?' . http_build_query([
        'country' => 'us',
        'category' => 'technology',
        'apiKey' => API_KEY
    ]);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_USERAGENT => 'REST-Client-NewsAPI/1.0'
    ]);

    $response = curl_exec($curl);

    if ($response === false) {
        $error = curl_error($curl);
        curl_close($curl);

        return [
            'status' => 'error',
            'message' => $error
        ];
    }

    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    $data = json_decode($response, true);

    if ($httpCode !== 200) {
        return [
            'status' => 'error',
            'message' => $data['message'] ?? 'Terjadi kesalahan API'
        ];
    }

    return $data;
}
