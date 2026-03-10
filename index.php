<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator HPP & Proyeksi Laba</title>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Tailwind slate-50 */
        }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50/50 via-white to-blue-50/50 min-h-screen text-slate-800 antialiased p-4 sm:p-6 lg:p-8">

    <?php
        // PHP Block to demonstrate PHP presence as requested.
        // Data could optionally be loaded from a database or session here.
        // $initialMaterials = [
        //     ['id' => 1, 'name' => 'Contoh Bahan Terigu', 'quantity' => 0.5, 'price' => 12000],
        //     ['id' => 2, 'name' => 'Kemasan Plastik', 'quantity' => 1, 'price' => 500]
        // ];
        $initialMaterials = [];
    ?>

    <!-- Main App Container -->
    <div x-data="hppCalculator(<?= htmlspecialchars(json_encode($initialMaterials)) ?>)" class="max-w-5xl mx-auto space-y-8">
        
        <!-- Header area -->
        <div class="text-center space-y-3">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-900 drop-shadow-sm">
                Kalkulator <span class="text-indigo-600">HPP</span>
            </h1>
            <p class="text-slate-500 max-w-xl mx-auto text-sm md:text-base">
                Platform pintar untuk menghitung Harga Pokok Penjualan (HPP), menentukan saran harga jual, dan memproyeksikan laba bisnis Anda secara instan.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left & Middle Column: Main Inputs -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Raw Materials Box -->
                <div class="bg-white/70 backdrop-blur-xl shadow-2xl shadow-indigo-100/50 rounded-2xl p-6 md:p-8 border border-white relative overflow-hidden">
                    <!-- Decor element -->
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-full -z-10"></div>
                    
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <div>
                            <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                                <span class="bg-indigo-100 text-indigo-600 p-2 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                </span>
                                Rincian Biaya Bahan Baku
                            </h2>
                            <p class="text-xs text-slate-500 mt-1 pl-11">Masukan seluruh detail komponen bahan per 1 unit produk.</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-slate-600 text-sm font-semibold">Rincian Bahan Baku</span>
                            <button
                                @click="openModal()"
                                class="flex items-center gap-1 text-indigo-600 text-xs font-bold bg-indigo-50 px-2 py-1 rounded-lg hover:bg-indigo-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                TAMBAH BAHAN
                            </button>
                        </div>
                        
                        <div class="space-y-3">
                            <!-- Empty State -->
                            <div x-show="materials.length === 0" x-cloak class="p-6 text-center text-sm text-slate-400 border border-dashed border-slate-200 rounded-xl">
                                <p>Belum ada bahan baku ditambahkan.</p>
                            </div>
                            
                            <!-- Dynamic Rows -->
                            <template x-for="(item, index) in materials" :key="item.id">
                                <div class="p-3 rounded-lg border border-slate-100 bg-slate-50 space-y-3">
                                    <div class="flex justify-between items-center">
                                        <input
                                            class="bg-transparent border-none p-0 text-slate-900 text-sm font-bold focus:ring-0 w-2/3 pointer-events-none"
                                            type="text" x-model="item.name" readonly />
                                        <button @click="removeMaterial(item.id)" class="text-slate-400 hover:text-red-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="flex flex-col gap-1">
                                            <span class="text-[10px] text-slate-500 font-bold uppercase">Jumlah</span>
                                            <input
                                                class="w-full rounded-md border border-slate-200 bg-white text-xs p-2 h-8 outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 pointer-events-none text-slate-700"
                                                type="text" x-model="item.quantity" readonly />
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <span class="text-[10px] text-slate-500 font-bold uppercase">Harga</span>
                                            <input
                                                class="w-full rounded-md border border-slate-200 bg-white text-xs p-2 h-8 outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 pointer-events-none text-slate-700"
                                                type="text" :value="formatCurrency(item.price)" readonly />
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <span class="text-[10px] text-slate-500 font-bold uppercase">Subtotal</span>
                                            <div
                                                class="h-8 flex items-center text-xs font-bold text-slate-700 bg-slate-100/50 px-2 rounded-md">
                                                <span x-text="formatCurrency(item.quantity * item.price)"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <div class="flex justify-between items-center px-1 pt-2 border-t border-slate-100 mt-2">
                                <span class="text-slate-500 text-xs font-bold uppercase">Total Biaya Bahan</span>
                                <span class="text-indigo-600 text-lg font-black" x-text="formatCurrency(totalMaterialCost)"></span>
                            </div>
                        </div>
                    </div>
                    
                    <label class="flex flex-col gap-2 mt-4">
                        <span class="text-slate-600 text-sm font-medium">Biaya Tenaga Kerja</span>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-medium">Rp</span>
                            <input
                                class="form-input flex w-full rounded-lg text-slate-900 border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 h-10 pl-12 pr-4 text-sm font-medium outline-none transition-colors"
                                placeholder="0" type="number" x-model.number="laborCost" />
                        </div>
                    </label>
                    <label class="flex flex-col gap-2 mt-4">
                        <span class="text-slate-600 text-sm font-medium">Biaya Overhead</span>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-medium">Rp</span>
                            <input
                                class="form-input flex w-full rounded-lg text-slate-900 border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 h-10 pl-12 pr-4 text-sm font-medium outline-none transition-colors"
                                placeholder="0" type="number" x-model.number="overheadCost" />
                        </div>
                    </label>
                    
                    <div class="pt-4 border-t border-slate-100 mt-4">
                        <div class="flex justify-between items-center bg-indigo-50/50 p-4 rounded-xl">
                            <span class="font-semibold text-slate-600">Total HPP per Unit</span>
                            <span class="text-xl font-black text-indigo-600 drop-shadow-sm" x-text="formatCurrency(totalHpp)"></span>
                        </div>
                    </div>
                </div>

                <!-- Settings/Projections Box -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-white/70 backdrop-blur-xl shadow-xl shadow-slate-200/40 rounded-2xl p-6 border border-white hover:border-indigo-100 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-sm font-bold text-slate-700">Margin Keuntungan</label>
                            <span class="text-xs bg-emerald-100 text-emerald-600 px-2 py-1 rounded-full font-medium">Target Laba</span>
                        </div>
                        <div class="relative group">
                            <input type="number" x-model="profitMargin" class="w-full pl-6 pr-12 py-3 bg-white border-2 border-slate-100 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition-all text-slate-800 font-bold text-lg shadow-sm group-hover:border-slate-300" placeholder="0">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-slate-400 font-bold text-lg">%</span>
                            </div>
                        </div>
                        <p class="text-xs text-slate-400 mt-2 font-medium">Persentase laba dari modal awal HPP.</p>
                    </div>

                    <div class="bg-white/70 backdrop-blur-xl shadow-xl shadow-slate-200/40 rounded-2xl p-6 border border-white hover:border-indigo-100 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-sm font-bold text-slate-700">Target Penjualan</label>
                            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full font-medium">Estimasi</span>
                        </div>
                        <div class="relative group">
                            <input type="number" x-model="salesTarget" class="w-full pl-6 pr-16 py-3 bg-white border-2 border-slate-100 rounded-xl focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 outline-none transition-all text-slate-800 font-bold text-lg shadow-sm group-hover:border-slate-300" placeholder="0">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-slate-400 font-bold text-sm">Unit</span>
                            </div>
                        </div>
                        <p class="text-xs text-slate-400 mt-2 font-medium">Jumlah produk yang diharapkan terjual.</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Results/Summary Panel -->
            <div class="space-y-6">
                
                <!-- Main KPI Card -->
                <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl p-6 text-white shadow-2xl shadow-indigo-400/50 relative overflow-hidden ring-1 ring-white/20">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full blur-3xl -mr-10 -mt-10"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-indigo-400/30 rounded-full blur-2xl -ml-10 -mb-10"></div>
                    
                    <div class="relative">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-indigo-100 font-semibold text-sm">Saran Harga Jual</h3>
                            <div class="bg-white/20 backdrop-blur-md p-1.5 rounded-lg text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="text-3xl sm:text-4xl font-black tracking-tight mb-1" x-text="formatCurrency(suggestedPrice)"></div>
                        <p class="text-indigo-200 text-xs font-medium">Harga final per unit (HPP + Margin)</p>
                    </div>
                </div>

                <!-- Secondary Stats Card -->
                <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-6 border border-white shadow-2xl shadow-slate-200/50 relative">
                    
                    <div class="space-y-5">
                        <div class="group">
                            <h3 class="text-slate-400 font-semibold mb-1 text-xs uppercase tracking-wider">Total HPP Keseluruhan</h3>
                            <div class="text-xl font-bold tracking-tight text-rose-500 group-hover:text-rose-600 transition-colors" x-text="formatCurrency(totalHpp * salesTarget)"></div>
                            <p class="text-[10px] text-slate-400 mt-1">Modal yang harus disiapkan untuk <span x-text="salesTarget"></span> unit</p>
                        </div>

                        <div class="group">
                            <h3 class="text-slate-400 font-semibold mb-1 text-xs uppercase tracking-wider">Proyeksi Omset (Kotor)</h3>
                            <div class="text-xl font-bold tracking-tight text-slate-800 group-hover:text-slate-900 transition-colors" x-text="formatCurrency(totalRevenue)"></div>
                            <p class="text-[10px] text-slate-400 mt-1">Pendapatan sebelum dikurangi HPP</p>
                        </div>

                        <div class="h-px w-full bg-gradient-to-r from-transparent via-slate-200 to-transparent my-2"></div>

                        <div class="-mx-6 -mb-6 p-6 bg-emerald-50 rounded-b-2xl border-t border-emerald-100">
                            <h3 class="text-emerald-600 font-bold mb-1 flex items-center gap-2 text-sm uppercase tracking-wider">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                Proyeksi Laba Bersih
                            </h3>
                            <div class="text-3xl font-black tracking-tight text-emerald-600 drop-shadow-sm mt-2" x-text="formatCurrency(projectedProfit)"></div>
                            <p class="text-emerald-600/70 text-xs mt-2 font-medium">Keuntungan dari target <span x-text="salesTarget"></span> penjualan</p>
                        </div>
                    </div>
                </div>

            </div>
            
        </div>

        <div x-cloak x-show="showModal" class="fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="showModal = false"></div>

                <!-- Modal Content -->
                <div class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-slate-100 z-10">
                    
                    <div class="bg-white px-6 pt-6 pb-6">
                        <div class="flex items-center justify-center w-12 h-12 rounded-full bg-indigo-100 mb-4 text-indigo-600 mx-auto sm:mx-0">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:text-left">
                            <h3 class="text-xl leading-6 font-bold text-slate-900" id="modal-title">Tambah Formula Bahan</h3>
                            <p class="text-sm text-slate-500 mt-2">Detilkan bahan baku yang dipakai untuk membuat satu unit produk.</p>
                            
                            <!-- Helper Calculator -->
                            <div class="mt-4 p-4 bg-indigo-50/50 rounded-2xl border border-indigo-100/50">
                                <button @click="helperMode = !helperMode" class="flex items-center justify-between w-full text-indigo-600 text-xs font-bold uppercase tracking-wider outline-none">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        Bantuan Hitung Kuantitas
                                    </span>
                                    <svg :class="helperMode ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <div x-show="helperMode" x-collapse x-cloak class="pt-4 space-y-3">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Total Bahan</label>
                                            <input type="number" x-model.number="helperTotal" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-bold" placeholder="Misal: 1 (kg)">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-1">Hasil (Unit)</label>
                                            <input type="number" x-model.number="helperYield" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-bold" placeholder="Misal: 17">
                                        </div>
                                    </div>
                                    <button @click="applyHelper()" class="w-full py-2 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition-colors shadow-sm">
                                        TERAPKAN HASIL
                                    </button>
                                </div>
                            </div>

                            <div class="mt-6 space-y-5">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Bahan / Komponen</label>
                                    <input type="text" id="nameInputRef" x-ref="nameInput" x-model="newMaterial.name" @keydown.enter="$refs.qtyInput.focus()" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm text-slate-800 placeholder-slate-400 font-medium transition-colors" placeholder="Contoh: Tepung Terigu, Botol Kaca...">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Kuantitas per Unit</label>
                                        <input type="number" x-ref="qtyInput" x-model.number="newMaterial.quantity" @keydown.enter="$refs.priceInput.focus()" step="any" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm text-slate-800 placeholder-slate-400 font-medium transition-colors" placeholder="Misal: 0.5">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Harga per Satuan</label>
                                        <input type="number" x-ref="priceInput" x-model.number="newMaterial.price" @keydown.enter="addMaterial()" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm text-slate-800 placeholder-slate-400 font-medium transition-colors" placeholder="Rp 15.000">
                                    </div>
                                </div>
                                
                                <div x-show="newMaterial.quantity > 0 && newMaterial.price > 0" x-transition class="bg-indigo-50 rounded-xl p-4 text-sm mt-4 border border-indigo-100 flex justify-between items-center">
                                    <span class="text-indigo-700 font-medium">Subtotal Biaya Bahan:</span>
                                    <span class="font-black text-indigo-700 text-lg" x-text="formatCurrency((newMaterial.quantity || 0) * (newMaterial.price || 0))"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 p-4 sm:flex sm:flex-row-reverse sm:px-6">
                        <button @click="addMaterial()" type="button" class="w-full inline-flex justify-center rounded-xl border border-transparent px-5 py-2.5 bg-indigo-600 text-base font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm shadow-lg shadow-indigo-200 transition-all active:scale-95">
                            Simpan ke Tabel
                        </button>
                        <button @click="showModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 px-5 py-2.5 bg-white text-base font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-all shadow-sm">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Alpine.js Component Script -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('hppCalculator', (initialData) => ({
                materials: initialData || [],
                showModal: false,
                helperMode: false,
                helperTotal: '',
                helperYield: '',
                newMaterial: {
                    name: '',
                    quantity: '',
                    price: ''
                },
                laborCost: 0,
                overheadCost: 0,
                profitMargin: 35, // Default margin persentase
                salesTarget: 50, // Default target penjualan

                init() {
                    console.log('Alpine Calculator Initialized');
                    // Monitor keyboard for Escape key to close modal
                    this.$watch('showModal', value => {
                        if (value) {
                            document.body.style.overflow = 'hidden';
                            // Gunakan nextTick untuk memastikan elemen render sebelum di-focus
                            this.$nextTick(() => {
                                const input = document.getElementById('nameInputRef');
                                if(input) input.focus();
                            });
                        } else {
                            document.body.style.overflow = '';
                        }
                    });
                },

                openModal() {
                    this.showModal = true;
                    // Reset helper on open
                    this.helperMode = false;
                    this.helperTotal = '';
                    this.helperYield = '';
                },

                applyHelper() {
                    if(this.helperTotal > 0 && this.helperYield > 0) {
                        // Hitung dan bulatkan 3 angka di belakang koma
                        const result = this.helperTotal / this.helperYield;
                        this.newMaterial.quantity = Math.round(result * 1000) / 1000;
                        this.helperMode = false;
                    }
                },

                get totalMaterialCost() {
                    return this.materials.reduce((sum, item) => sum + ((parseFloat(item.quantity)||0) * (parseFloat(item.price)||0)), 0);
                },
                get totalHpp() {
                    let hpp = this.totalMaterialCost;
                    hpp += parseFloat(this.laborCost) || 0;
                    hpp += parseFloat(this.overheadCost) || 0;
                    return hpp;
                },
                get suggestedPrice() {
                    const marginValue = parseFloat(this.profitMargin) || 0;
                    return this.totalHpp * (1 + (marginValue / 100));
                },
                get projectedProfit() {
                    const target = parseFloat(this.salesTarget) || 0;
                    return (this.suggestedPrice - this.totalHpp) * target;
                },
                get totalRevenue() {
                    const target = parseFloat(this.salesTarget) || 0;
                    return this.suggestedPrice * target;
                },
                
                addMaterial() {
                    if(this.newMaterial.name && this.newMaterial.quantity && this.newMaterial.price) {
                        this.materials.push({
                            id: Date.now(),
                            name: this.newMaterial.name,
                            quantity: parseFloat(this.newMaterial.quantity),
                            price: parseFloat(this.newMaterial.price)
                        });
                        this.newMaterial = { name: '', quantity: '', price: '' };
                        this.showModal = false;
                    }
                },
                
                removeMaterial(id) {
                    this.materials = this.materials.filter(m => m.id !== id);
                },
                
                formatCurrency(val) {
                    if (Number.isNaN(val) || val === undefined || val === null) {
                        return 'Rp 0';
                    }
                    return new Intl.NumberFormat('id-ID', { 
                        style: 'currency', 
                        currency: 'IDR', 
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(val);
                }
            }));
        });
    </script>
</body>
</html>
