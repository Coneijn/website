<?php
function sendToLeadConnector($contactData) {
    $token = 'pit-706e3c02-9a17-45e7-b4d0-f56879163544';
    $locationId = 'U88m4XAUqCshA1loLwuB';
    
    $postData = http_build_query([
        'email' => $contactData['email'],
        'firstName' => $contactData['firstName'],
        'lastName' => $contactData['lastName'],
        'phone' => $contactData['phone'],
        'locationId' => $locationId
    ]);

    $options = [
        'http' => [
            'header' => "Authorization: Bearer $token\r\n" .
                        "Version: 2021-07-28\r\n" .
                        "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => $postData
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents('https://services.leadconnectorhq.com/contacts', false, $context);
    
    return $result !== FALSE ? json_decode($result, true) : false;
}
function addLeadConnectorTag($contactId, $tag) {
    $token = 'pit-706e3c02-9a17-45e7-b4d0-f56879163544';
    
    $postData = json_encode([
        'tags' => [$tag]
    ]);

    $options = [
        'http' => [
            'header' => "Authorization: Bearer $token\r\n" .
                        "Version: 2021-07-28\r\n" .
                        "Content-type: application/json\r\n",
            'method' => 'POST',
            'content' => $postData
        ]
    ];

    $context = stream_context_create($options);
    $url = "https://services.leadconnectorhq.com/contacts/$contactId/tags";
    $result = file_get_contents($url, false, $context);
    
    return $result !== FALSE ? json_decode($result, true) : false;
}

?>