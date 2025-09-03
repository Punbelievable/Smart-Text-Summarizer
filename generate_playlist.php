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
        // Handle Ollama's streaming response format
        $completeResponse = "";
        $lines = explode("\n", trim($response));

        // Parse each line as JSON (streaming format)
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line)) {
                $json = json_decode($line, true);
                if ($json && isset($json['response'])) {
                    $completeResponse .= $json['response'];
                }
            }
        }

        // If streaming parsing didn't work, try single JSON
        if (empty($completeResponse)) {
            $json = json_decode($response, true);
            if ($json && isset($json['response'])) {
                $completeResponse = $json['response'];
            }
        }

        // Display results
        if (!empty($completeResponse)) {
            echo "<h2>🎵 Playlist for mood: " . strtoupper($mood) . "</h2>";

            // Clean up the response and extract songs
            $lines = explode("\n", trim($completeResponse));
            $songs = [];

            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    // Remove leading numbers and clean up
                    $cleanLine = preg_replace('/^\d+[\.\-\s]*/', '', $line);
                    if (!empty($cleanLine)) {
                        $songs[] = $cleanLine;
                    }
                }
            }

            if (!empty($songs)) {
                echo "<ol>";
                foreach ($songs as $song) {
                    $safeSong = htmlspecialchars($song);

                    echo "<li>$safeSong<br>";

                    // Spotify search link
                    echo "<a target='_blank' href='https://open.spotify.com/search/"
                        . urlencode($song) . "'>🎧 Listen on Spotify</a>";

                    // YouTube search link
                    echo " | <a target='_blank' href='https://www.youtube.com/results?search_query="
                        . urlencode($song) . "'>▶ Watch on YouTube</a>";

                    echo "</li>";
                }
                echo "</ol>";
            } else {
                echo "<p>No songs found. Raw response:</p>";
                echo "<pre>" . htmlspecialchars($completeResponse) . "</pre>";
            }
        } else {
            echo "<p style='color:red;'>No valid response received.</p>";
            echo "<p>Debug - Raw response:</p>";
            echo "<pre>" . htmlspecialchars($response) . "</pre>";
        }
    }

    curl_close($ch);
}
?>