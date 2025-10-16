<?php
/**
 * TransExpress Cities API Client
 * Fetches cities and districts from TransExpress API
 */

class TransExpressCityAPI {
    private $baseUrl = 'https://portal.transexpress.lk/api';
    
    /**
     * Get all districts - Try multiple possible endpoints
     */
    public function getDistricts() {
        // Try different possible endpoints for districts
        $possibleEndpoints = [
            '/districts',
            '/district',
            '/locations/districts',
            '/admin/districts'
        ];
        
        foreach ($possibleEndpoints as $endpoint) {
            $url = $this->baseUrl . $endpoint;
            $result = $this->makeRequest($url);
            if ($result !== false && !empty($result)) {
                return $result;
            }
        }
        
        // If no districts endpoint works, try to get districts from cities data
        return $this->getDistrictsFromCities();
    }
    
    /**
     * Extract districts from cities data (fallback method)
     */
    private function getDistrictsFromCities() {
        $districts = [];
        
        // Try to get cities for district IDs 1-25 (Sri Lanka typically has 25 districts)
        for ($i = 1; $i <= 25; $i++) {
            echo "Checking district ID: $i\n";
            $cities = $this->getCitiesByDistrict($i);
            
            if ($cities && is_array($cities) && count($cities) > 0) {
                // Extract district info if available in cities data
                $districtInfo = [
                    'id' => $i,
                    'name' => "District $i",
                    'city_count' => count($cities)
                ];
                
                // Try to get district name from first city if available
                if (isset($cities[0]['district_name'])) {
                    $districtInfo['name'] = $cities[0]['district_name'];
                } elseif (isset($cities[0]['district'])) {
                    $districtInfo['name'] = $cities[0]['district'];
                }
                
                $districts[] = $districtInfo;
            }
        }
        
        return $districts;
    }
    
    /**
     * Get cities by district ID
     * @param int $districtId
     * @return array|false
     */
    public function getCitiesByDistrict($districtId) {
        $url = $this->baseUrl . '/cities?district_id=' . $districtId;
        return $this->makeRequest($url);
    }
    
    /**
     * Get all cities (if supported by API)
     */
    public function getAllCities() {
        $url = $this->baseUrl . '/cities';
        return $this->makeRequest($url);
    }
    
