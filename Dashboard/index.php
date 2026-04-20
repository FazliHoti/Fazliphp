     <?php
    session_start();

    
    if(!isset($_SESSION['username'])){
      
        
        header('location: login.php');
    }
    else{
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SonicWave | Music Platform</title>

   <?php include 'includes/styles.php'; ?>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="overflow-hidden">

    <!-- Auth Guard / Login Modal -->
    <div id="auth-overlay" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 hidden modal-blur">
        <div class="bg-[#121212] border border-gray-800 w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl mx-4">
            <div class="flex flex-col items-center text-center mb-8">
                <div class="w-16 h-16 bg-orange-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-orange-500/20">
                    <i class="fa-solid fa-music text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-black tracking-tight text-white uppercase">Sonic<span class="text-orange-500">Wave</span></h2>
                <p class="text-gray-500 mt-2 text-sm">Sign in to start your musical journey</p>
            </div>
            
            <form id="login-form" class="space-y-4">
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-gray-500 tracking-widest ml-1">Username</label>
                    <input type="text" id="login-username" required placeholder="Enter your name" class="w-full bg-gray-900 border border-gray-800 rounded-2xl py-4 px-5 text-sm focus:ring-2 focus:ring-orange-500/50 outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-gray-500 tracking-widest ml-1">Password</label>
                    <input type="password" required placeholder="••••••••" class="w-full bg-gray-900 border border-gray-800 rounded-2xl py-4 px-5 text-sm focus:ring-2 focus:ring-orange-500/50 outline-none transition-all">
                </div>
                <button type="submit" class="w-full py-4 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-2xl transition-all shadow-lg shadow-orange-500/20 active:scale-[0.98] mt-4">
                    Sign In
                </button>
            </form>
            
            <p class="text-center text-xs text-gray-500 mt-8">
                By signing in, you agree to our <a href="#" class="text-gray-300 hover:text-orange-500 underline">Terms of Service</a>
            </p>
        </div>
    </div>

    <div class="flex h-screen w-full">
        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/80 z-40 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-[#121212] border-r border-gray-800 transform -translate-x-full transition-transform duration-300 lg:translate-x-0">
            <div class="p-6 flex flex-col h-full">
                <div class="flex items-center space-x-2 mb-10">
                    <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-music text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-white uppercase">Sonic<span class="text-orange-500">Wave</span></span>
                </div>

                <nav class="space-y-1 flex-1 overflow-y-auto custom-scrollbar">
                    <p class="text-[10px] uppercase text-gray-500 font-bold mb-4 px-3 tracking-widest">Discover</p>
                    <button data-page="feed" class="nav-item active-nav flex items-center space-x-4 w-full p-3 rounded-xl transition-all">
                        <i class="fa-solid fa-house w-5 text-center"></i>
                        <span class="font-medium">Home Feed</span>
                    </button>
                    <button data-page="trending" class="nav-item text-gray-400 hover:bg-gray-800 hover:text-white flex items-center space-x-4 w-full p-3 rounded-xl transition-all">
                        <i class="fa-solid fa-fire w-5 text-center"></i>
                        <span class="font-medium">Trending</span>
                    </button>
                    
                    <p class="text-[10px] uppercase text-gray-500 font-bold mt-8 mb-4 px-3 tracking-widest">Library</p>
                    <button data-page="playlists" class="nav-item text-gray-400 hover:bg-gray-800 hover:text-white flex items-center space-x-4 w-full p-3 rounded-xl transition-all">
                        <i class="fa-solid fa-list w-5 text-center"></i>
                        <span class="font-medium">My Playlists</span>
                    </button>
                    <button data-page="favorites" class="nav-item text-gray-400 hover:bg-gray-800 hover:text-white flex items-center space-x-4 w-full p-3 rounded-xl transition-all">
                        <i class="fa-solid fa-heart w-5 text-center"></i>
                        <span class="font-medium">Liked Tracks</span>
                    </button>
                </nav>

                <div class="mt-auto pt-6 border-t border-gray-800">
                    <div class="flex items-center justify-between p-2 bg-gray-900/50 rounded-xl group relative">
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center text-orange-500 border border-orange-500/30">
                                <i class="fa-solid fa-user text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p id="sidebar-username" class="text-sm font-semibold truncate text-white uppercase">Guest</p>
                            </div>
                        </div>
                        <button id="logout-btn" class="text-gray-600 hover:text-red-500 transition-colors p-2">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main -->
        <main class="flex-1 flex flex-col min-w-0 relative">
            <header class="h-20 flex items-center justify-between px-6 lg:px-10 border-b border-gray-800 bg-[#0a0a0a]/80 backdrop-blur-md sticky top-0 z-30">
                <button id="menu-btn" class="lg:hidden mr-4 text-gray-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="relative max-w-xl w-full">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
                    <input type="text" placeholder="Search for music..." class="w-full bg-gray-900 border-none rounded-full py-2.5 pl-12 pr-4 text-sm focus:ring-1 focus:ring-orange-500 outline-none">
                </div>
                <div class="ml-4 flex items-center space-x-4">
                    <button class="hidden sm:block px-6 py-2 bg-white/5 hover:bg-white/10 text-white font-bold rounded-full text-xs transition-all">
                        Upload
                    </button>
                </div>
            </header>

            <div id="main-scroll-area" class="flex-1 overflow-y-auto p-6 lg:p-10 custom-scrollbar pb-32">
                
                <div id="page-feed" class="page-content active">
                    <section class="mb-12">
                        <div class="h-64 sm:h-80 w-full rounded-3xl img-placeholder relative shadow-2xl overflow-hidden border border-gray-800">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent flex flex-col justify-end p-8">
                                <h1 class="text-4xl sm:text-6xl font-black mb-2 uppercase">New Arrival</h1>
                                <p class="text-gray-400 max-w-lg text-sm mb-6">Explore the latest additions to our music library.</p>
                                <button class="px-8 py-3 bg-orange-500 text-white font-bold rounded-full hover:bg-orange-600 transition-all w-fit">
                                    Listen Now
                                </button>
                            </div>
                        </div>
                    </section>

                    <section class="mb-12">
                        <h2 class="text-2xl font-extrabold tracking-tight mb-8">Popular Tracks</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6" id="trending-grid"></div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-extrabold mb-8 tracking-tight">Recent Activity</h2>
                        <div class="space-y-1" id="recent-list"></div>
                    </section>
                </div>

                <div id="page-trending" class="page-content">
                    <h2 class="text-4xl font-black mb-8 uppercase">Global Charts</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6" id="full-trending-grid"></div>
                </div>

                <div id="page-playlists" class="page-content text-center py-20">
                    <i class="fa-solid fa-list text-6xl text-gray-800 mb-6"></i>
                    <h2 class="text-3xl font-bold mb-2">My Playlists</h2>
                    <p class="text-gray-500">Your curated lists will appear here.</p>
                </div>

                <div id="page-favorites" class="page-content text-center py-20">
                    <i class="fa-solid fa-heart text-6xl text-gray-800 mb-6"></i>
                    <h2 class="text-3xl font-bold mb-2">Liked Tracks</h2>
                    <p class="text-gray-500">Songs you like are stored here.</p>
                </div>
            </div>

            <!-- Player Bar -->
            <footer class="fixed bottom-0 left-0 right-0 h-24 glass border-t border-gray-800 px-4 sm:px-8 flex items-center justify-between z-50">
                <div class="flex items-center w-1/4 min-w-[150px]">
                    <div id="player-cover-container" class="w-14 h-14 rounded-lg img-placeholder mr-4 flex-shrink-0">
                        <i class="fa-solid fa-music text-gray-600"></i>
                    </div>
                    <div class="hidden sm:block min-w-0">
                        <h4 id="player-title" class="font-bold text-sm truncate uppercase text-white">Track Name</h4>
                        <p id="player-artist" class="text-[11px] text-gray-500 truncate uppercase">Artist Name</p>
                    </div>
                </div>

                <div class="flex flex-col items-center flex-1 max-w-2xl px-4">
                    <div class="flex items-center space-x-6 mb-3">
                        <button id="shuffle-btn" class="text-gray-400 hover:text-white transition-colors"><i class="fa-solid fa-shuffle text-xs"></i></button>
                        <button id="prev-btn" class="text-gray-400 hover:text-white transition-colors"><i class="fa-solid fa-backward-step text-lg"></i></button>
                        <button id="play-btn" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:scale-105 active:scale-95 transition-all shadow-lg">
                            <i class="fa-solid fa-play text-lg ml-1"></i>
                        </button>
                        <button id="next-btn" class="text-gray-400 hover:text-white transition-colors"><i class="fa-solid fa-forward-step text-lg"></i></button>
                        <button id="loop-btn" class="text-gray-400 hover:text-white transition-colors"><i class="fa-solid fa-repeat text-xs"></i></button>
                    </div>
                    <div class="w-full flex items-center space-x-3">
                        <span id="current-time" class="text-[10px] text-gray-500 font-mono w-10 text-right">0:00</span>
                        <div id="progress-container" class="flex-1 h-1 bg-gray-800 rounded-full cursor-pointer relative">
                            <div id="progress-bar" class="h-full bg-orange-500 rounded-full w-[0%] transition-all"></div>
                        </div>
                        <span id="total-time" class="text-[10px] text-gray-500 font-mono w-10">0:00</span>
                    </div>
                </div>

                <div class="flex items-center justify-end w-1/4 space-x-4">
                    <div class="hidden md:flex items-center space-x-3">
                        <i class="fa-solid fa-volume-high text-gray-400 text-xs"></i>
                        <div id="volume-container" class="w-24 h-1 bg-gray-800 rounded-full cursor-pointer">
                            <div id="volume-bar" class="h-full bg-gray-400 w-3/4"></div>
                        </div>
                    </div>
                    <button id="fullscreen-btn" class="text-gray-400 hover:text-white"><i class="fa-solid fa-expand text-xs"></i></button>
                </div>
            </footer>
        </main>
    </div>

    <script>
        // --- AUTH LOGIC ---
        let currentUsername = "";

        const authOverlay = document.getElementById('auth-overlay');
        const loginForm = document.getElementById('login-form');
        const sidebarUsername = document.getElementById('sidebar-username');
        const logoutBtn = document.getElementById('logout-btn');

        function checkSession() {
            if (!currentUsername) {
                authOverlay.classList.remove('hidden');
                authOverlay.classList.add('flex');
            } else {
                authOverlay.classList.add('hidden');
                authOverlay.classList.remove('flex');
                sidebarUsername.innerText = currentUsername;
            }
        }

        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const val = document.getElementById('login-username').value;
            if (val) {
                currentUsername = val;
                checkSession();
            }
        });

        logoutBtn.onclick = () => {
            currentUsername = "";
            checkSession();
        };

        // --- MUSIC DATA & PLAYER ---
        const generateTracks = (count, prefix) => Array.from({ length: count }, (_, i) => ({
            id: `${prefix}-${i}`,
            title: `Track ${i + 1}`,
            artist: `Artist ${i + 1}`,
            duration: "3:42",
            cover: null
        }));

        const ALL_TRACKS = generateTracks(12, 'track');
        let currentTrackIndex = 0;
        let isPlaying = false;
        let isShuffle = false;
        let isLoop = false;
        let currentTimeInSecs = 0;

        const trendingGrid = document.getElementById('trending-grid');
        const fullTrendingGrid = document.getElementById('full-trending-grid');
        const recentList = document.getElementById('recent-list');
        const playBtn = document.getElementById('play-btn');
        const progressBar = document.getElementById('progress-bar');
        const playerTitle = document.getElementById('player-title');
        const playerArtist = document.getElementById('player-artist');
        const currentTimeEl = document.getElementById('current-time');
        const totalTimeEl = document.getElementById('total-time');

        function createCard(track) {
            const div = document.createElement('div');
            div.className = "group bg-gray-900/40 p-4 rounded-2xl hover:bg-gray-800/60 transition-all cursor-pointer border border-transparent hover:border-gray-700";
            div.innerHTML = `
                <div class="relative aspect-square rounded-xl mb-4 shadow-lg img-placeholder overflow-hidden group-hover:scale-[1.02] transition-transform">
                    <i class="fa-solid fa-music text-3xl text-gray-700"></i>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                        <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center shadow-xl">
                            <i class="fa-solid fa-play text-white ml-1"></i>
                        </div>
                    </div>
                </div>
                <h3 class="font-bold truncate uppercase text-sm text-white">${track.title}</h3>
                <p class="text-[10px] text-gray-500 truncate uppercase">${track.artist}</p>
            `;
            div.onclick = () => {
                currentTrackIndex = ALL_TRACKS.findIndex(t => t.id === track.id);
                updatePlayer(track);
            };
            return div;
        }

        ALL_TRACKS.slice(0, 5).forEach(t => trendingGrid.appendChild(createCard(t)));
        ALL_TRACKS.forEach(t => fullTrendingGrid.appendChild(createCard(t)));
        
        ALL_TRACKS.slice(0, 6).forEach((track, i) => {
            const row = document.createElement('div');
            row.className = "flex items-center p-3 rounded-xl hover:bg-gray-900 group transition-colors cursor-pointer";
            row.innerHTML = `
                <span class="w-8 text-gray-600 font-mono text-xs">${i + 1}</span>
                <div class="w-10 h-10 rounded-lg img-placeholder mr-4"><i class="fa-solid fa-music text-gray-700 text-xs"></i></div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold truncate text-sm uppercase text-white">${track.title}</h4>
                    <p class="text-[10px] text-gray-500 uppercase">${track.artist}</p>
                </div>
                <span class="text-[10px] text-gray-500 font-mono hidden sm:block">${track.duration}</span>
            `;
            row.onclick = () => {
                currentTrackIndex = ALL_TRACKS.findIndex(t => t.id === track.id);
                updatePlayer(track);
            };
            recentList.appendChild(row);
        });

        function updatePlayer(track) {
            playerTitle.innerText = track.title;
            playerArtist.innerText = track.artist;
            totalTimeEl.innerText = track.duration;
            currentTimeInSecs = 0;
            updateProgressUI();
            if (!isPlaying) togglePlay();
        }

        function togglePlay() {
            isPlaying = !isPlaying;
            playBtn.innerHTML = isPlaying ? '<i class="fa-solid fa-pause text-lg"></i>' : '<i class="fa-solid fa-play text-lg ml-1"></i>';
            const container = document.getElementById('player-cover-container');
            isPlaying ? container.classList.add('playing-img') : container.classList.remove('playing-img');
        }

        function updateProgressUI() {
            const [m, s] = totalTimeEl.innerText.split(':').map(Number);
            const total = m * 60 + s || 180;
            const percent = (currentTimeInSecs / total) * 100;
            progressBar.style.width = `${percent}%`;
            
            const curM = Math.floor(currentTimeInSecs / 60);
            const curS = (currentTimeInSecs % 60).toString().padStart(2, '0');
            currentTimeEl.innerText = `${curM}:${curS}`;
        }

        setInterval(() => {
            if (isPlaying) {
                const [m, s] = totalTimeEl.innerText.split(':').map(Number);
                const total = m * 60 + s || 180;
                if (currentTimeInSecs < total) {
                    currentTimeInSecs++;
                    updateProgressUI();
                } else if (isLoop) {
                    currentTimeInSecs = 0;
                    updateProgressUI();
                } else {
                    nextTrack();
                }
            }
        }, 1000);

        function nextTrack() {
            currentTrackIndex = isShuffle ? Math.floor(Math.random() * ALL_TRACKS.length) : (currentTrackIndex + 1) % ALL_TRACKS.length;
            updatePlayer(ALL_TRACKS[currentTrackIndex]);
        }

        function prevTrack() {
            currentTrackIndex = (currentTrackIndex - 1 + ALL_TRACKS.length) % ALL_TRACKS.length;
            updatePlayer(ALL_TRACKS[currentTrackIndex]);
        }

        playBtn.onclick = togglePlay;
        document.getElementById('next-btn').onclick = nextTrack;
        document.getElementById('prev-btn').onclick = prevTrack;
        document.getElementById('shuffle-btn').onclick = function() { isShuffle = !isShuffle; this.classList.toggle('btn-active', isShuffle); };
        document.getElementById('loop-btn').onclick = function() { isLoop = !isLoop; this.classList.toggle('btn-active', isLoop); };
        document.getElementById('fullscreen-btn').onclick = () => document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen();

        function switchPage(id) {
            document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
            document.getElementById(`page-${id}`).classList.add('active');
            document.querySelectorAll('.nav-item').forEach(b => b.classList.toggle('active-nav', b.dataset.page === id));
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.add('hidden');
        }

        document.querySelectorAll('.nav-item').forEach(b => b.onclick = () => switchPage(b.dataset.page));
        document.getElementById('menu-btn').onclick = () => { document.getElementById('sidebar').classList.remove('-translate-x-full'); document.getElementById('sidebar-overlay').classList.remove('hidden'); };
        document.getElementById('sidebar-overlay').onclick = () => { document.getElementById('sidebar').classList.add('-translate-x-full'); document.getElementById('sidebar-overlay').classList.add('hidden'); };

        // Initial session check
        window.onload = checkSession;
    </script>
</body>
</html>
    
<?php }
?>