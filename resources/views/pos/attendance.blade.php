<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Gym - Modern Scan</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d9488;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-800: #1e293b;
            --bg: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .scan-container {
            width: 100%;
            max-width: 600px;
            text-align: center;
            padding: 2rem;
            animation: fadeIn 0.5s ease-out;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.05em;
        }

        p {
            color: #94a3b8;
            margin-bottom: 3rem;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 3rem;
        }

        .scan-input {
            width: 100%;
            height: 5rem;
            background: rgba(255,255,255,0.05);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 1.5rem;
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
            font-family: monospace;
        }

        .scan-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 40px rgba(13, 148, 136, 0.2);
        }

        /* Feedback Card */
        .feedback-card {
            background: white;
            color: var(--gray-800);
            padding: 3rem;
            border-radius: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .action-label {
            font-size: 5rem;
            font-weight: 900;
            line-height: 1;
        }

        .member-name {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .time {
            font-size: 1.125rem;
            color: #64748b;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes popIn { 
            from { opacity: 0; transform: scale(0.8) translateY(20px); } 
            to { opacity: 1; transform: scale(1) translateY(0); } 
        }

        .status-checkin { color: var(--success); }
        .status-checkout { color: var(--warning); }

        .back-btn {
            position: fixed;
            top: 2rem;
            left: 2rem;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.05);
            padding: 0.75rem 1.25rem;
            border-radius: 1rem;
            transition: all 0.2s;
        }

        .back-btn:hover {
            color: white;
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body x-data="attendanceSystem()">

    <a href="/admin" class="back-btn">
        <svg style="width: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali
    </a>
    
    <div class="scan-container">
        
        <div x-show="!lastScan">
            <h1>SIAP SCAN</h1>
            <p>Silakan tempelkan kartu member anda pada reader</p>

            <div class="input-wrapper">
                <input type="text" 
                    id="main-input"
                    class="scan-input" 
                    x-model="code" 
                    @keydown.enter="handleScan"
                    placeholder="SCAN DISINI"
                    autofocus>
            </div>
            
            <div style="font-size: 0.875rem; color: #475569;">
                Pastikan kursor aktif pada kotak input di atas
            </div>
        </div>

        <!-- Result Card -->
        <div x-show="lastScan" class="feedback-card">
            <div class="action-label" :class="lastScan?.action === 'CHECK-IN' ? 'status-checkin' : 'status-checkout'" x-text="lastScan?.action"></div>
            <div class="member-name" x-text="lastScan?.member_name"></div>
            <div class="time" x-text="'Pukul ' + lastScan?.time"></div>
            
            <div style="margin-top: 2rem; font-size: 0.875rem; color: #94a3b8;">
                Otomatis menutup dalam <span x-text="countdown"></span> detik...
            </div>
        </div>

    </div>

    <script>
        function attendanceSystem() {
            return {
                code: '',
                lastScan: null,
                countdown: 5,
                timer: null,

                async handleScan() {
                    if (!this.code) return;

                    try {
                        const res = await axios.post('/api/gym/attendance/scan', { code: this.code });
                        this.lastScan = res.data;
                        this.code = '';
                        this.startCountdown();
                    } catch (e) {
                        alert(e.response?.data?.message || 'Gagal memproses absensi');
                        this.code = '';
                    }
                },

                startCountdown() {
                    this.countdown = 5;
                    if (this.timer) clearInterval(this.timer);
                    this.timer = setInterval(() => {
                        this.countdown--;
                        if (this.countdown <= 0) {
                            this.lastScan = null;
                            clearInterval(this.timer);
                            // Auto focus back
                            setTimeout(() => {
                                document.getElementById('main-input').focus();
                            }, 100);
                        }
                    }, 1000);
                }
            }
        }

        // Keep focus on input
        document.addEventListener('click', () => {
            const input = document.getElementById('main-input');
            if (input) input.focus();
        });
    </script>
</body>
</html>
