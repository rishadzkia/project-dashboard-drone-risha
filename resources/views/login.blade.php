<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk • AquaDrone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Import font Inter untuk konsistensi */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #0b1a3a 0%, #1b2f5c 100%); 
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements - berbeda dengan registrasi */
        .floating-lock {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .lock-particle {
            position: absolute;
            background: rgba(6, 182, 212, 0.08);
            border-radius: 50%;
            filter: blur(40px);
            animation: float-lock 18s infinite ease-in-out;
        }

        @keyframes float-lock {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(-80px, 40px) scale(1.1); }
            66% { transform: translate(60px, -30px) scale(0.9); }
        }

        /* Login-specific icon animation */
        .shield-icon {
            animation: shield-pulse 4s infinite ease-in-out;
            filter: drop-shadow(0 0 15px rgba(6, 182, 212, 0.4));
        }

        @keyframes shield-pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        /* Wave berbeda (lebih tenang untuk login) */
        .wave-login {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 70%, rgba(6, 182, 212, 0.08) 0%, transparent 50%);
            animation: wave-login 10s infinite;
        }

        @keyframes wave-login {
            0%, 100% { transform: scale(1) translateY(0); opacity: 0.2; }
            50% { transform: scale(1.1) translateY(-15px); opacity: 0.3; }
        }

        /* Pulse rings - berbeda warna */
        .pulse-ring-login {
            position: absolute;
            border: 2px solid rgba(6, 182, 212, 0.2);
            border-radius: 50%;
            animation: pulse-ring-login 4s infinite;
        }

        @keyframes pulse-ring-login {
            0% { width: 0px; height: 0px; opacity: 0.6; }
            100% { width: 250px; height: 250px; opacity: 0; }
        }

        /* Glass panel dengan variasi login */
        .glass-panel-login {
            background: rgba(15, 30, 55, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(6, 182, 212, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            transition: all 0.3s ease;
        }

        .glass-panel-login:hover {
            border-color: rgba(6, 182, 212, 0.5);
            box-shadow: 0 25px 50px -12px rgba(6, 182, 212, 0.3);
        }

        /* Input field - sama dengan registrasi untuk konsistensi */
        .input-field {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(6, 182, 212, 0.2);
            transition: all 0.3s ease;
        }

        .input-field:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(6, 182, 212, 0.4);
        }

        .input-field:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.2);
            outline: none;
        }

        /* Button login dengan variasi berbeda */
        .btn-login {
            background: linear-gradient(135deg, #0e4b6b 0%, #0f5e8a 50%, #107cb0 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(6, 182, 212, 0.3);
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.7s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -10px #06b6d4;
            border-color: #06b6d4;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        /* Shimmer effect - lebih subtle untuk login */
        .shimmer-login {
            position: relative;
            overflow: hidden;
        }

        .shimmer-login::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 15%;
            height: 200%;
            background: rgba(6, 182, 212, 0.1);
            transform: rotate(25deg);
            animation: shimmer-login 6s infinite;
        }

        @keyframes shimmer-login {
            0% { left: -60%; }
            20% { left: 120%; }
            100% { left: 120%; }
        }

        /* Security dots - berbeda dengan sensor dots di registrasi */
        .security-dot {
            width: 4px;
            height: 4px;
            background: #06b6d4;
            border-radius: 50%;
            position: absolute;
            opacity: 0.4;
            animation: security-ping 3s infinite;
        }

        @keyframes security-ping {
            75%, 100% { transform: scale(2); opacity: 0; }
        }

        /* Data stream - lebih lambat untuk login */
        .data-stream-login {
            position: absolute;
            width: 1px;
            height: 150px;
            background: linear-gradient(to bottom, transparent, #06b6d4, transparent);
            animation: data-flow-login 4s infinite linear;
        }

        @keyframes data-flow-login {
            0% { transform: translateY(-150px); opacity: 0; }
            50% { opacity: 0.3; }
            100% { transform: translateY(150px); opacity: 0; }
        }

        /* Welcome back glow */
        .welcome-glow {
            text-shadow: 0 0 20px rgba(6, 182, 212, 0.3);
            animation: welcome-pulse 3s infinite;
        }

        @keyframes welcome-pulse {
            0%, 100% { text-shadow: 0 0 20px rgba(6, 182, 212, 0.2); }
            50% { text-shadow: 0 0 40px rgba(6, 182, 212, 0.5); }
        }

        /* Remember me checkbox custom */
        .checkbox-custom {
            appearance: none;
            width: 18px;
            height: 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(6, 182, 212, 0.3);
            border-radius: 4px;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .checkbox-custom:checked {
            background: #06b6d4;
            border-color: #06b6d4;
        }

        .checkbox-custom:checked::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 10px;
            color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .checkbox-custom:hover {
            border-color: #06b6d4;
            background: rgba(6, 182, 212, 0.1);
        }
    </style>
</head>
<body class="flex items-center justify-center p-4 min-h-screen relative">

    <!-- Animated Background Elements - Khas Login -->
    <div class="floating-lock">
        <!-- Floating particles dengan warna lebih tenang -->
        <div class="lock-particle" style="width: 250px; height: 250px; top: 15%; right: 5%; animation-delay: 0s;"></div>
        <div class="lock-particle" style="width: 200px; height: 200px; bottom: 20%; left: 8%; animation-delay: 4s;"></div>
        <div class="lock-particle" style="width: 350px; height: 350px; top: 40%; right: 15%; animation-delay: 2s;"></div>
        
        <!-- Pulse rings dengan ukuran berbeda -->
        <div class="pulse-ring-login" style="top: 25%; left: 20%;"></div>
        <div class="pulse-ring-login" style="bottom: 35%; right: 25%; animation-delay: 1.5s;"></div>
        
        <!-- Security dots - pattern berbeda -->
        <div class="security-dot" style="top: 30%; left: 35%;"></div>
        <div class="security-dot" style="top: 55%; right: 40%; animation-delay: 0.5s;"></div>
        <div class="security-dot" style="bottom: 45%; left: 50%; animation-delay: 1.2s;"></div>
        <div class="security-dot" style="top: 70%; right: 30%; animation-delay: 0.8s;"></div>
        
        <!-- Data streams - lebih banyak untuk kesan aman -->
        <div class="data-stream-login" style="left: 15%; top: 0;"></div>
        <div class="data-stream-login" style="right: 20%; top: 0; animation-delay: 1.3s;"></div>
        <div class="data-stream-login" style="left: 45%; top: 0; animation-delay: 2.5s;"></div>
        <div class="data-stream-login" style="right: 55%; top: 0; animation-delay: 0.7s;"></div>
        
        <!-- Wave effect login -->
        <div class="wave-login" style="top: -40%;"></div>
    </div>

    <!-- Main Login Card -->
    <div class="glass-panel-login rounded-3xl w-full max-w-md p-8 md:p-10 relative z-10 overflow-hidden shimmer-login">
        
        <!-- Decorative corner elements - berbeda posisi -->
        <div class="absolute -top-20 -left-20 w-40 h-40 bg-gradient-to-br from-cyan-500/15 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -right-20 w-40 h-40 bg-gradient-to-tl from-blue-500/15 to-transparent rounded-full blur-3xl"></div>
        
        <!-- Security Status Indicator - berbeda dengan LIVE indicator -->
        <div class="absolute top-4 right-4 flex items-center gap-2 bg-cyan-500/10 border border-cyan-500/30 px-3 py-1.5 rounded-full">
            <i class="fas fa-shield-alt text-cyan-400 text-[10px]"></i>
            <span class="text-[10px] font-medium text-cyan-300 tracking-wider">SECURE</span>
        </div>

        <!-- Header dengan Icon Shield (berbeda dengan drone di register) -->
        <div class="text-center mb-8">
            <div class="shield-icon flex justify-center mb-4">
                <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-4 rounded-2xl shadow-lg inline-block">
                    <i class="fas fa-lock text-3xl text-white"></i>
                </div>
            </div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-300 via-blue-300 to-cyan-300 bg-clip-text text-transparent welcome-glow">
                SELAMAT DATANG
            </h1>
            <p class="text-blue-200/60 text-sm mt-1 tracking-wide">masuk ke dashboard AquaDrone</p>
            
            <!-- Last login info - fitur khusus login -->
            <div class="flex justify-center items-center gap-2 mt-4 text-xs bg-white/5 px-4 py-2 rounded-full">
                <i class="fas fa-history text-cyan-400/60"></i>
                <span class="text-white/40">Terakhir login:</span>
                <span class="text-cyan-400 font-mono" id="lastLogin">--/--/----</span>
            </div>
        </div>

        <!-- Form Login -->
        <div class="space-y-5">
            <!-- Email Field -->
            <div>
                <label class="text-sm text-blue-200/80 mb-2 block tracking-wide">
                    <i class="fas fa-envelope mr-2 text-cyan-400"></i>Email
                </label>
                <div class="relative">
                    <input id="email" type="email" placeholder="nama@email.com"
                        class="input-field w-full px-5 py-4 rounded-xl text-white placeholder-blue-200/30 text-sm">
                </div>
            </div>

            <!-- Password Field dengan forgot password link -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="text-sm text-blue-200/80 tracking-wide">
                        <i class="fas fa-key mr-2 text-cyan-400"></i>Kata Sandi
                    </label>
                    <a href="#" class="text-[10px] text-cyan-400/60 hover:text-cyan-400 transition-colors">
                        Lupa password?
                    </a>
                </div>
                <div class="relative">
                    <input id="password" type="password" placeholder="Masukkan password"
                        class="input-field w-full px-5 py-4 rounded-xl text-white placeholder-blue-200/30 text-sm">
                </div>
            </div>

            <!-- Remember Me - fitur khusus login -->
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="checkbox-custom" id="rememberMe">
                    <span class="text-xs text-blue-200/60">Ingat saya</span>
                </label>
                <div class="flex items-center gap-1">
                    <i class="fas fa-fingerprint text-cyan-400/40 text-xs"></i>
                    <span class="text-[8px] text-white/30">2FA tersedia</span>
                </div>
            </div>

            <!-- Login Button -->
            <button onclick="login()"
                class="btn-login w-full py-4 rounded-xl font-semibold text-white relative overflow-hidden group mt-4">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk ke Dashboard
                </span> 
            </button>

            <!-- Device Info - berbeda dengan live indicator -->
           

            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-cyan-500/10"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="px-3 bg-[#1b2f5c] text-cyan-200/40">atau</span>
                </div>
            </div>

            <!-- Register Link - berbeda dengan login link di register -->
            <p class="text-center text-blue-200/60 text-sm">
                Belum punya akun? 
                <a href="/register" class="text-cyan-400 hover:text-cyan-300 font-medium transition-all relative group">
                    Daftar sekarang
                    <i class="fas fa-arrow-right ml-1 text-xs group-hover:translate-x-1 transition-transform"></i>
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-blue-400 group-hover:w-full transition-all duration-300"></span>
                </a>
            </p>

            <!-- Security Notice - berbeda dengan terms -->
            <p class="text-[8px] text-center text-blue-200/30 mt-6 leading-relaxed">
                <i class="fas fa-lock mr-1 text-cyan-400/30"></i>
                Koneksi diamankan dengan SSL/TLS. Alamat IP Anda akan tercatat untuk keamanan.
            </p>
        </div>

        <!-- Live clock (sama dengan register untuk konsistensi) -->
        <div class="mt-6 text-center border-t border-cyan-500/10 pt-4">
            <div class="inline-flex items-center gap-2 bg-white/5 px-4 py-2 rounded-full">
                <i class="fas fa-clock text-cyan-300 text-xs"></i>
                <span id="liveClock" class="text-xs font-mono font-semibold tracking-wider text-white/80">--:--:--</span>
                <span class="text-[8px] text-white/30">WIB</span>
            </div>
        </div>
    </div>

    <!-- Firebase and Logic -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
        import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

        const firebaseConfig = {
            apiKey: "AIzaSyBc0ECATnT1y2clQr1CJQdtbZQw11Gazm8",
            authDomain: "project-drone-c12d1.firebaseapp.com",
            databaseURL: "https://project-drone-c12d1-default-rtdb.asia-southeast1.firebasedatabase.app",
            projectId: "project-drone-c12d1",
            storageBucket: "project-drone-c12d1.firebasestorage.app",
            messagingSenderId: "270542861949",
            appId: "1:270542861949:web:3cfcf6643b1679d3db6314",
            measurementId: "G-150DK4WWSR"
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);

        // Live Clock (sama dengan register)
        function updateClock() {
            const now = new Date();
            const timeString = now.getHours().toString().padStart(2,'0') + ':' +
                              now.getMinutes().toString().padStart(2,'0') + ':' +
                              now.getSeconds().toString().padStart(2,'0');
            const clockEl = document.getElementById("liveClock");
            if (clockEl) clockEl.innerText = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // Get IP Address (fitur khusus login)
        fetch('https://api.ipify.org?format=json')
            .then(response => response.json())
            .then(data => {
                const ipEl = document.getElementById('ipAddress');
                if (ipEl) ipEl.innerText = data.ip;
            })
            .catch(() => {
                const ipEl = document.getElementById('ipAddress');
                if (ipEl) ipEl.innerText = '127.0.0.1';
            });

        // Set last login dari localStorage
        const lastLoginEl = document.getElementById('lastLogin');
        if (lastLoginEl) {
            const lastLogin = localStorage.getItem('lastLogin');
            if (lastLogin) {
                lastLoginEl.innerText = lastLogin;
            } else {
                const today = new Date();
                const dateString = today.getDate().toString().padStart(2,'0') + '/' +
                                 (today.getMonth()+1).toString().padStart(2,'0') + '/' +
                                 today.getFullYear();
                lastLoginEl.innerText = dateString;
            }
        }

        // Login function dengan loading animation
        window.login = function () {
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const rememberMe = document.getElementById("rememberMe")?.checked || false;
            const button = event.target.closest('button');

            if (!email || !password) {
                alert('Email dan password harus diisi!');
                return;
            }

            // Disable button and show loading
            button.disabled = true;
            button.innerHTML = `
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <i class="fas fa-circle-notch fa-spin"></i>
                    Memverifikasi...
                </span>
            `;

            signInWithEmailAndPassword(auth, email, password)
                .then((userCredential) => {
                    // Save last login
                    const today = new Date();
                    const dateString = today.getDate().toString().padStart(2,'0') + '/' +
                                     (today.getMonth()+1).toString().padStart(2,'0') + '/' +
                                     today.getFullYear();
                    localStorage.setItem('lastLogin', dateString);
                    
                    if (rememberMe) {
                        localStorage.setItem('rememberedEmail', email);
                    }

                    // Success animation
                    button.innerHTML = `
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            Berhasil! Mengalihkan...
                        </span>
                    `;
                    button.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                    
                    setTimeout(() => {
                        window.location.href = "/dashboard";
                    }, 1500);
                })
                .catch(error => {
                    // Re-enable button
                    button.disabled = false;
                    button.innerHTML = `
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <i class="fas fa-sign-in-alt"></i>
                            Masuk ke Dashboard
                        </span>
                    `;
                    
                    // Custom error messages
                    let errorMessage = error.message;
                    if (error.code === 'auth/user-not-found') {
                        errorMessage = 'Email tidak terdaftar';
                    } else if (error.code === 'auth/wrong-password') {
                        errorMessage = 'Password salah';
                    } else if (error.code === 'auth/invalid-email') {
                        errorMessage = 'Email tidak valid';
                    } else if (error.code === 'auth/too-many-requests') {
                        errorMessage = 'Terlalu banyak percobaan. Coba lagi nanti';
                    }
                    
                    alert(errorMessage);
                });
        };

        // Auto-fill remembered email
        const rememberedEmail = localStorage.getItem('rememberedEmail');
        if (rememberedEmail) {
            document.getElementById('email').value = rememberedEmail;
            document.getElementById('rememberMe').checked = true;
        }

        // Enter key support
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                login();
            }
        });
    </script>
</body>
</html>