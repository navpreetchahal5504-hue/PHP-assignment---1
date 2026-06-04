<?php 
$url = "https://api.thecatapi.com/v1/images/search?limit=6&has_breeds=1";

$response = file_get_contents($url);
if ($response === FALSE) {
    echo json_encode(["error" => "API request failed"]);
} else {
    echo $response;
}

?>