<?php
// SendMessageController - SSE Streaming Response

$response = new StreamedResponse();
$response->headers->set('Content-Type', 'text/event-stream');
$response->headers->set('Cache-Control', 'no-cache');
$response->headers->set('X-Accel-Buffering', 'no');  // Disable nginx buffering

$response->setCallback(function () use ($contextData, $history) {
    // 1. Send sources first
    echo "event: sources\n";
    echo "data: " . json_encode($contextData['sources']) . "\n\n";
    flush();

    // 2. Stream AI response token by token
    foreach ($this->openAi->generateStreamingCompletion($history) as $chunk) {
        echo "event: message\n";
        echo "data: " . json_encode(['content' => $chunk]) . "\n\n";
        flush();
    }

    // 3. Signal completion
    echo "event: done\n";
    echo "data: {\"status\":\"complete\"}\n\n";
    flush();
});

return $response;
