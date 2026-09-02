<?php
header('Content-Type: application/json; charset=UTF-8');
ignore_user_abort(true);
set_time_limit(0);
$payload = file_get_contents('php://input');

if (!$payload) {
    http_response_code(400);
    exit;
}

http_response_code(200);

// file_put_contents('json.json', $payload);
//chave secreta XjPQ9E4hG0UwIsUW5Uw9WcdQOO9fbIQO

//ID do aplicativo 1310855282014142
?>