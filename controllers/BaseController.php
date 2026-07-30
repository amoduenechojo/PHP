<?php

require_once "exceptions/ValidationException.php";

abstract class BaseController
{
    protected function jsonResponse($statusCode, $payload)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($payload);
    }

    protected function getRequestBody()
    {
        $body = json_decode(file_get_contents("php://input"), true);
        return is_array($body) ? $body : [];
    }

    protected function handle(callable $action)
    {
        try {
            $action();
        } catch (ValidationException $e) {
            $this->jsonResponse(400, ['success' => false, 'message' => $e->getMessage()]);
        } catch (PDOException $e) {
            $this->jsonResponse(500, ['success' => false, 'message' => 'A database error occurred.']);
        }
    }
}
