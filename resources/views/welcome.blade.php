<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Underwater Drone - Monitoring System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #1a237e; }
        .glass-card { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="p-4 md:p-8 font-sans text-white">

    <div class="max-w-7xl mx-auto"> 
        <header class="flex flex-col md:flex-row justify-between items-center bg-[#283593] p-4 rounded-xl mb-6 shadow-2xl border border-blue-700/50">
            <div class="flex items-center gap-4">
                <div class="bg-blue-500 p-3 rounded-xl shadow-inner">
                    <i class="fas fa-microchip text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-wider uppercase">Underwater Drone</h1>
                    <p class="text-[10px] text-blue-200 opacity-80 uppercase tracking-tighter">Water Quality Monitoring System</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4 mt-4 md:mt-0">
                <div class="relative">
                    <select class="bg-[#1a237e] border border-blue-400 rounded-lg px-4 py-1.5 text-sm appearance-none pr-8 cursor-pointer focus:outline-none">
                        <option>Kolam Ikan/Tambak</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-2.5 text-xs text-blue-300"></i>
                </div>
                <div class="text-right border-l border-blue-700 pl-4">
                    <p class="text-[10px] text-blue-300">Updated: 14.35.48</p>
                    <button class="hover:rotate-180 transition-all duration-500"><i class="fas fa-sync-alt text-sm"></i></button>
                </div>
            </div>
        </header>

        <section class="bg-[#283593]/40 border border-blue-700/30 p-6 rounded-3xl mb-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-lg font-semibold flex items-center gap-2">
                        <i class="fas fa-wave-square text-blue-400 text-sm"></i> Status Monitoring
                    </h2>
                    <p class="text-xs text-blue-200/60">Real-time sensor data (pH + Turbidity + Ds18B20)</p>
                </div>
                <div class="flex items-center gap-2 bg-green-500/20 px-3 py-1 rounded-full border border-green-500/50">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-ping"></span>
                    <span class="text-[10px] font-bold text-green-400 uppercase tracking-widest">● Live</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="glass-card p-6 rounded-2xl border-t-4 border-green-400 relative">
                    <span class="absolute top-3 right-3 text-green-400 text-[10px]">●</span>
                    <div class="text-4xl font-bold mb-1">7.2</div>
                    <div class="text-xs font-medium text-blue-100">pH Level</div>
                    <div class="text-[9px] text-blue-300 mt-2">Optimal: 6.5 - 8.5</div>
                </div>
                <div class="glass-card p-6 rounded-2xl border-t-4 border-orange-400 relative">
                    <span class="absolute top-3 right-3 text-orange-400 text-[10px]">●</span>
                    <div class="text-4xl font-bold mb-1">10.4</div>
                    <div class="text-xs font-medium text-blue-100">Turbidity</div>
                    <div class="text-[9px] text-blue-300 mt-2">Optimal: < 10 NTU</div>
                </div>
                <div class="glass-card p-6 rounded-2xl border-t-4 border-blue-400 relative">
                    <span class="absolute top-3 right-3 text-blue-400 text-[10px]">●</span>
                    <div class="text-4xl font-bold mb-1">450</div>
                    <div class="text-xs font-medium text-blue-100">Ds18B20</div>
                    <div class="text-[9px] text-blue-300 mt-2">Optimal: < 500 ppm</div>
                </div>
            </div>

            <div class="flex justify-between items-center text-[10px] text-blue-300">
                <div class="flex items-center gap-2">
                    <i class="fas fa-wifi"></i> Koneksi Drone Stabil
                </div>
                <div class="italic">Mode: Sensor Aktif</div>
            </div>
        </section>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-lg flex flex-col relative">
                <div class="bg-blue-600 w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-200">
                    <i class="fas fa-flask text-white text-xl"></i>
                </div>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Keasaman Air</p>
                <h4 class="text-2xl font-black text-gray-800">   {{ $sensor['pH'] ?? '-' }} <span class="text-sm font-normal text-gray-400 ml-1 text-blue-600">pH</span></h4>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg flex flex-col relative border-b-4 border-orange-100">
                <div class="bg-orange-500 w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-orange-200">
                    <i class="fas fa-eye-slash text-white text-xl"></i>
                </div>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Kekeruhan</p>
                <h4 class="text-2xl font-black text-gray-800">{{ $sensor['Turbidity'] ?? '-' }}<span class="text-sm font-normal text-gray-400 ml-1 text-orange-500">NTU</span></h4>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg flex flex-col relative">
                <div class="bg-cyan-500 w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-cyan-200">
                    <i class="fas fa-vial text-white text-xl"></i>
                </div>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Zat Terlarut</p>
                <h4 class="text-2xl font-black text-gray-800">450 <span class="text-sm font-normal text-gray-400 ml-1 text-cyan-600">ppm</span></h4>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-2xl mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <h3 class="font-bold text-gray-800 text-lg">Grafik Monitoring Real-time</h3>
                <div class="flex bg-gray-100 p-1 rounded-xl">
                    <button class="px-5 py-1.5 text-xs bg-[#1a237e] text-white rounded-lg shadow-md">Live Stream</button>
                    <button class="px-5 py-1.5 text-xs text-gray-500">History</button>
                </div>
            </div>
            
            <div class="h-[350px] w-full">
                <canvas id="waterChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white/90 rounded-2xl p-4 flex items-center gap-4 shadow-md border border-white">
                <div class="bg-blue-100 text-[#1a237e] p-3 rounded-full">
                    <i class="fas fa-info-circle text-lg"></i>
                </div>
                <div>
                    <h5 class="text-xs font-bold text-gray-800">Sistem Drone</h5>
                    <p class="text-[10px] text-gray-500">Data TDS dikonversi dari konduktivitas elektrik air secara otomatis.</p>
                </div>
            </div>

            <div class="bg-white/90 rounded-2xl p-4 flex items-center gap-4 shadow-md border border-white">
                <div class="bg-blue-800 text-white p-3 rounded-xl">
                    <i class="fas fa-battery-three-quarters text-lg"></i>
                </div>
                <div>
                    <h5 class="text-xs font-bold text-gray-800 uppercase tracking-tighter">Status Perangkat</h5>
                    <p class="text-[10px] text-gray-500">Baterai: <span class="font-bold text-green-600">85%</span> | Sinyal: <span class="font-bold text-blue-800">Stabil</span></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('waterChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['14:30', '14:31', '14:32', '14:33', '14:34', '14:35'],
                datasets: [
                    {
                        label: 'pH Level',
                        data: [7.1, 7.2, 7.1, 7.3, 7.2, 7.2],
                        borderColor: '#10b981', // Emerald
                        backgroundColor: '#10b981',
                        borderWidth: 3,
                        tension: 0.3
                    },
                    {
                        label: 'Turbidity (NTU)',
                        data: [10, 10.5, 11, 10.4, 10.2, 10.4],
                        borderColor: '#f59e0b', // Amber
                        backgroundColor: '#f59e0b',
                        borderWidth: 3,
                        tension: 0.3
                    },
                    {
                        label: 'Ds12B20 (ppm)',
                        data: [440, 445, 450, 448, 452, 450],
                        borderColor: '#06b6d4', // Cyan
                        backgroundColor: '#06b6d4',
                        borderWidth: 3,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { boxWidth: 12, font: { size: 11, weight: 'bold' } }
                    }
                },
                scales: {
                    y: {
                        grid: { borderDash: [4, 4] },
                        ticks: { font: { size: 10 } }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>