<?php

// Konfigurasi API DummyJSON
// File ini berfungsi sebagai penghubung antara aplikasi dengan REST API DummyJSON.

// URL dasar API DummyJSON
define('API_BASE_URL', 'https://dummyjson.com');

// Fungsi GET data dari API
// Mengambil data dari API menggunakan metode GET

function getApiData($endpoint)
{
    $url = API_BASE_URL . $endpoint;

    // Ambil data dari API
    $response = @file_get_contents($url);

    // Jika API gagal diakses
    if ($response === FALSE) {
        return null;
    }

    // Decode JSON ke array
    return json_decode($response, true);
}

// Fungsi POST data ke API
// Mengirim data ke API menggunakan metode POST

function postApiData($endpoint, $data)
{
    $url = API_BASE_URL . $endpoint;

    // Konfigurasi request HTTP
    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data)
        ]
    ];

    // Membuat context stream
    $context = stream_context_create($options);
    // Mengirim request ke API
    $response = @file_get_contents($url, false, $context);

    // Jika request gagal
    if ($response === FALSE) {
        return null;
    }

    return json_decode($response, true);
}
