<?php
session_start();

// Your Gemini API key
$apiKey = "AIzaSyCCSUvObkO_ZYpGaLDTi8SGxK_AFg1bDnY"; // 🔒 keep this secret

// Get user message
$userMessage = $_POST['message'] ?? '';
if (!$userMessage) {
    echo json_encode(['reply' => 'Please send a message.']);
    exit;
}

// Initialize conversation in session
if (!isset($_SESSION['conversation'])) {
    $_SESSION['conversation'] = [];
}

// Add user message to conversation
$_SESSION['conversation'][] = ['role' => 'user', 'text' => $userMessage];

// Prepare API request
$messages = [];
foreach ($_SESSION['conversation'] as $m) {
    $messages[] = [
        'role' => $m['role'],
        'parts' => [['text' => $m['text']]]
    ];
}

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=".$apiKey;
$data = ['contents' => $messages];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($data),
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$botReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Sorry, no response.';

// Add bot reply to conversation
$_SESSION['conversation'][] = ['role' => 'model', 'text' => $botReply];

// Return JSON to frontend
header('Content-Type: application/json');
echo json_encode(['reply' => $botReply]);
