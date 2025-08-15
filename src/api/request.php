<?php

namespace App;

// supports only get for now
function request($url,  $params)
{
    $handle = curl_init($url . '?' . http_build_query($params));
    curl_setopt($handle, CURLOPT_RETURNTRANSFER, 1);

    $response = curl_exec($handle);

    if (curl_errno($handle)) {
        return 'cURL error: ' . curl_error($handle);
    }

    curl_close($handle);

    return $response;
}
