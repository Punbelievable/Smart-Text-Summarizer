<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mood = htmlspecialchars($_POST['mood']); // sanitize input

    // Ollama local server
    $apiUrl = "http://localhost:11434/api/generate";

    $prompt = "You are a music curator. Suggest 5 songs for someone feeling \"$mood\". " .
        "Format each as: Number. Song Title - Artist Name. Use popular and recognizable songs. " .
        "Provide only the numbered list, no extra text.";

    $data = [
        "model" => "llama3.1", // Ollama model
        "prompt" => $prompt,
        "stream" => false, // Disable streaming for cleaner response
        "options" => [
            "temperature" => 0.7,
            "max_tokens" => 200
        ]
    ];

    // Send POST request to Ollama
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);


    if ($response === false) {
        echo "<div class='error'>Error: " . curl_error($ch) . "</div>";
    } elseif ($httpCode !== 200) {
        echo "<div class='error'>HTTP Error: $httpCode</div>";
    } else {
        // Handle both streaming and non-streaming responses
        $lines = explode("\n", trim($response));
        $completeResponse = "";
        
        foreach ($lines as $line) {
            if (!empty($line)) {
                $json = json_decode($line, true);
                if ($json && isset($json['response'])) {
                    $completeResponse .= $json['response'];
                }
            }
        }
        
        // If no streaming response found, try parsing as single JSON
        if (empty($completeResponse)) {
            $json = json_decode($response, true);
            if ($json && isset($json['response'])) {
                $completeResponse = $json['response'];
            }
        }

        if (!empty($completeResponse)) {
            displayPlaylist($mood, $completeResponse);
        } else {
            echo "<div class='error'>No valid response received from the AI model.</div>";
        }
    }

    curl_close($ch);
}

function displayPlaylist($mood, $responseText) {
    echo "<div class='playlist-container'>";
    echo "<h2 class='playlist-title'>🎵 Playlist for mood: <span class='mood'>" . strtoupper($mood) . "</span></h2>";
    
    // Clean and parse the response
    $lines = explode("\n", trim($responseText));
    $songs = [];
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line)) {
            // Remove any leading numbers and dots/dashes
            $cleanLine = preg_replace('/^\d+[\.\-\s]*/', '', $line);
            if (!empty($cleanLine) && strpos($cleanLine, '-') !== false) {
                $songs[] = $cleanLine;
            }
        }
    }
    
    if (!empty($songs)) {
        echo "<ol class='song-list'>";
        foreach ($songs as $index => $song) {
            // Split song and artist
            $parts = explode(' - ', $song, 2);
            if (count($parts) == 2) {
                $songTitle = trim($parts[0]);
                $artist = trim($parts[1]);
                echo "<li class='song-item'>";
                echo "<span class='song-title'>$songTitle</span>";
                echo "<span class='artist'>$artist</span>";
                echo "</li>";
            } else {
                echo "<li class='song-item'>" . htmlspecialchars($song) . "</li>";
            }
        }
        echo "</ol>";
    } else {
        echo "<div class='no-songs'>No songs found in the response. Raw response:</div>";
        echo "<pre class='debug'>" . htmlspecialchars($responseText) . "</pre>";
    }
    
    echo "</div>";
}
?>