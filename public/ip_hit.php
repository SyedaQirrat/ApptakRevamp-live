<?php

// Initialize a cURL session
$curl = curl_init();

// Set the URL for the cURL request
$url = "http://43.231.62.110:8888";

// Set the cURL options
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);  // Return the response as a string

// Execute the cURL request
$response = curl_exec($curl);

// Check for any errors
if ($response === false) {
    $error = curl_error($curl);
    echo "cURL Error: $error";
} else {
    // Display the response
    echo "Response: $response";
}

// Close the cURL session
curl_close($curl);

?>