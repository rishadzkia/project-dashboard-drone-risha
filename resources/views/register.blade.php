<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar • AquaDrone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Import font Inter untuk konsistensi dengan dashboard */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #0b1a3a 0%, #1b2f5c 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden; 
        }

        /* Animated background elements */
        .floating-drone {
            position: absolute; 
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .drone-particle {
            position: absolute;
            background: rgba(90, 150, 255, 0.1);
            border-radius: 50%;
            filter: blur(40px);
            animation: float-particle 20s infinite ease-in-out;
        }

        @keyframes float-particle {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(100px, -50px) scale(1.2); }
            50% { transform: translate(50px, 100px) scale(0.8); }
            75% { transform: translate(-50px, 50px) scale(1.1); }
        }

        /* Drone icon animation */
        .drone-icon {
            animation: drone-fly 6s infinite ease-in-out;
            filter: drop-shadow(0 0 20px rgba(0, 200, 255, 0.3));
        }

        @keyframes drone-fly {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, -20px) rotate(5deg); }
            50% { transform: translate(0, -30px) rotate(0deg); }
            75% { transform: translate(-30px, -10px) rotate(-5deg); }
        }

        /* Wave animation */
        .wave-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(0, 150, 255, 0.1) 0%, transparent 50%);
            animation: wave 8s infinite;
        }

        @keyframes wave {
            0%, 100% { transform: scale(1) translateY(0); opacity: 0.3; }
            50% { transform: scale(1.2) translateY(-20px); opacity: 0.5; }
        }

        /* Pulse rings */
        .pulse-ring {
            position: absolute;
            border: 2px solid rgba(6, 182, 212, 0.3);
            border-radius: 50%;
            animation: pulse-ring 3s infinite;
        }

        @keyframes pulse-ring {
            0% { width: 0px; height: 0px; opacity: 0.8; }
            100% { width: 200px; height: 200px; opacity: 0; }
        }

        /* Modern glass effect */
        .glass-panel {
            background: rgba(20, 40, 70, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(90, 150, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .glass-panel:hover {
            border-color: rgba(90, 150, 255, 0.5);
            box-shadow: 0 25px 50px -12px rgba(0, 150, 255, 0.3);
        }

        /* Input field styling */
        .input-field {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(90, 150, 255, 0.2);
            transition: all 0.3s ease;
        }

        .input-field:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(90, 150, 255, 0.4);
        }

        .input-field:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.2);
            outline: none;
        }

        /* Button dengan efek gradient */
        .btn-gradient {
            background: linear-gradient(135deg, #0e3a6b 0%, #1a4f8c 50%, #2a6cb0 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(90, 150, 255, 0.3);
        }

        .btn-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -10px #06b6d4;
            border-color: #06b6d4;
        }

        .btn-gradient:hover::before {
            left: 100%;
        }

        /* Shimmer effect */
        .shimmer {
            position: relative;
            overflow: hidden;
        }

        .shimmer::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 20%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(25deg);
            animation: shimmer 5s infinite;
        }

        @keyframes shimmer {
            0% { left: -60%; }
            20% { left: 120%; }
            100% { left: 120%; }
        }

        /* Sensor dots animation */
        .sensor-dot {
            width: 4px;
            height: 4px;
            background: #06b6d4;
            border-radius: 50%;
            position: absolute;
            opacity: 0.6;
            animation: sensor-ping 2s infinite;
        }

        @keyframes sensor-ping {
            75%, 100% { transform: scale(2); opacity: 0; }
        }

        /* Data stream effect */
        .data-stream {
            position: absolute;
            width: 2px;
            height: 100px;
            background: linear-gradient(to bottom, transparent, #06b6d4, transparent);
            animation: data-flow 3s infinite linear;
        }

        @keyframes data-flow {
            0% { transform: translateY(-100px); opacity: 0; }
            50% { opacity: 0.5; }
            100% { transform: translateY(100px); opacity: 0; }
        }

        /* Value glow effect */
        .value-glow {
            text-shadow: 0 0 20px rgba(6, 182, 212, 0.5);
            animation: glow-pulse 2s infinite;
        }

        @keyframes glow-pulse {
            0%, 100% { text-shadow: 0 0 20px rgba(6, 182, 212, 0.3); }
            50% { text-shadow: 0 0 40px rgba(6, 182, 212, 0.7); }
        }
    </style>
</head>
<body class="flex items-center justify-center p-4 min-h-screen relative">

    <!-- Animated Background Elements -->
    <div class="floating-drone">
        <!-- Large floating particles -->
        <div class="drone-particle" style="width: 300px; height: 300px; top: 10%; left: 5%; animation-delay: 0s;"></div>
        <div class="drone-particle" style="width: 200px; height: 200px; top: 60%; right: 10%; animation-delay: 5s;"></div>
        <div class="drone-particle" style="width: 400px; height: 400px; bottom: -100px; left: 30%; animation-delay: 2s;"></div>
        
        <!-- Pulse rings -->
        <div class="pulse-ring" style="top: 20%; left: 15%;"></div>
        <div class="pulse-ring" style="bottom: 30%; right: 20%; animation-delay: 1s;"></div>
        
        <!-- Sensor dots grid -->
        <div class="sensor-dot" style="top: 30%; left: 25%;"></div>
        <div class="sensor-dot" style="top: 45%; right: 35%; animation-delay: 0.3s;"></div>
        <div class="sensor-dot" style="bottom: 40%; left: 40%; animation-delay: 0.7s;"></div>
        <div class="sensor-dot" style="top: 60%; right: 25%; animation-delay: 1.2s;"></div>
        
        <!-- Data streams -->
        <div class="data-stream" style="left: 10%; top: 0;"></div>
        <div class="data-stream" style="right: 15%; top: 0; animation-delay: 1s;"></div>
        <div class="data-stream" style="left: 50%; top: 0; animation-delay: 2s;"></div>
        
        <!-- Wave effect -->
        <div class="wave-bg" style="top: -50%;"></div>
    </div>

    <!-- Main Register Card -->
    <div class="glass-panel rounded-3xl w-full max-w-md p-8 md:p-10 relative z-10 overflow-hidden shimmer">
        
        <!-- Decorative corner elements -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-gradient-to-br from-cyan-500/20 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-gradient-to-tr from-blue-500/20 to-transparent rounded-full blur-3xl"></div>
        
        <!-- Live Indicator (matching dashboard) -->
        <div class="absolute top-4 right-4 flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/30 px-3 py-1.5 rounded-full">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span class="text-[10px] font-medium text-emerald-300 tracking-wider">LIVE</span>
        </div>

        <!-- Header with Drone Icon -->
        <div class="text-center mb-8">
            <div class="drone-icon flex justify-center mb-4">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-500 p-4 rounded-2xl shadow-lg inline-block">
                    <i class="fas fa-robot text-3xl text-white"></i>
                </div>
            </div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-300 via-cyan-300 to-blue-300 bg-clip-text text-transparent">
                AQUADRONE
            </h1>
            <p class="text-blue-200/60 text-sm mt-1 tracking-wide">real‑time water quality monitoring</p>
            
            <!-- Sensor readings preview (animated) -->
           
        </div>

        <!-- Form -->
        <div class="space-y-5">
            <!-- Email Field -->
            <div>
                <label class="text-sm text-blue-200/80 mb-2 block tracking-wide">
                    <i class="fas fa-envelope mr-2 text-cyan-400"></i>Alamat Email
                </label>
                <div class="relative">
                    <input id="email" type="email" placeholder="nama@email.com"
                        class="input-field w-full px-5 py-4 rounded-xl text-white placeholder-blue-200/30 text-sm">
                </div>
            </div>

            <!-- Password Field -->
            <div>
                <label class="text-sm text-blue-200/80 mb-2 block tracking-wide">
                    <i class="fas fa-lock mr-2 text-cyan-400"></i>Kata Sandi
                </label>
                <div class="relative">
                    <input id="password" type="password" placeholder="Minimal 6 karakter"
                        class="input-field w-full px-5 py-4 rounded-xl text-white placeholder-blue-200/30 text-sm">
                </div>
                <!-- Password strength indicator -->
                <div class="mt-2 flex items-center gap-2">
                    <div class="flex-1 h-1 bg-white/10 rounded-full overflow-hidden">
                        <div id="password-strength" class="h-full w-0 bg-gradient-to-r from-red-500 to-green-500 transition-all duration-300"></div>
                    </div>
                    <span id="strength-text" class="text-[10px] text-white/40">Kekuatan sandi</span>
                </div>
            </div>

            <!-- Register Button -->
            <button onclick="register()"
                class="btn-gradient w-full py-4 rounded-xl font-semibold text-white relative overflow-hidden group mt-6">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    Buat Akun
                </span>
            </button>

            <!-- Live Data Stream Indicator (matching dashboard) -->
          

            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-blue-200/10"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="px-3 bg-[#1b2f5c] text-blue-200/40">atau</span>
                </div>
            </div>

            <!-- Login Link -->
            <p class="text-center text-blue-200/60 text-sm">
                Sudah punya akun? 
                <a href="/login" class="text-cyan-400 hover:text-cyan-300 font-medium transition-all relative group">
                    Masuk sekarang
                    <i class="fas fa-arrow-right ml-1 text-xs group-hover:translate-x-1 transition-transform"></i>
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-cyan-400 to-blue-400 group-hover:w-full transition-all duration-300"></span>
                </a>
            </p>

            <!-- Terms (matching dashboard style) -->
            <p class="text-[10px] text-center text-blue-200/30 mt-6 leading-relaxed">
                Dengan mendaftar, Anda menyetujui
                <a href="#" class="text-blue-200/50 hover:text-cyan-400 transition-colors">Syarat Ketentuan</a>
                dan
                <a href="#" class="text-blue-200/50 hover:text-cyan-400 transition-colors">Kebijakan Privasi</a>
                AquaDrone
            </p>
        </div>

        <!-- Live clock (matching dashboard) -->
        <div class="mt-6 text-center border-t border-blue-200/10 pt-4">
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
        import { getAuth, createUserWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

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

        // Live Clock (matching dashboard)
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

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('password-strength');
        const strengthText = document.getElementById('strength-text');

        passwordInput.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            strengthBar.style.width = strength.percentage + '%';
            
            if (strength.level === 'Lemah') {
                strengthBar.style.background = 'linear-gradient(to right, #ef4444, #f97316)';
                strengthText.innerText = 'Lemah';
                strengthText.className = 'text-[10px] text-red-400';
            } else if (strength.level === 'Sedang') {
                strengthBar.style.background = 'linear-gradient(to right, #f97316, #eab308)';
                strengthText.innerText = 'Sedang';
                strengthText.className = 'text-[10px] text-yellow-400';
            } else if (strength.level === 'Kuat') {
                strengthBar.style.background = 'linear-gradient(to right, #eab308, #10b981)';
                strengthText.innerText = 'Kuat';
                strengthText.className = 'text-[10px] text-green-400';
            } else {
                strengthText.innerText = 'Kekuatan sandi';
                strengthText.className = 'text-[10px] text-white/40';
            }
        });

        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length > 5) strength += 20;
            if (password.length > 7) strength += 20;
            if (/[A-Z]/.test(password)) strength += 20;
            if (/[0-9]/.test(password)) strength += 20;
            if (/[^A-Za-z0-9]/.test(password)) strength += 20;

            let level = '';
            if (strength < 40) level = 'Lemah';
            else if (strength < 80) level = 'Sedang';
            else level = 'Kuat';

            return { percentage: strength, level: level };
        }

        // Register function with loading animation
        window.register = function () {
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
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
                    Mendaftar...
                </span>
            `;

            createUserWithEmailAndPassword(auth, email, password)
                .then(() => {
                    // Success animation
                    button.innerHTML = `
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            Berhasil! ✨
                        </span>
                    `;
                    button.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                    
                    setTimeout(() => {
                        window.location.href = "/login";
                    }, 1500);
                })
                .catch(error => {
                    // Re-enable button
                    button.disabled = false;
                    button.innerHTML = `
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <i class="fas fa-user-plus"></i>
                            Buat Akun
                        </span>
                    `;
                    
                    // Custom error messages
                    let errorMessage = error.message;
                    if (error.code === 'auth/email-already-in-use') {
                        errorMessage = 'Email sudah terdaftar';
                    } else if (error.code === 'auth/weak-password') {
                        errorMessage = 'Kata sandi minimal 6 karakter';
                    } else if (error.code === 'auth/invalid-email') {
                        errorMessage = 'Email tidak valid';
                    }
                    
                    alert(errorMessage);
                });
        };

        // Add floating animation to sensor values
        setInterval(() => {
            const phValue = document.querySelector('.value-glow');
            if (phValue) {
                const randomChange = (Math.random() * 0.2 - 0.1).toFixed(1);
                const currentPh = 7.2;
                // Just for animation, actual values come from Firebase
            }
        }, 3000);
    </script>
</body>
</html>