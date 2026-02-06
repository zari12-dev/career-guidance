<?php
// Adzuna API Configuration
define('ADZUNA_APP_ID', 'adb9e2ef');
define('ADZUNA_APP_KEY', '63c1685961210746b907f82bfd6991a0');
define('ADZUNA_BASE_URL', 'https://api.adzuna.com/v1/api/jobs');

// Country codes for Adzuna
$adzuna_countries = [
    'gb' => 'United Kingdom',
    'us' => 'United States',
    'ca' => 'Canada',
    'au' => 'Australia',
    'de' => 'Germany',
    'fr' => 'France'
];

// Job categories
$job_categories = [
    'it-jobs' => 'IT & Technology',
    'engineering-jobs' => 'Engineering',
    'sales-jobs' => 'Sales',
    'marketing-jobs' => 'Marketing',
    'accounting-jobs' => 'Accounting & Finance',
    'hr-jobs' => 'Human Resources',
    'healthcare-jobs' => 'Healthcare',
    'education-jobs' => 'Education'
];

// Adzuna API function
function searchAdzunaJobs($keywords, $location, $country, $category, $results_per_page = 20) {
    $base_url = ADZUNA_BASE_URL . "/{$country}/search/1";
    
    $query_params = [
        'app_id' => ADZUNA_APP_ID,
        'app_key' => ADZUNA_APP_KEY,
        'results_per_page' => $results_per_page,
        'what' => $keywords,
        'where' => $location,
        'content-type' => 'application/json'
    ];

    if (!empty($category)) {
        $query_params['category'] = $category;
    }

    $url = $base_url . '?' . http_build_query($query_params);
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => [
            'User-Agent: CareerGuidanceApp/1.0'
        ]
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        throw new Exception('cURL error: ' . $error);
    }

    if ($http_code !== 200) {
        throw new Exception('HTTP error: ' . $http_code);
    }

    $data = json_decode($response, true);
    
    if (!isset($data['results'])) {
        return [];
    }

    return $data['results'];
}
?>