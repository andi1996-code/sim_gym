<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir Gym - Modern POS</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d9488;
            --primary-light: #f0fdfa;
            --secondary: #0f172a;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --card-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--gray-900);
            min-height: 100vh;
        }

        .pos-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            height: 100vh;
            overflow: hidden;
        }

        /* Top Header */
        .top-header {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--gray-200);
            grid-column: span 2;
        }

        .logo-section h1 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.025em;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Left Content: Catalog & Cart */
        .content-area {
            display: grid;
            grid-template-rows: auto 1fr;
            padding: 1.5rem;
            gap: 1.5rem;
            overflow-y: auto;
        }

        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
        }

        .item-card {
            background: white;
            padding: 1.25rem;
            border-radius: 1rem;
            border: 1px solid var(--gray-200);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 140px;
        }

        .item-card:hover {
            border-color: var(--primary);
            box-shadow: var(--card-shadow-lg);
            transform: translateY(-2px);
        }

        .item-card:active {
            transform: scale(0.98);
        }

        .item-card .name {
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
            line-height: 1.3;
        }

        .item-card .badge {
            font-size: 0.65rem;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: var(--gray-400);
            margin-bottom: 0.75rem;
        }

        .item-card .price {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .item-card .stock {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-top: 0.5rem;
        }

        /* Right Sidebar: Member & Cart Summary */
        .sidebar {
            background: white;
            border-left: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            box-shadow: -4px 0 15px rgba(0,0,0,0.03);
            z-index: 10;
        }

        .sidebar-section {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 800;
            color: var(--gray-400);
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Member Scan Input */
        .scan-input {
            width: 100%;
            height: 3.5rem;
            border: 2px solid var(--gray-200);
            border-radius: 0.75rem;
            padding: 0 1rem;
            font-size: 1.125rem;
            font-weight: 700;
            text-align: center;
            transition: all 0.2s;
            background: var(--gray-50);
        }

        .scan-input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .member-info {
            background: var(--primary-light);
            border: 1px solid var(--primary);
            padding: 1rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1rem;
        }

        .member-info .name {
            font-weight: 700;
            display: block;
        }

        .member-info .code {
            font-size: 0.75rem;
            opacity: 0.6;
        }

        /* Cart Items List */
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--gray-50);
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 700;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .cart-item-price {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1px solid var(--gray-200);
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1rem;
        }

        .cart-item-subtotal {
            text-align: right;
            font-weight: 800;
            font-size: 0.95rem;
            color: var(--primary);
        }

        /* Footer Checkout */
        .sidebar-footer {
            padding: 1.5rem;
            background: var(--gray-50);
            border-top: 1px solid var(--gray-200);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            font-weight: 900;
        }

        .btn-checkout {
            width: 100%;
            height: 4rem;
            border: none;
            border-radius: 1rem;
            background: var(--primary);
            color: white;
            font-size: 1.125rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
        }

        .btn-checkout:hover {
            background: #0f766e;
            transform: translateY(-2px);
        }

        .btn-checkout:active {
            transform: translateY(0);
        }

        /* Utility */
        .flex-between { display: flex; justify-content: space-between; align-items: center; }
        .hidden { display: none !important; }

        /* Tabs */
        .catalog-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .tab-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            border: 1px solid var(--gray-200);
            background: white;
            font-weight: 700;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.2);
        }

        /* Toast / Notification System */
        #toast-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
        }

        .toast {
            background: var(--gray-900);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            margin-top: 0.75rem;
            box-shadow: var(--card-shadow-lg);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>
<body x-data="posSystem()">
    
    <div class="pos-container">
        <!-- Top Header -->
        <header class="top-header">
            <div class="logo-section">
                <h1>GYM MANAGEMENT <span style="opacity: 0.5; font-weight: 400;">POS</span></h1>
            </div>
            <div class="user-section">
                <a href="/admin" style="text-decoration: none; font-size: 0.85rem; font-weight: 700; color: var(--gray-500); border: 1px solid var(--gray-200); padding: 0.5rem 1rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>Kembali ke Admin</span>
                </a>
            </div>
        </header>

        <!-- Left Content -->
        <main class="content-area">
            <div>
                <div class="catalog-tabs">
                    <button class="tab-btn" :class="{ 'active': category === 'package' }" @click="category = 'package'">Paket Member</button>
                    <button class="tab-btn" :class="{ 'active': category === 'product' }" @click="category = 'product'">Produk & Retail</button>
                </div>

                <!-- Catalog Grid -->
                <div class="catalog-grid" x-show="category === 'package'">
                    <template x-for="item in packages" :key="item.id">
                        <div class="item-card" @click="addToCart('package', item)">
                            <div>
                                <div class="badge">Eksklusif</div>
                                <div class="name" x-text="item.name"></div>
                            </div>
                            <div>
                                <div class="price">Rp <span x-text="formatNumber(item.price)"></span></div>
                                <div class="stock" x-text="item.duration_day + ' Hari Durasi'"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="catalog-grid" x-show="category === 'product'">
                    <template x-for="item in products" :key="item.id">
                        <div class="item-card" @click="addToCart('product', item)">
                            <div>
                                <div class="badge">Retail</div>
                                <div class="name" x-text="item.name"></div>
                            </div>
                            <div>
                                <div class="price">Rp <span x-text="formatNumber(item.price)"></span></div>
                                <div class="stock" x-text="'Stok: ' + item.stock"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </main>

        <!-- Right Sidebar -->
        <aside class="sidebar">
            <!-- Member Scanner -->
            <div class="sidebar-section">
                <div class="section-title">Anggota (Scan Kartu)</div>
                <input type="text" 
                    placeholder="Scan di sini..." 
                    class="scan-input" 
                    x-model="scanCode" 
                    @keydown.enter.prevent="scanMember">
                
                <div class="member-info" x-show="member">
                    <div>
                        <span class="name" x-text="member?.name"></span>
                        <span class="code" x-text="member?.member_code"></span>
                    </div>
                    <button @click="member = null" style="background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer; padding: 5px;">&times;</button>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="section-title" style="padding: 1.5rem 1.5rem 0.5rem 1.5rem;">Daftar Pesanan</div>
            <div class="cart-items">
                <template x-for="(item, key) in cart" :key="key">
                    <div class="cart-item">
                        <div class="cart-item-details">
                            <span class="cart-item-name" x-text="item.name"></span>
                            <span class="cart-item-price" x-text="'@ Rp ' + formatNumber(item.price)"></span>
                            <div class="cart-item-qty">
                                <button class="qty-btn" @click="updateQty(key, -1)">-</button>
                                <span style="font-weight: 700; width: 20px; text-align: center;" x-text="item.quantity"></span>
                                <button class="qty-btn" @click="updateQty(key, 1)">+</button>
                            </div>
                        </div>
                        <div class="cart-item-subtotal">
                            Rp <span x-text="formatNumber(item.price * item.quantity)"></span>
                        </div>
                    </div>
                </template>

                <div x-show="Object.keys(cart).length === 0" style="text-align: center; color: var(--gray-400); margin-top: 3rem;">
                    <svg style="height: 3rem; width: 3rem; opacity: 0.1; margin-bottom: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <p style="font-weight: 600; font-style: italic;">Pesanan belum ada</p>
                </div>
            </div>

            <!-- Checkout Area -->
            <div class="sidebar-footer">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--gray-400); margin-bottom: 0.5rem; text-transform: uppercase;">Pembayaran</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <button class="tab-btn" style="flex: 1; padding: 0.5rem;" :class="{ 'active': paymentMethod === 'cash' }" @click="paymentMethod = 'cash'">Tunai</button>
                        <button class="tab-btn" style="flex: 1; padding: 0.5rem;" :class="{ 'active': paymentMethod === 'qris' }" @click="paymentMethod = 'qris'">QRIS</button>
                    </div>
                </div>

                <div class="total-row">
                    <span>TOTAL</span>
                    <span style="color: var(--primary);" x-text="'Rp ' + formatNumber(total)"></span>
                </div>

                <button class="btn-checkout" @click="checkout" :disabled="isProcessing">
                    <span x-show="!isProcessing">BAYAR SEKARANG</span>
                    <span x-show="isProcessing">DIPROSES...</span>
                </button>
            </div>
        </aside>
    </div>

    <div id="toast-container"></div>

    <script>
        function posSystem() {
            return {
                category: 'package',
                packages: [],
                products: [],
                cart: {},
                member: null,
                scanCode: '',
                paymentMethod: 'cash',
                isProcessing: false,

                async init() {
                    try {
                        const [resPkg, resPrd] = await Promise.all([
                            axios.get('/api/gym/packages'),
                            axios.get('/api/gym/products')
                        ]);
                        this.packages = resPkg.data;
                        this.products = resPrd.data;
                    } catch (e) {
                        this.toast('Gagal memuat data master', 'error');
                    }
                },

                formatNumber(val) {
                    return new Intl.NumberFormat('id-ID').format(val);
                },

                addToCart(type, item) {
                    const key = type + '_' + item.id;
                    if (this.cart[key]) {
                        this.cart[key].quantity++;
                    } else {
                        this.cart[key] = {
                            id: item.id,
                            type: type,
                            name: item.name,
                            price: item.price,
                            quantity: 1
                        };
                    }
                },

                updateQty(key, delta) {
                    if (this.cart[key].quantity + delta <= 0) {
                        delete this.cart[key];
                    } else {
                        this.cart[key].quantity += delta;
                    }
                },

                get total() {
                    return Object.values(this.cart).reduce((sum, item) => sum + (item.price * item.quantity), 0);
                },

                async scanMember() {
                    if (!this.scanCode) return;
                    try {
                        const res = await axios.get('/api/gym/members/scan/' + this.scanCode);
                        this.member = res.data.member;
                        this.toast('Member ' + this.member.name + ' ditemukan!', 'success');
                        this.scanCode = '';
                    } catch (e) {
                        this.toast('Member tidak ditemukan', 'error');
                        this.member = null;
                        this.scanCode = '';
                    }
                },

                async checkout() {
                    const cartArr = Object.values(this.cart);
                    if (cartArr.length === 0) {
                        this.toast('Keranjang masih kosong', 'warning');
                        return;
                    }

                    if (this.isProcessing) return;
                    this.isProcessing = true;

                    try {
                        const res = await axios.post('/api/gym/transactions', {
                            member_id: this.member ? this.member.id : null,
                            cart: cartArr,
                            payment_method: this.paymentMethod,
                            total: this.total
                        });

                        this.toast('Transaksi Berhasil!', 'success');
                        this.cart = {};
                        this.member = null;
                        
                        // Refresh products to get updated stock
                        const resPrd = await axios.get('/api/gym/products');
                        this.products = resPrd.data;

                    } catch (e) {
                        this.toast('Gagal memproses transaksi', 'error');
                    } finally {
                        this.isProcessing = false;
                    }
                },

                toast(msg, type = 'info') {
                    const container = document.getElementById('toast-container');
                    const el = document.createElement('div');
                    el.className = 'toast';
                    el.style.borderLeft = '6px solid ' + (type === 'success' ? '#10b981' : (type === 'error' ? '#ef4444' : '#f59e0b'));
                    el.innerText = msg;
                    container.appendChild(el);
                    setTimeout(() => el.remove(), 4000);
                }
            }
        }
    </script>
</body>
</html>