    /**
     * Make HTTP request to API
     * @param string $url
     * @return array|false
     */
    private function makeRequest($url) {
        // Initialize cURL
        $ch = curl_init();
        
        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: PHP-TransExpress-Client/1.0'
            ],
            CURLOPT_SSL_VERIFYPEER => false, // Changed to false for testing
            CURLOPT_SSL_VERIFYHOST => 0      // Changed to 0 for testing
        ]);
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        
        curl_close($ch);
        
        // Check for cURL errors
        if ($error) {
            // Don't echo errors for district discovery, just return false
            if (strpos($url, 'districts') === false) {
                echo "cURL Error: " . $error . "\n";
            }
            return false;
        }
        
        // Check HTTP response code
        if ($httpCode !== 200) {
            // Don't echo errors for district discovery, just return false
            if (strpos($url, 'districts') === false) {
                echo "HTTP Error: " . $httpCode . " for URL: " . $url . "\n";
                if ($response) {
                    echo "Response: " . $response . "\n";
                }
            }
            return false;
        }
        
        // Decode JSON response
        $data = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            if (strpos($url, 'districts') === false) {
                echo "JSON Decode Error: " . json_last_error_msg() . "\n";
            }
            return false;
        }
        
        return $data;
    }
    
    /**
     * Display districts in a formatted way
     * @param array $districts
     */
    public function displayDistricts($districts) {
        if (!$districts || !is_array($districts)) {
            echo "No districts data available.\n";
            return;
        }
        
        echo "Districts of Sri Lanka:\n";
        echo str_repeat("=", 60) . "\n";
        echo sprintf("%-5s %-30s %-15s\n", "ID", "District Name", "Cities Count");
        echo str_repeat("-", 60) . "\n";
        
        foreach ($districts as $district) {
            if (is_array($district)) {
                $id = isset($district['id']) ? $district['id'] : 'N/A';
                $name = isset($district['name']) ? $district['name'] : 
                       (isset($district['district_name']) ? $district['district_name'] : 'Unknown');
                $cityCount = isset($district['city_count']) ? $district['city_count'] : 
                           (isset($district['cities_count']) ? $district['cities_count'] : 'N/A');
                
                echo sprintf("%-5s %-30s %-15s\n", $id, $name, $cityCount);
            }
        }
        echo str_repeat("=", 60) . "\n";
        echo "Total Districts: " . count($districts) . "\n\n";
    }
    
    /**
     * Display cities in a formatted way
     * @param array $cities
     */
    public function displayCities($cities) {
        if (!$cities) {
            echo "No cities data available.\n";
            return;
        }
        
        echo "Cities:\n";
        echo str_repeat("-", 50) . "\n";
        
        foreach ($cities as $index => $city) {
            if (is_array($city)) {
                echo ($index + 1) . ". ";
                if (isset($city['name'])) {
                    echo $city['name'];
                } elseif (isset($city['city_name'])) {
                    echo $city['city_name'];
                } else {
                    echo json_encode($city);
                }
                echo "\n";
            } else {
                echo ($index + 1) . ". " . $city . "\n";
            }
        }
        echo str_repeat("-", 50) . "\n";
        echo "Total Cities: " . count($cities) . "\n\n";
    }
    
    /**
     * Get comprehensive district and city information
     */
    public function getCompleteLocationData() {
        echo "=== Fetching Complete Location Data ===\n\n";
        
        $locationData = [];
        
        // Try to get all districts first
        echo "1. Attempting to fetch districts...\n";
        $districts = $this->getDistricts();
        
        if ($districts && count($districts) > 0) {
            echo "Found " . count($districts) . " districts\n\n";
            $this->displayDistricts($districts);
            
            // Get cities for each district
            foreach ($districts as $district) {
                $districtId = isset($district['id']) ? $district['id'] : null;
                if ($districtId) {
                    echo "Getting cities for " . $district['name'] . " (ID: $districtId):\n";
                    $cities = $this->getCitiesByDistrict($districtId);
                    if ($cities) {
                        $this->displayCities($cities);
                        $locationData[$districtId] = [
                            'district' => $district,
                            'cities' => $cities
                        ];
                    }
                }
            }
        } else {
            echo "Could not fetch districts directly. Trying alternative method...\n\n";
            
            // Fallback: Check each district ID individually
            for ($i = 1; $i <= 25; $i++) {
                echo "Checking District ID: $i\n";
                $cities = $this->getCitiesByDistrict($i);
                
                if ($cities && is_array($cities) && count($cities) > 0) {
                    echo "✓ District $i has " . count($cities) . " cities\n";
                    $this->displayCities($cities);
                    
                    $locationData[$i] = [
                        'district' => ['id' => $i, 'name' => "District $i"],
                        'cities' => $cities
                    ];
                } else {
                    echo "✗ District $i has no cities or doesn't exist\n";
                }
                echo "\n";
            }
        }
        
        return $locationData;
    }
}

// Usage Example
try {
    $api = new TransExpressCityAPI();
    
    echo "=== TransExpress Cities API Client ===\n\n";
    
    // Get complete location data (all 25 districts)
    $locationData = $api->getCompleteLocationData();
    
    // Summary
    echo "\n=== SUMMARY ===\n";
    echo "Districts with cities found: " . count($locationData) . "\n";
    
    $totalCities = 0;
    foreach ($locationData as $data) {
        if (isset($data['cities']) && is_array($data['cities'])) {
            $totalCities += count($data['cities']);
        }
    }
    echo "Total cities found: $totalCities\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Enhanced Command line interface
if (php_sapi_name() === 'cli' && isset($argv[1])) {
    $api = new TransExpressCityAPI();
    $command = $argv[1];
    
    switch ($command) {
        case 'districts':
            echo "Getting all districts:\n";
            $districts = $api->getDistricts();
            if ($districts) {
                $api->displayDistricts($districts);
            }
            break;
            
        case 'district':
            if (isset($argv[2]) && is_numeric($argv[2])) {
                $districtId = intval($argv[2]);
                echo "Getting cities for district $districtId:\n";
                $cities = $api->getCitiesByDistrict($districtId);
                if ($cities) {
                    $api->displayCities($cities);
                }
            } else {
                echo "Usage: php trans_city.php district <district_id>\n";
            }
            break;
            
        case 'all':
            echo "Getting all cities:\n";
            $cities = $api->getAllCities();
            if ($cities) {
                $api->displayCities($cities);
            }
            break;
            
        case 'complete':
            $api->getCompleteLocationData();
            break;
            
        default:
            echo "Available commands:\n";
            echo "  php trans_city.php districts                   - Get all districts\n";
            echo "  php trans_city.php district <district_id>     - Get cities by district\n";
            echo "  php trans_city.php all                        - Get all cities\n";
            echo "  php trans_city.php complete                   - Get complete location data\n";
            break;
    }
}
?>