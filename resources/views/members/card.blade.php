<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kartu Member - {{ $member->name }}</title>
    <style>
        /* Reset dan Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Container untuk cetak 2 kartu per halaman */
        .print-container {
            width: 210mm; /* Ukuran A4 */
            height: 297mm;
            padding: 10mm;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 10mm;
            background: white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border-radius: 8px;
        }

        /* Kartu Member - Ukuran seperti KTP */
        .member-card {
            width: 85.6mm; /* Standar KTP: 85.6 x 53.98mm */
            height: 53.98mm;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            box-shadow:
                0 4px 20px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(0, 0, 0, 0.05),
                inset 0 0 30px rgba(0, 0, 0, 0.02);
            display: flex;
            transition: all 0.3s ease;
        }

        .member-card:hover {
            transform: translateY(-2px);
            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(0, 0, 0, 0.08);
        }

        /* Bagian Kiri - Background dengan Brand */
        .card-left {
            width: 30mm;
            background: linear-gradient(180deg, #4f46e5 0%, #3730a3 100%);
            padding: 8px;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        /* Pattern Background */
        .card-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 2px, transparent 2px),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.05) 2px, transparent 2px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
        }

        /* Logo dan Brand */
        .gym-logo {
            text-align: center;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .logo-icon {
            width: 16px;
            height: 16px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            margin: 0 auto 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon i {
            font-size: 10px;
            color: white;
        }

        .gym-name {
            color: white;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Photo Member */
        .photo-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .photo-frame {
            width: 22mm;
            height: 22mm;
            background: white;
            border-radius: 4px;
            padding: 2px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo {
            width: 100%;
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(45deg, #f3f4f6, #e5e7eb);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            font-size: 14px;
            font-weight: 700;
            color: rgba(0, 0, 0, 0.2);
        }

        /* Member ID */
        .member-id {
            text-align: center;
            margin-top: 8px;
            position: relative;
            z-index: 1;
        }

        .member-id-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 5px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .member-id-code {
            color: white;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            font-family: 'Courier New', monospace;
        }

        /* Bagian Kanan - Informasi Member */
        .card-right {
            flex: 1;
            padding: 8px 10px;
            display: flex;
            flex-direction: column;
        }

        /* Header Informasi */
        .card-header {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 6px;
            margin-bottom: 6px;
        }

        .member-type {
            color: #4f46e5;
            font-size: 6px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .member-name {
            font-size: 11px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        /* Data Grid */
        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            margin-bottom: 8px;
        }

        .data-item {
            display: flex;
            flex-direction: column;
        }

        .data-label {
            color: #6b7280;
            font-size: 5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 1px;
        }

        .data-value {
            color: #1f2937;
            font-size: 7px;
            font-weight: 600;
            line-height: 1.2;
        }

        .data-sub {
            color: #9ca3af;
            font-size: 5px;
            margin-top: 1px;
        }

        /* Status Section */
        .status-section {
            margin-bottom: 8px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 6px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .status-badge.active {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-badge.pending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .status-badge.expired {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .status-badge i {
            font-size: 4px;
        }

        /* QR Code Section */
        .qr-section {
            margin-top: auto;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .qr-code {
            background: white;
            padding: 2px;
            border-radius: 3px;
            border: 1px solid #e5e7eb;
        }

        .qr-info {
            flex: 1;
            margin-left: 6px;
        }

        .qr-label {
            color: #6b7280;
            font-size: 5px;
            font-weight: 600;
            margin-bottom: 1px;
        }

        .qr-note {
            color: #9ca3af;
            font-size: 4px;
            line-height: 1.2;
        }

        /* Footer Card */
        .card-footer {
            position: absolute;
            bottom: 4px;
            left: 8px;
            right: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .valid-text {
            color: #9ca3af;
            font-size: 4px;
            font-style: italic;
        }

        .print-date {
            color: #9ca3af;
            font-size: 4px;
            display: flex;
            align-items: center;
            gap: 2px;
        }

        /* Hologram Effect */
        .hologram {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 12px;
            height: 12px;
            background: linear-gradient(45deg,
                rgba(255,255,255,0.8) 0%,
                rgba(255,255,255,0.2) 25%,
                rgba(255,255,255,0) 50%,
                rgba(255,255,255,0.2) 75%,
                rgba(255,255,255,0.8) 100%);
            border-radius: 50%;
            opacity: 0.5;
        }

        /* Microprint Security Lines */
        .microprint {
            position: absolute;
            bottom: 2px;
            left: 0;
            right: 0;
            height: 1px;
            background: repeating-linear-gradient(
                to right,
                transparent,
                transparent 1px,
                #e5e7eb 1px,
                #e5e7eb 2px
            );
            opacity: 0.3;
        }

        /* Styles untuk mode cetak */
        @media print {
            body {
                background: none !important;
                padding: 0 !important;
            }

            .print-container {
                width: 210mm;
                height: 297mm;
                box-shadow: none;
                border-radius: 0;
                page-break-inside: avoid;
            }

            .member-card {
                break-inside: avoid;
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }

            /* Hilangkan efek hover saat cetak */
            .member-card:hover {
                transform: none;
                box-shadow: none;
            }

            /* Tambahkan border untuk pemotongan */
            .member-card::after {
                content: '';
                position: absolute;
                top: -2px;
                left: -2px;
                right: -2px;
                bottom: -2px;
                border: 1px dashed #ccc;
                pointer-events: none;
            }
        }

        /* Tambahkan class untuk alignment di print container */
        .print-container .member-card {
            margin: auto;
        }

        /* CSS untuk preview single card */
        body.single-card {
            background: #f3f4f6;
        }

        body.single-card .member-card {
            margin: 0 auto;
        }
    </style>
    <!-- Font Awesome untuk ikon kecil -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="single-card">
    <div class="member-card">
        <!-- Efek hologram keamanan -->
        <div class="hologram"></div>

        <!-- Bagian Kiri Kartu -->
        <div class="card-left">
            <!-- Logo -->
            <div class="gym-logo">
                <div class="logo-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <div class="gym-name">WEB GYM</div>
            </div>

            <!-- Foto Member -->
            <div class="photo-container">
                <div class="photo-frame">
                    <div class="photo">
                        @if($member->photo_path && Storage::exists($member->photo_path))
                            <img src="{{ Storage::url($member->photo_path) }}" alt="{{ $member->name }}">
                        @else
                            <div class="photo-placeholder">{{ strtoupper(substr($member->name,0,1)) }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Member ID -->
            <div class="member-id">
                <div class="member-id-label">Member ID</div>
                <div class="member-id-code">{{ $member->member_code }}</div>
            </div>
        </div>

        <!-- Bagian Kanan Kartu -->
        <div class="card-right">
            <!-- Header -->
            <div class="card-header">
                <div class="member-type">Premium Member</div>
                <div class="member-name">{{ $member->name }}</div>
            </div>

            <!-- Data Grid -->
            <div class="data-grid">
                <div class="data-item">
                    <div class="data-label">Paket</div>
                    <div class="data-value">{{ optional($member->memberPackage)->name ?? '-' }}</div>
                </div>

                <div class="data-item">
                    <div class="data-label">Mulai</div>
                    <div class="data-value">{{ optional($member->start_date)?->format('d/m/Y') ?? '-' }}</div>
                </div>

                <div class="data-item">
                    <div class="data-label">Berakhir</div>
                    @php
                    $expiredDate = $member->expired_date ? \Illuminate\Support\Carbon::parse($member->expired_date) : null;
                @endphp
                <div class="data-value">{{ $expiredDate?->format('d/m/Y') ?? '-' }}</div>
                @if($expiredDate && $expiredDate->isFuture())
                    <div class="data-sub">{{ $expiredDate->diffInDays(now()) }} hari lagi</div>
                @endif
                </div>

                <div class="data-item">
                    <div class="data-label">Telp</div>
                    <div class="data-value">{{ $member->phone ?? '-' }}</div>
                </div>
            </div>

            <!-- Status -->
            <div class="status-section">
                @php
                    $statusClass = match(strtolower($member->status)) {
                        'active', 'aktif' => 'active',
                        'pending', 'menunggu' => 'pending',
                        'expired', 'kadaluarsa' => 'expired',
                        default => 'active'
                    };
                @endphp
                <div class="status-badge {{ $statusClass }}">
                    <i class="fas fa-circle"></i>
                    {{ strtoupper($member->status) }}
                </div>
            </div>

            <!-- QR Code -->
            <div class="qr-section">
                <div class="qr-code">
                    {!! QrCode::size(50)->style('round')->eye('circle')->margin(0)->color(30, 64, 175)->generate($member->member_code) !!}
                </div>
                <div class="qr-info">
                    <div class="qr-label">Scan QR untuk verifikasi</div>
                    <div class="qr-note">Tunjukkan kartu ini saat masuk gym</div>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer">
                <div class="valid-text">Kartu sah hanya dengan QR Code</div>
                <div class="print-date">
                    <i class="fas fa-calendar"></i>
                    {{ now()->format('m/Y') }}
                </div>
            </div>

            <!-- Microprint security -->
            <div class="microprint"></div>
        </div>
    </div>

    <script>
        // Script untuk print multiple cards
        document.addEventListener('DOMContentLoaded', function() {
            // Jika ingin print 4 kartu per halaman
            const printMultiple = false; // Set true untuk print multiple

            if (printMultiple && window.location.search.includes('print=multiple')) {
                const card = document.querySelector('.member-card');
                const container = document.createElement('div');
                container.className = 'print-container';

                // Clone card 4x
                for (let i = 0; i < 4; i++) {
                    const clone = card.cloneNode(true);
                    container.appendChild(clone);
                }

                document.body.innerHTML = '';
                document.body.appendChild(container);

                // Auto print
                setTimeout(() => window.print(), 500);
            }

            // Auto print untuk single card
            if (window.location.search.includes('autoprint')) {
                setTimeout(() => window.print(), 1000);
            }
        });
    </script>
</body>
</html>
