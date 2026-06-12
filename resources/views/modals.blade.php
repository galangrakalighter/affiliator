<div id="registerModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 animate-fade-in">
    <div class="bg-white rounded-3xl p-8 max-w-2xl w-full shadow-2xl relative transform transition-all max-h-[90vh] overflow-y-auto">
        
        <button onclick="toggleModal('registerModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <div class="flex items-center gap-2 mb-6">
            <span id="stepBadge1" class="text-xs font-bold bg-[#003da5] text-white px-3 py-1 rounded-full">Step 1: Account</span>
            <span class="text-gray-300">→</span>
            <span id="stepBadge2" class="text-xs font-bold bg-gray-100 text-gray-400 px-3 py-1 rounded-full">Step 2: Affiliator Profile</span>
        </div>

        <h3 class="text-2xl font-bold text-gray-800 mb-1">Create Affiliator Account</h3>
        <p class="text-sm text-gray-500 mb-6" id="registerSubtitle">Please fill in your primary account credentials.</p>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div id="registerSlide1" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-[#003da5] transition text-sm text-gray-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-[#003da5] transition text-sm text-gray-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-[#003da5] transition text-sm text-gray-700">
                </div>
                
                <button type="button" onclick="nextRegisterStep()" class="w-full py-3 bg-[#003da5] hover:bg-[#002060] text-white font-semibold rounded-xl shadow-lg shadow-blue-500/10 transition mt-4 text-sm cursor-pointer flex items-center justify-center gap-2">
                    <span>Continue to Profile</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>

            <div id="registerSlide2" class="hidden space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 space-y-3">
                        <span class="text-xs font-bold text-black bg-white shadow-sm px-2.5 py-1 rounded-md">TikTok (Optional)</span>
                        <input type="text" name="nama_tiktok" placeholder="Username TikTok" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="url" name="url_tiktok" placeholder="URL Profile (https://...)" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="number" name="foll_tiktok" placeholder="Followers Count" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="number" name="gmv_tt" placeholder="Est. GMV TikTok" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                    </div>

                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 space-y-3">
                        <span class="text-xs font-bold text-pink-600 bg-white shadow-sm px-2.5 py-1 rounded-md">Instagram (Optional)</span>
                        <input type="text" name="nama_ig" placeholder="Username IG" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="url" name="url_ig" placeholder="URL Profile (https://...)" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="number" name="foll_ig" placeholder="Followers Count" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                    </div>

                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 space-y-3">
                        <span class="text-xs font-bold text-orange-600 bg-white shadow-sm px-2.5 py-1 rounded-md">Shopee (Optional)</span>
                        <input type="text" name="nama_shopee" placeholder="Username Shopee" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="url" name="url_shopee" placeholder="URL Shop/Profile" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="number" name="foll_shopee" placeholder="Followers Count" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                        <input type="number" name="gmv_shopee" placeholder="Est. GMV Shopee" class="w-full px-3 py-2 rounded-lg bg-white border border-gray-200 text-xs focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Provinsi Domisili <span class="text-red-500">*</span></label>
                        <input type="text" name="provinsi" placeholder="Contoh: Jawa Barat" required class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Gender <span class="text-red-500">*</span></label>
                        <select name="gender" required class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none text-sm">
                            <option value="">Pilih Gender</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">No. WhatsApp / Contact <span class="text-red-500">*</span></label>
                        <input type="text" name="contact" placeholder="Contoh: 0812345678" required class="w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none text-sm">
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="button" onclick="prevRegisterStep()" class="px-5 py-3 border border-gray-200 hover:bg-gray-50 text-gray-500 font-semibold rounded-xl transition text-sm cursor-pointer">
                        Back
                    </button>
                    <button type="submit" class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-lg shadow-emerald-500/10 transition text-sm cursor-pointer text-center">
                        Submit & Register Account
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<div id="loginModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 animate-fade-in">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl relative transform transition-all">
        <button onclick="toggleModal('loginModal')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Welcome Back</h3>
        <p class="text-sm text-gray-500 mb-6">Sign in to manage your affiliate network.</p>
        
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-[#003da5] transition text-sm text-gray-700">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:outline-none focus:border-[#003da5] transition text-sm text-gray-700">
            </div>
            <button type="submit" class="w-full py-3 bg-[#003da5] hover:bg-[#002060] text-white font-semibold rounded-xl shadow-lg shadow-blue-500/10 transition mt-2 text-sm cursor-pointer">
                Sign In
            </button>
        </form>
    </div>
</div>