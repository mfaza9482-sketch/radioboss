<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$statsUrl = "http://103.112.189.140:5237/status.xsl";

if (isset($_GET['q'])) {
    switch ($_GET['q']) {
        case 'stream':
            // Redirect langsung - lebih reliable
            header("Location: http://103.112.189.140:5237/stream");
            exit;

        case 'meta':
            $html = @file_get_contents($statsUrl);
           

            if ($html) {
                // Multiple patterns untuk coverage yang lebih baik
                $patterns = [
                    '/Currently playing:\s*<\/td>\s*<td[^>]*>\s*([^<]+)\s*<\/td>/i',
                    '/Currently playing:.*?<td[^>]*>([^<]+)<\/td>/is',
                    '/Currently playing:<[^>]*>([^<]+)<\/td>/i'
                ];

                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $html, $matches)) {
                        $title = trim($matches[1]);
                        break;
                    }
                }
            }

            echo json_encode(["title" => $title]);
            exit;

        default:
            echo json_encode(["error" => "Parameter tidak valid"]);
            exit;
    }
}
