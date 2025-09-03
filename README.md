# 🎵 Mood-based Playlist Generator

[![Ollama](https://img.shields.io/badge/Ollama-black?logo=ollama)](https://ollama.com)
[![PHP](https://img.shields.io/badge/PHP-8.0-blue?logo=php)](https://www.php.net/)

This project generates a playlist of songs based on your current **mood** using the **Ollama AI server**.  
The backend is written in **PHP**, and it integrates **Spotify** and **YouTube** links for each recommended track.

---

## 📦 Prerequisites

Before running the project, make sure you have the following installed:

- [PHP](https://www.php.net/downloads) (≥ 8.0 recommended)  
- [Ollama](https://ollama.com/download) installed on your machine  
- A model pulled into Ollama (e.g. `llama3.1`)  
- (Optional) Spotify developer credentials if you want embedded players  

---

## ⚡ Setup Ollama

1. Install Ollama from [ollama.com/download](https://ollama.com/download).  
2. Start the Ollama server:

   ```bash
   ollama serve
3. Pull the model you want to use (e.g. llama3.1):
   ```bash
   ollama pull llama3.1
4. By default, Ollama will run on:
   ```bash
   http://localhost:11434

---

## ⚙️ Project Setup

1. Clone this repository:
  ```bash
  git clone https://github.com/your-username/mood-playlist-generator.git
  cd mood-playlist-generator
  ```


## ▶️ Running the PHP Server

If you’re using PHP’s built-in server, run:
  ```bash
  php -S localhost:8000
  ```

Then open in your browser:
  ```bash
  http://localhost:8000
  ```

---

## 🎶 Usage

1. Enter your mood into the form.

2. The app will send the request to the Ollama server.

3. Ollama returns 5 recommended songs.

4. Songs are displayed with clickable Spotify and YouTube links.

## 🛠 Example

Input:
  ```bash
  Mood: happy
  ```

Output:

🎵 Playlist with 5 songs

Each song has links to Spotify and YouTube

---

## 📌 Notes

1. If Ollama doesn’t respond, check that ollama serve is running.
2. You can change the model in the PHP code ("model" => "llama3.1").
