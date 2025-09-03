<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mood = htmlspecialchars($_POST['mood']);

    $apiUrl = "http://localhost:11434/api/generate";
    $prompt = "You are a music curator. Suggest 5 songs for someone feeling \"$mood\". " .
              "Format each as: Number. Song Title - Artist Name. Use popular and recognizable songs. " .
              "Provide only the numbered list, no extra text.";

    $data = [
        "model" => "llama3.1",
        "prompt" => $prompt,
        "stream" => false,
        "options" => [
            "temperature" => 0.7,
            "max_tokens" => 200
        ]
    ];

    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your <?= strtoupper($mood) ?> Playlist</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        background: #0a0a0a;
        color: #ffffff;
        min-height: 100vh;
        padding: 2rem 1rem;
        line-height: 1.6;
    }
    
    .container {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .header {
        text-align: center;
        margin-bottom: 3rem;
        padding: 2rem 0;
        border-bottom: 1px solid #333;
    }
    
    .mood-badge {
        display: inline-block;
        background: #6366f1;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1rem;
    }
    
    h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .subtitle {
        color: #a1a1aa;
        font-size: 1.1rem;
    }
    
    .playlist {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .song-item {
        background: #1a1a1a;
        border: 1px solid #333;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .song-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .song-item:hover {
        background: #262626;
        border-color: #6366f1;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
    }
    
    .song-item:hover::before {
        transform: scaleX(1);
    }
    
    .song-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 1rem;
        line-height: 1.4;
    }
    
    .song-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .btn-spotify {
        background: #1db954;
    }
    
    .btn-spotify:hover {
        background: #1ed760;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(29, 185, 84, 0.3);
    }
    
    .btn-youtube {
        background: #ff0000;
    }
    
    .btn-youtube:hover {
        background: #ff3333;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }
    
    .error {
        background: #dc2626;
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        margin: 2rem 0;
        border: 1px solid #ef4444;
    }
    
    .error-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #6366f1;
        text-decoration: none;
        font-weight: 500;
        margin-top: 2rem;
        padding: 0.75rem 1.5rem;
        border: 1px solid #6366f1;
        border-radius: 50px;
        transition: all 0.3s ease;
    }
    
    .back-link:hover {
        background: #6366f1;
        color: white;
        transform: translateY(-1px);
    }
    
    @media (max-width: 640px) {
        body {
            padding: 1rem 0.5rem;
        }
        
        h1 {
            font-size: 2rem;
        }
        
        .song-item {
            padding: 1rem;
        }
        
        .song-actions {
            justify-content: center;
        }
    }
</style>
</head>
<body>
<div class="container">
<?php
    if ($response === false) {
        echo "<div class='error'>
                <div class='error-title'>Connection Error</div>
                <div>Unable to connect to the AI service. Please try again later.</div>
              </div>";
    } elseif ($httpCode !== 200) {
        echo "<div class='error'>
                <div class='error-title'>Service Error</div>
                <div>HTTP Error: $httpCode - Please try again later.</div>
              </div>";
    } else {
        $completeResponse = "";
        foreach (explode("\n", trim($response)) as $line) {
            $line = trim($line);
            if (!empty($line)) {
                $json = json_decode($line, true);
                if ($json && isset($json['response'])) {
                    $completeResponse .= $json['response'];
                }
            }
        }
        if (empty($completeResponse)) {
            $json = json_decode($response, true);
            if ($json && isset($json['response'])) {
                $completeResponse = $json['response'];
            }
        }

        if (!empty($completeResponse)) {
            echo "<div class='header'>
                    <div class='mood-badge'>" . strtoupper($mood) . " MOOD</div>
                    <h1>Your Playlist</h1>
                    <div class='subtitle'>Curated just for your " . htmlspecialchars($mood) . " mood</div>
                  </div>";
            
            $songs = [];
            foreach (explode("\n", trim($completeResponse)) as $line) {
                $cleanLine = preg_replace('/^\d+[\.\-\s]*/', '', trim($line));
                if (!empty($cleanLine)) {
                    $songs[] = $cleanLine;
                }
            }
            
            if (!empty($songs)) {
                echo "<ol class='playlist'>";
                foreach ($songs as $index => $song) {
                    $safeSong = htmlspecialchars($song);
                    echo "<li class='song-item'>
                            <div class='song-title'>" . ($index + 1) . ". $safeSong</div>
                            <div class='song-actions'>
                                <a class='btn btn-spotify' target='_blank' href='https://open.spotify.com/search/" . urlencode($song) . "'>
                                    🎧 Listen on Spotify
                                </a>
                                <a class='btn btn-youtube' target='_blank' href='https://www.youtube.com/results?search_query=" . urlencode($song) . "'>
                                    ▶ Watch on YouTube
                                </a>
                            </div>
                          </li>";
                }
                echo "</ol>";
            } else {
                echo "<div class='error'>
                        <div class='error-title'>No Songs Found</div>
                        <div>Unable to generate playlist. Please try a different mood.</div>
                      </div>";
            }
        } else {
            echo "<div class='error'>
                    <div class='error-title'>Generation Failed</div>
                    <div>No valid response received from AI service.</div>
                  </div>";
        }
    }
?>
    <div style="text-align: center;">
        <a href="javascript:history.back()" class='back-link'>
            ← Generate Another Playlist
        </a>
    </div>
</div>
</body>
</html>
<?php
}
?>
