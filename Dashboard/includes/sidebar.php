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