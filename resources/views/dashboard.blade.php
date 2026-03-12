<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>AquaDrone • Monitoring System</title>
    <!-- Tailwind + Chart.js + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(145deg, #0b1a3a 0%, #1b2f5c 100%); 
            min-height: 100vh; 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
        } 
        .glass-panel { 
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.05); 
            box-shadow: 0 20px 35px -8px rgba(0,20,40,0.6);
        } 
        .glass-card {
            background: rgba(20, 40, 70, 0.5);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(90, 150, 255, 0.2);
            transition: all 0.2s ease;
        }
        .glass-card:hover {
            border-color: rgba(90, 150, 255, 0.5);
            background: rgba(30, 55, 95, 0.6);
        }
        .live-pulse {
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.5);
            animation: pulse-green 2s infinite;
        }
        @keyframes pulse-green {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.5); }
            70% { box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }
        .value-glow { 
            text-shadow: 0 0 10px rgba(255,255,255,0.3);
        }
    </style>
</head>
<body class="p-4 md:p-8 text-white">

    <div class="max-w-7xl mx-auto">

        <!-- ========== HEADER ========== -->
        <header class="glass-panel rounded-2xl p-5 mb-8 flex flex-col md:flex-row justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="bg-gradient-to-br from-blue-400 to-cyan-500 p-3 rounded-xl shadow-lg">
                    <i class="fas fa-robot text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">AQUADRONE<span class="text-xs align-top text-cyan-300 ml-1">ⓘ</span></h1>
                    <p class="text-[11px] text-blue-200/80 tracking-wide">real‑time water quality • submersible</p>
                </div>
            </div>

            <div class="flex items-center gap-5 mt-4 md:mt-0">
                <!-- JAM REAL TIME -->
                <div class="flex items-center gap-2 bg-white/5 px-4 py-2 rounded-full border border-white/10">
                    <i class="fas fa-clock text-cyan-300 text-sm"></i>
                    <span id="liveClock" class="text-sm font-mono font-semibold tracking-wider">--:--:--</span>
                </div>

                <!-- Indikator live -->
                <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/30 px-4 py-2 rounded-full">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-xs font-medium text-emerald-300 tracking-wider">LIVE</span>
                    <span class="text-xs text-white/50 mx-1">|</span>
                   <button onclick="logout()" class="text-xs text-red-400">Logout</button>
                </div>
            </div>
        </header>

        <!-- ========== CARD SENSOR ========== -->
        <section class="glass-panel rounded-3xl p-6 md:p-8 mb-8">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-2">
                    <i class="fas fa-satellite-dish text-blue-300 text-sm"></i>
                    <h2 class="text-sm font-medium uppercase tracking-widest text-blue-200/80">Sensor Stream</h2>
                </div>
                <div class="flex gap-1 text-[10px] bg-black/20 px-3 py-1.5 rounded-full">
                    <i class="fas fa-check-circle text-green-400"></i>
                    <span class="text-white/80">terhubung</span>
                </div>
            </div>

            <!-- Grid 3 kolom sensor -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-7 mb-4">
                <!-- pH card -->
                <div class="glass-card rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-emerald-500/20 to-transparent rounded-bl-full"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs text-emerald-300/80 flex items-center gap-1"><i class="fas fa-droplet"></i> pH Level</span>
                            <div class="text-5xl font-light mt-1 value-glow"><span id="ph-value" class="font-semibold tracking-tight">0.00</span></div>
                        </div>
                        <i class="fas fa-flask text-3xl text-emerald-500/40"></i>
                    </div>
                    <div class="mt-3 text-[11px] text-white/40 flex gap-2">
                        <span class="bg-emerald-500/20 px-2 py-0.5 rounded-full text-emerald-300">ideal 6.5–8.5</span>
                        <span id="ph-status" class="px-2 py-0.5 rounded-full text-xs font-semibold"></span>
                    </div>
                </div>

                <!-- Turbidity card -->
                <div class="glass-card rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-amber-500/20 to-transparent rounded-bl-full"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs text-amber-300/80 flex items-center gap-1"><i class="fas fa-water"></i> Turbidity</span>
                            <div class="text-5xl font-light mt-1 value-glow"><span id="turbidity-value" class="font-semibold tracking-tight">0</span> <span class="text-xl text-white/50">NTU</span></div>
                        </div>
                        <i class="fas fa-cloud-rain text-3xl text-amber-500/40"></i>
                    </div>
                    <div class="mt-3 text-[11px] flex gap-2 items-center">
                        <span class="bg-amber-500/20 px-2 py-0.5 rounded-full text-amber-300">Kekeruhan</span>
                        <span id="turbidity-status" class="px-2 py-0.5 rounded-full text-xs font-semibold"></span>
                    </div>
                </div>

                <!-- Suhu card -->
                <div class="glass-card rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-bl from-cyan-500/20 to-transparent rounded-bl-full"></div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs text-cyan-300/80 flex items-center gap-1"><i class="fas fa-thermometer-half"></i> suhu</span>
                            <div class="text-5xl font-light mt-1 value-glow"><span id="ds-value" class="font-semibold tracking-tight">450</span> <span class="text-xl text-white/50">°C</span></div>
                        </div>
                        <i class="fas fa-microchip text-3xl text-cyan-500/40"></i>
                    </div>
                    <div class="mt-3 text-[11px] text-white/40 flex gap-2">
                        <span class="bg-cyan-500/20 px-2 py-0.5 rounded-full text-cyan-300">TDS</span>
                    </div>
                </div>
            </div>

            <!-- Status drone -->
            <div class="flex flex-wrap gap-4 justify-between items-center mt-6 text-xs text-blue-200/60 border-t border-white/10 pt-4">
                <div class="flex items-center gap-3">
                    <i class="fas fa-wifi text-lg text-blue-300"></i>
                    <span class="tracking-wide">Koneksi drone <span class="text-green-400 font-semibold">stabil</span></span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-bolt text-amber-400"></i>
                    <span>Baterai <span class="text-white font-mono">98%</span></span>
                    <span class="w-16 h-1.5 bg-white/20 rounded-full overflow-hidden"><span class="block h-full w-[98%] bg-gradient-to-r from-green-400 to-green-300 rounded-full"></span></span>
                </div>
            </div>
        </section>

        <!-- ========== GRAFIK ========== -->
        <div class="glass-panel rounded-3xl p-5 md:p-7 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
                <div class="flex items-center gap-3">
                    <div class="bg-cyan-500/20 p-2.5 rounded-xl"><i class="fas fa-chart-line text-cyan-300"></i></div>
                    <h3 class="font-semibold text-white text-lg">Trend Monitoring</h3>
                </div>
                <div class="flex bg-white/5 p-1 rounded-2xl border border-white/10">
                    <button class="px-5 py-2 text-xs bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl shadow-lg shadow-cyan-500/20 font-medium">LIVE</button>
                </div>
            </div>
            <div class="h-[320px] w-full">
                <canvas id="waterChart"></canvas>
            </div>
        </div>

        <!-- ========== INFO PERANGKAT ========== -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="glass-panel rounded-2xl p-5 flex items-center gap-4">
                <div class="bg-indigo-500/20 p-4 rounded-2xl">
                    <i class="fas fa-circle-info text-2xl text-indigo-300"></i>
                </div>
                <div>
                    <h5 class="text-sm font-semibold text-white">Underwater drone v2.1</h5>
                    <p class="text-xs text-white/50 leading-relaxed">Data TDS dikonversi dari konduktivitas, sensor terkalibrasi otomatis.</p>
                </div>
            </div>
            <div class="glass-panel rounded-2xl p-5 flex items-center gap-4">
                <div class="bg-emerald-500/20 p-4 rounded-2xl">
                    <i class="fas fa-shield-alt text-2xl text-emerald-300"></i>
                </div>
                <div>
                    <h5 class="text-sm font-semibold text-white">Sistem aman</h5>
                    <p class="text-xs text-white/50">Enkripsi data, sinyal <span class="text-emerald-400">-67 dBm</span> · kedalaman 1.2 m</p>
                </div>
            </div>
        </div>

        <!-- ========== REMOTE CONTROL ========== -->
        <div class="glass-panel rounded-3xl p-6 mt-8 text-center">
            <h3 class="text-lg font-semibold mb-6 text-white">Drone Remote Control</h3>

            <div class="flex flex-col items-center gap-4">

                <!-- Up -->
                <button 
                    onmousedown="sendCommand('up')" 
                    onmouseup="sendCommand('stop')"
                    ontouchstart="sendCommand('up')" 
                    ontouchend="sendCommand('stop')"
                    class="w-20 h-20 bg-blue-500 rounded-2xl text-3xl shadow-lg active:scale-95 hover:bg-blue-600 transition-colors">
                    ⬆
                </button>

                <div class="flex gap-8">
                    <!-- Left -->
                    <button 
                        onmousedown="sendCommand('left')" 
                        onmouseup="sendCommand('stop')"
                        ontouchstart="sendCommand('left')" 
                        ontouchend="sendCommand('stop')"
                        class="w-20 h-20 bg-blue-500 rounded-2xl text-3xl shadow-lg active:scale-95 hover:bg-blue-600 transition-colors">
                        ⬅
                    </button>

                    <!-- Right -->
                    <button 
                        onmousedown="sendCommand('right')" 
                        onmouseup="sendCommand('stop')"
                        ontouchstart="sendCommand('right')" 
                        ontouchend="sendCommand('stop')"
                        class="w-20 h-20 bg-blue-500 rounded-2xl text-3xl shadow-lg active:scale-95 hover:bg-blue-600 transition-colors">
                        ➡
                    </button>
                </div>

                <!-- Down -->
                <button 
                    onmousedown="sendCommand('down')" 
                    onmouseup="sendCommand('stop')"
                    ontouchstart="sendCommand('down')" 
                    ontouchend="sendCommand('stop')"
                    class="w-20 h-20 bg-blue-500 rounded-2xl text-3xl shadow-lg active:scale-95 hover:bg-blue-600 transition-colors">
                    ⬇
                </button>

                <!-- Stop -->
                <button 
                    onclick="sendCommand('stop')"
                    class="mt-4 px-6 py-2 bg-red-500 rounded-xl text-white font-semibold hover:bg-red-600 transition-colors">
                    STOP
                </button>

            </div>
            
            <!-- Status Command -->
            <div class="mt-6 text-sm text-blue-200">
                Command terakhir: <span id="lastCommand" class="font-mono bg-white/10 px-3 py-1 rounded-full">-</span>
            </div>
            
            <!-- Path Info -->
            <div class="mt-2 text-xs text-blue-300/60">
                Path: <span id="lastPath" class="font-mono">kontrol/</span>
            </div>
        </div>
    </div>

    <!-- ========== CHART INIT ========== -->
    <script>
        const ctx = document.getElementById('waterChart').getContext('2d');
        window.liveChart = new Chart(ctx, {
            type: 'line',
            data: { 
                labels: [],
                datasets: [
                    { label: 'pH Level', data: [], borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', borderWidth: 3, tension: 0.2, pointRadius: 2, pointHoverRadius: 6 },
                    { label: 'Turbidity (NTU)', data: [], borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,0.1)', borderWidth: 3, tension: 0.2, pointRadius: 2, pointHoverRadius: 6 },
                    { label: 'Temperature (°C)', data: [], borderColor: '#06b6d4', backgroundColor: 'rgba(6,182,212,0.1)', borderWidth: 3, tension: 0.2, pointRadius: 2, pointHoverRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#FFF', font: { size: 11 }, boxWidth: 12, usePointStyle: true } },
                    tooltip: { backgroundColor: '#0f2a4a', titleColor: '#eee' }
                },
                scales: {
                    y: { grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#ccc' } },
                    x: { grid: { display: false }, ticks: { color: '#ccc', maxRotation: 15 } }
                }
            }
        });
    </script>

    <!-- ========== FIREBASE + LOGIC ========== -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
        import { 
            getDatabase, 
            ref, 
            onValue, 
            set
        } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-database.js";
        import { getAuth, onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

        // ======================
        // Firebase Config
        // ======================
        const firebaseConfig = {
            apiKey: "AIzaSyBc0ECATnT1y2clQr1CJQdtbZQw11Gazm8",
            authDomain: "project-drone-c12d1.firebaseapp.com",
            databaseURL: "https://project-drone-c12d1-default-rtdb.asia-southeast1.firebasedatabase.app",
            projectId: "project-drone-c12d1",
            storageBucket: "project-drone-c12d1.firebasestorage.app",
            messagingSenderId: "270542861949",
            appId: "1:270542861949:web:3cfcf6643b1679d3db6314"
        };

        // ======================
        // Initialize
        // ======================
        const app = initializeApp(firebaseConfig);
        const database = getDatabase(app);
        const auth = getAuth(app);

        // ======================
        // 🎮 SEND CONTROL COMMAND
        // Mengirim nilai string ke path kontrol/
        // ======================
        window.sendCommand = function(direction) {
            // Validasi direction
            const validDirections = ['up', 'down', 'left', 'right', 'stop'];
            if (!validDirections.includes(direction)) {
                console.error('Direction tidak valid:', direction);
                return;
            }
            
            // Buat reference ke path kontrol (root kontrol)
            const controlRef = ref(database, 'kontroller');
            
            // Simpan ke console untuk debugging
            console.log(`Mengirim command: ${direction} ke path: kontrol`);
            
            // Kirim nilai string ke Firebase (langsung nilai direction)
            set(controlRef, direction)
            .then(() => {
                console.log(`✅ Command ${direction} berhasil dikirim ke path kontrol`);
                
                // Update tampilan di UI
                const lastCommandEl = document.getElementById('lastCommand');
                if (lastCommandEl) {
                    lastCommandEl.innerText = direction;
                }
                
                const lastPathEl = document.getElementById('lastPath');
                if (lastPathEl) {
                    lastPathEl.innerText = 'kontrol';
                }
            })
            .catch((error) => {
                console.error('❌ Gagal mengirim command:', error);
            });
        };

        // ======================
        // 🔐 Proteksi Login
        // ======================
        onAuthStateChanged(auth, (user) => {
            if (!user) {
                window.location.href = "/login";
            }
        });

        // ======================
        // 🚪 Logout
        // ======================
        window.logout = function () {
            signOut(auth).then(() => {
                window.location.href = "/login";
            });
        };

        // ======================
        // ⏰ Jam Realtime
        // ======================
        function updateClock() {
            const now = new Date();
            const timeString =
                now.getHours().toString().padStart(2,'0') + ':' +
                now.getMinutes().toString().padStart(2,'0') + ':' +
                now.getSeconds().toString().padStart(2,'0');

            const clockEl = document.getElementById("liveClock");
            if (clockEl) {
                clockEl.innerText = timeString;
            }
        }

        setInterval(updateClock, 1000);
        updateClock();

        // ======================
        // 📡 Firebase Realtime Listener untuk Sensor
        // ======================
        const sensorRef = ref(database, "sensor");

        onValue(sensorRef, (snapshot) => {
            const data = snapshot.val();
            if (!data) return;

            // Update angka
            document.getElementById("ph-value").innerText =
                data.ph ? Number(data.ph).toFixed(1) : '0.0';

            document.getElementById("turbidity-value").innerText =
                data.turbidity ? Math.round(data.turbidity) : '0';

            document.getElementById("ds-value").innerText = 
                data.suhu ? Number(data.suhu).toFixed(1) : '0.0';

            // STATUS PH
            let phStatusText = "";
            let phStatusClass = "";

            if (data.ph < 6.5) {
                phStatusText = "Asam";
                phStatusClass = "bg-red-500/20 text-red-400";
            } else if (data.ph <= 7.5) {
                phStatusText = "Normal";
                phStatusClass = "bg-green-500/20 text-green-400";
            } else {
                phStatusText = "Basa";
                phStatusClass = "bg-blue-500/20 text-blue-400";
            }

            const phStatusEl = document.getElementById("ph-status");
            if (phStatusEl) {
                phStatusEl.innerText = phStatusText;
                phStatusEl.className = `px-2 py-0.5 rounded-full text-xs font-semibold ${phStatusClass}`;
            }

            // STATUS TURBIDITY
            let turbidityStatusText = "";
            let turbidityStatusClass = "";

            if (data.turbidity <= 1200) {
                turbidityStatusText = "Jernih";
                turbidityStatusClass = "bg-green-500/20 text-green-400";
            } else {
                turbidityStatusText = "Keruh";
                turbidityStatusClass = "bg-red-500/20 text-red-400";
            }

            const turbidityStatusEl = document.getElementById("turbidity-status");
            if (turbidityStatusEl) {
                turbidityStatusEl.innerText = turbidityStatusText;
                turbidityStatusEl.className = `px-2 py-0.5 rounded-full text-xs font-semibold ${turbidityStatusClass}`;
            }

            // 📊 Update Chart
            if (window.liveChart) {
                const now = new Date();
                const chartTime =
                    now.getHours().toString().padStart(2,'0') + ':' +
                    now.getMinutes().toString().padStart(2,'0') + ':' +
                    now.getSeconds().toString().padStart(2,'0');

                window.liveChart.data.labels.push(chartTime);

                window.liveChart.data.datasets[0].data.push(
                    data.ph ? Number(data.ph) : 0
                );

                window.liveChart.data.datasets[1].data.push(
                    data.turbidity ? Number(data.turbidity) : 0
                );

                window.liveChart.data.datasets[2].data.push(
                    data.suhu ? Number(data.suhu) : 0
                );

                if (window.liveChart.data.labels.length > 12) {
                    window.liveChart.data.labels.shift();
                    window.liveChart.data.datasets.forEach(ds => ds.data.shift());
                }

                window.liveChart.update();
            }
        });

        // ======================
        // 📡 Listener untuk melihat nilai di path kontrol
        // ======================
        const kontrolRef = ref(database, "kontrol");
        onValue(kontrolRef, (snapshot) => {
            const value = snapshot.val();
            console.log('Nilai di path kontrol:', value);
            
            // Update UI dengan nilai terbaru dari kontrol
            const lastCommandEl = document.getElementById('lastCommand');
            if (lastCommandEl && value) {
                lastCommandEl.innerText = value;
            }
        });

    </script>
</body>
</html>