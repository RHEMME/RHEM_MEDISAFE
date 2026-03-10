<?php
// ai_logic.php - Now converted to a Medical Database Search

function searchWideMedicine($medicineName) {
    $url = "https://rxnav.nlm.nih.gov/REST/approximateTerm.json?term=" . urlencode($medicineName) . "&maxEntries=5";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    $results = [];

    if (isset($data['approximateGroup']['candidate'])) {
        foreach ($data['approximateGroup']['candidate'] as $candidate) {
            // Check every possible key to avoid "Undefined array key"
            $finalName = $candidate['name'] ?? $candidate['rxcuiName'] ?? $candidate['conceptName'] ?? "Unknown Medicine";
            
            // Always return an array with 'name' and 'image'
            $results[] = [
                "name" => $finalName,
                "image" => "https://source.unsplash.com/400x300/?" . urlencode($finalName) . ",medicine"
            ];
        }
    }
    return $results;
}