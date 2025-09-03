<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎵 AI Mood Playlist Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #0f0f23;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            line-height: 1.6;
        }
        
        .container {
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        .header {
            margin-bottom: 48px;
        }
        
        h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .subtitle {
            font-size: 1.125rem;
            color: #a0a0a0;
            font-weight: 400;
        }
        
        .form-container {
            background: #1a1a2e;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border: 1px solid #2a2a3e;
        }
        
        .form-group {
            margin-bottom: 24px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 1rem;
            font-weight: 500;
            color: #e0e0e0;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #2a2a3e;
            border-radius: 12px;
            font-size: 1rem;
            background-color: #16213e;
            color: #ffffff;
            outline: none;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus {
            border-color: #4ecdc4;
            box-shadow: 0 0 0 3px rgba(78, 205, 196, 0.1);
        }
        
        input[type="text"]::placeholder {
            color: #6a6a6a;
        }
        
        .button-container {
            text-align: center;
        }
        
        button {
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4);
            color: white;
            padding: 16px 32px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3);
            min-width: 200px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(255, 107, 107, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .features {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 20px;
        }
        
        .feature {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .feature-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }
        
        .feature-text {
            font-size: 0.9rem;
            color: #b0b0b0;
        }
        
        /* Loading overlay */
        #loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 15, 35, 0.95);
            z-index: 999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        
        .spinner {
            width: 80px;
            height: 80px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-top: 4px solid #4ecdc4;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 24px;
        }
        
        .loading-text {
            font-size: 1.2rem;
            color: #ffffff;
            font-weight: 500;
        }
        
        .loading-subtext {
            font-size: 1rem;
            color: #a0a0a0;
            margin-top: 8px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive design */
        @media (max-width: 600px) {
            h1 {
                font-size: 2.5rem;
            }
            
            .form-container {
                padding: 30px 20px;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script>
        function showLoading() {
            document.getElementById('loading').style.display = 'flex';
        }
        
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('mood');
            const suggestions = ['happy', 'sad', 'energetic', 'chill', 'romantic', 'focused', 'nostalgic', 'upbeat'];
            
            input.addEventListener('focus', function() {
                if (!this.value) {
                    const randomSuggestion = suggestions[Math.floor(Math.random() * suggestions.length)];
                    this.placeholder = `e.g., ${randomSuggestion}`;
                }
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎵 AI Mood Playlist Generator</h1>
            <p class="subtitle">Discover the perfect soundtrack for your current vibe</p>
        </div>
        
        <div class="form-container">
            <form action="generate_playlist.php" method="post" onsubmit="showLoading()">
                <div class="form-group">
                    <label for="mood">What's your mood right now?</label>
                    <input type="text" id="mood" name="mood" placeholder="e.g., happy, melancholic, pumped up..." required>
                </div>
                
                <div class="button-container">
                    <button type="submit">✨ Generate My Playlist</button>
                </div>
            </form>
        </div>
        
        <div class="features">
            <div class="feature">
                <div class="feature-icon">🎯</div>
                <div class="feature-text">Mood-based matching</div>
            </div>
            <div class="feature">
                <div class="feature-icon">🤖</div>
                <div class="feature-text">AI-powered curation</div>
            </div>
            <div class="feature">
                <div class="feature-icon">🎶</div>
                <div class="feature-text">Personalized playlists</div>
            </div>
        </div>
    </div>
    
    <div id="loading">
        <div class="spinner"></div>
        <div class="loading-text">Creating your perfect playlist...</div>
        <div class="loading-subtext">Analyzing your mood and finding the best tracks</div>
    </div>
</body>
</html>