<?php
// ============================================================
// Chapter 1.4 - Send Data to the Web Browser
// Chapter 1.6 - Utilize Variables
// A utility class to send consistent JSON responses
// ============================================================

class Response {

    // 1.7 - Manipulate Strings: build a JSON string response
    public static function success($message, $data = null) {
        // 1.6 - Variable to hold the response array
        $response = [
            "status"  => "success",
            "message" => $message,
        ];

        // Only add data key if data was provided
        if ($data !== null) {
            $response["data"] = $data;
        }

        // 1.4 - Send data to browser as JSON
        echo json_encode($response);
        exit();
    }

    public static function error($message, $code = 400) {
        // Set the HTTP response code
        http_response_code($code);

        $response = [
            "status"  => "error",
            "message" => $message,
        ];

        // 1.4 - Send error data to browser
        echo json_encode($response);
        exit();
    }

    // Redirect to a different page (used after login/logout)
    public static function redirect($url) {
        header("Location: " . $url);
        exit();
    }
}
?>
