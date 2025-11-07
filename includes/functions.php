<?php
// includes/functions.php
require_once 'config.php';

/**
 * Fungsi untuk mengambil data dari API
 */
function fetchFromAPI($endpoint, $maxPages = 2, $limitPerPage = 25) {
    $baseUrl = "https://api.jikan.moe/v4/";
    $allData = [];

    // Cek apakah endpoint ini adalah detail (contoh: manga/123)
    if (preg_match('/manga\/\d+$/', $endpoint)) {
        // Endpoint detail — ambil sekali saja tanpa pagination
        $url = $baseUrl . $endpoint;
        $response = @file_get_contents($url);

        if ($response === FALSE) {
            return null;
        }

        $data = json_decode($response, true);
        if (isset($data['data'])) {
            return $data; // langsung return hasil tunggal
        } else {
            return null;
        }
    }

    // Endpoint list — pakai pagination & filter
    for ($page = 1; $page <= $maxPages; $page++) {
        $url = $baseUrl . $endpoint . "&page=$page&limit=$limitPerPage";

        $response = @file_get_contents($url);
        if ($response === FALSE) {
            break;
        }

        $data = json_decode($response, true);
        if (!isset($data['data'])) {
            break;
        }

        // Filter konten 18+
        $filtered = array_filter($data['data'], function($manga) {
            if (!isset($manga['genres'])) return true;
            foreach ($manga['genres'] as $genre) {
                $name = strtolower($genre['name']);
                if (in_array($name, ['hentai', 'erotica'])) {
                    return false;
                }
            }
            return true;
        });

        $allData = array_merge($allData, $filtered);
    }

    return ['data' => $allData];
}

function clean($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

?>