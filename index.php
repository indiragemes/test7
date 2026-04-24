<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday Tirta Kusuma!</title>
    <style>
        :root { --primary: #ff6b6b; --background: #fff5f5; --text: #4a4a4a; }
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: var(--background); color: var(--text); height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .page { position: absolute; width: 90%; max-width: 500px; background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); text-align: center; opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease, transform 0.5s ease; display: none; }
        .page.active { opacity: 1; transform: translateY(0); display: block; }
        h1 { color: var(--primary); }
        .btn { padding: 15px 35px; font-size: 18px; background-color: var(--primary); color: white; border: none; border-radius: 50px; cursor: pointer; transition: 0.3s; }
        .btn:hover { background-color: #ff4757; transform: translateY(-3px); }
        #game-canvas { width: 100%; height: 300px; background-color: #f1f2f6; border-radius: 20px; position: relative; overflow: hidden; margin-top: 20px; }
        .smile, .bomb { position: absolute; font-size: 30px; cursor: pointer; }
        .particle { position: absolute; top: -50px; animation: fall linear infinite; }
        @keyframes fall { to { transform: translateY(110vh); } }
    </style>
</head>
<body>

    <audio id="background-music" src="https://youtu.be/OZRYzH0Q0pU?si=-XLkFenFXbBgyloO.mp3" loop></audio>

    <div id="page-1" class="page active">
        <h1>Halo, Tirta Kusuma! 👋</h1>
        <p>Cieee, ada yang makin dewasa hari ini! Siap buat kejutan?</p>
        <button class="btn" onclick="startExperience()">Siap Dong! ✨</button>
    </div>

    <div id="page-2" class="page">
        <h2>Kumpulkan Senyum! 😄</h2>
        <p>Klik 10 senyum, jangan klik bom! 💣</p>
        <div id="score">Skor: 0</div>
        <div id="game-canvas"></div>
    </div>

    <div id="page-3" class="page">
        <div style="font-size: 80px; margin-bottom: 20px;">🎂</div>
        <h1>Happy Birthday! 🎉</h1>
        <p>Tirta Kusuma, sayangku... di hari spesial ini, aku cuma mau bilang makasih udah jadi bagian terindah dalam hidupku. Semoga sehat selalu dan bahagia terus ya!</p>
        <p>Love you! ❤️</p>
    </div>

    <script>
        function showPage(num) {
            document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
            document.getElementById(`page-${num}`).classList.add('active');
        }

        function startExperience() {
            const music = document.getElementById('background-music');
            music.play().catch(e => console.log("User harus klik dulu agar musik jalan"));
            showPage(2);
            startGame();
        }

        let score = 0, gameInterval;
        function startGame() {
            gameInterval = setInterval(spawnItem, 1000);
        }

        function spawnItem() {
            if (score >= 10) { clearInterval(gameInterval); showPage(3); startParticles(); return; }
            const isBomb = Math.random() < 0.2;
            const item = document.createElement('div');
            item.innerHTML = isBomb ? '💣' : '😄';
            item.className = isBomb ? 'bomb' : 'smile';
            const canvas = document.getElementById('game-canvas');
            item.style.left = Math.random() * (canvas.offsetWidth - 40) + 'px';
            item.style.top = Math.random() * (canvas.offsetHeight - 40) + 'px';
            item.onclick = () => { 
                if(!isBomb) score++; else score = Math.max(0, score-1); 
                document.getElementById('score').innerText = 'Skor: ' + score; 
                item.remove(); 
            };
            canvas.appendChild(item);
            setTimeout(() => item.remove(), 2000);
        }

        function startParticles() {
            for (let i = 0; i < 40; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.innerHTML = ['❤️', '🎉', '✨', '🎈'][Math.floor(Math.random()*4)];
                p.style.left = Math.random() * 100 + 'vw';
                p.style.animationDelay = Math.random() * 5 + 's';
                document.body.appendChild(p);
            }
        }
    </script>
</body>
</html>
