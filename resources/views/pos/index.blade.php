@extends('layouts.app')

@section('title', 'Kasir Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
    <h3 style="margin: 0; font-size: 20px;">Kasir / Penjualan Makanan</h3>
    <span class="text-muted" style="font-size: 13px;">
        Pembayaran: <strong id="paymentMethodHeader">Tunai (Cash) dan Qris</strong>
    </span>
</div>

<div class="row">

    <!-- Kolom Kiri: Card Menu -->
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <div style="display: flex; gap: 8px; width: 100%;">

                    <input type="text"
                        id="searchInput"
                        class="form-control"
                        placeholder="Cari menu makanan / minuman..."
                        oninput="filterMenu()"
                        style="flex: 1;">

                    <div class="d-flex gap-2 flex-wrap"
                        id="categoryTabs">

                        <button type="button"
                                class="btn btn-primary btn-sm category-tab active"
                                data-category="all"
                                onclick="selectCategory('all')">
                            Semua
                        </button>

                        @foreach($categories as $cat)

                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm category-tab"
                                    data-category="{{ $cat->id }}"
                                    onclick="selectCategory('{{ $cat->id }}')">
                                {{ $cat->name }}
                            </button>

                        @endforeach

                    </div>

                    <input type="hidden"
                        id="categoryFilter"
                        value="all">

                </div>
            </div>

            <div class="card-body">
            <div class="row g-3"
                id="productTableBody"
                style="max-height: 520px; overflow-y: auto; padding: 5px;">

                    @forelse($products as $prod)
                    <div class="col-4 product-row"
                        data-category="{{ $prod->category_id }}"
                        data-name="{{ strtolower($prod->name) }}">

                        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden"
                            style="cursor: pointer;"
                            onclick="addToCart({{ $prod->id }}, '{{ addslashes($prod->name) }}', {{ $prod->price }}, {{ $prod->stock }})">

                            {{-- Foto Produk --}}
                            <div class="card-img-top"
                                style="height: 170px;
                                        background: #f8f9fa;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        overflow: hidden;">

                                @if($prod->image)
                                    <img src="{{ asset('storage/' . $prod->image) }}"
                                        alt="{{ $prod->name }}"
                                        style="width: 100%;
                                                height: 100%;
                                                object-fit: cover;">
                                @else
                                    <span class="text-muted" style="font-size: 13px;">
                                        Tidak ada foto
                                    </span>
                                @endif

                            </div>

                            {{-- Isi Card --}}
                            <div class="card-body p-3">

                                <h6 class="fw-bold mb-1"
                                    style="font-size: 15px;">
                                    {{ $prod->name }}
                                </h6>

                                <small class="text-muted d-block mb-2">
                                    {{ $prod->category->name ?? '-' }}
                                </small>

                                <div class="text-primary fw-bold"
                                    style="font-size: 16px;">
                                    {{ $prod->formatted_price }}
                                </div>

                                <div class="mt-1 mb-3"
                                    style="font-size: 12px;">

                                    @if($prod->stock <= 0)

                                        <span class="text-danger fw-bold">
                                            Stok habis
                                        </span>

                                    @elseif($prod->stock <= 5)

                                        <span class="text-warning fw-bold">
                                            Stok: {{ $prod->stock }}
                                        </span>

                                    @else

                                        <span class="text-success">
                                            Stok: {{ $prod->stock }}
                                        </span>

                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>

                    @empty

                        <div class="col-12 text-center py-4 text-muted">
                            Belum ada menu makanan aktif.
                        </div>

                    @endforelse

                </div>
            </div>
        </div>
    </div>


    <!-- Kolom Kanan: Keranjang & Form Pembayaran -->
    <div class="col-4">

        <div class="card">

            <div class="card-header">
                <span>Keranjang Pesanan</span>

                <button type="button"
                        class="btn btn-sm btn-outline-danger"
                        onclick="clearCart()">
                    Reset
                </button>
            </div>


            <!-- Tabel Pesanan -->
            <div class="table-responsive"
                 style="max-height: 220px; overflow-y: auto;">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-center" style="width: 80px;">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th style="width: 30px;"></th>
                        </tr>
                    </thead>

                    <tbody id="cartItemsList">

                        <tr>
                            <td colspan="4"
                                class="text-center py-3 text-muted">
                                Belum ada menu dipilih.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- Form Pembayaran -->
            <div class="card-body bg-light border-top">
            <div class="form-group mb-3">
                <label class="form-label fw-bold">
                    Metode Pembayaran
                </label>

                <select id="payment_method"
                        class="form-select"
                        onchange="changePaymentMethod()">

                    <option value="cash">Tunai (Cash)</option>
                    <option value="qris">QRIS</option>

                </select>
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-bold">
                    Voucher Diskon
                </label>

                <select id="voucher" class="form-select" onchange="renderCart()">
                    <option value="0">-- Tidak menggunakan voucher --</option>
                    <option value="10">Voucher 10%</option>
                    <option value="20">Voucher 20%</option>
                    <option value="5000">Voucher Potongan Rp5.000</option>
                </select>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>
                    Diskon:
                </span>

                <span class="text-danger fw-bold" id="discountText">
                    Rp 0
                </span>
            </div> 

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold">
                        Total Belanja:
                    </span>

                    <span class="text-primary fw-bold"
                          style="font-size: 20px;"
                          id="cartTotalText">
                        Rp 0
                    </span>
                </div>


                <div class="form-group">

                    <label class="form-label">
                        Uang Diterima (Rp):
                    </label>

                    <input type="number"
                           id="paid_amount"
                           class="form-control"
                           placeholder="Masukkan jumlah uang"
                           min="0"
                           oninput="calculateChange()">

                    <div style="display: flex; gap: 4px; margin-top: 5px;">

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                style="flex: 1;"
                                onclick="setExactAmount()">
                            Uang Pas
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                style="flex: 1;"
                                onclick="addCash(20000)">
                            +20rb
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                style="flex: 1;"
                                onclick="addCash(50000)">
                            +50rb
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary"
                                style="flex: 1;"
                                onclick="addCash(100000)">
                            +100rb
                        </button>

                    </div>
                </div>


                <div class="d-flex justify-content-between align-items-center p-2 border mb-3"
                     style="background: #ffffff;">

                    <span class="fw-bold">
                        Kembalian:
                    </span>

                    <span class="text-success fw-bold"
                          style="font-size: 18px;"
                          id="changeAmountDisplay">
                        Rp 0    
                    </span>

                </div>

                <div id="qrisPaymentBox"
                    class="border rounded p-3 mb-3 text-center"
                    style="display: none; background: #ffffff;">

                    <div class="fw-bold mb-2">
                        Pembayaran QRIS
                    </div>

                    <div style="width: 180px;
                                height: 180px;
                                margin: 0 auto;
                                background: #f1f1f1;
                                border: 2px dashed #999;
                                display: flex;
                                align-items: center;
                                justify-content: center;">

                        <span class="text-muted">
                            QRIS
                        </span>

                    </div>

                    <div class="mt-2 text-muted" style="font-size: 12px;">
                        Silakan scan QRIS untuk melakukan pembayaran.
                    </div>

                </div>

                <div class="form-group">
                    <label for="table_number">
                        Nomor Meja
                    </label>

                    <input type="text"
                           id="table_number"
                           class="form-control"
                           placeholder="Contoh: Meja 02">
                </div>


                <div class="form-group">
                    <label for="trx_note">
                        Catatan Pesanan
                    </label>

                    <input type="text"
                           id="trx_note"
                           class="form-control"
                           placeholder="Catatan pesanan (opsional)">
                </div>


                <button type="button"
                        class="btn btn-success w-100 fw-bold btn-lg"
                        id="btnSubmitTransaction"
                        onclick="submitTransaction()"
                        disabled>

                    <span id="btnSubmitText">
                        Simpan Transaksi & Cetak Struk
                    </span>

                    <span id="btnSubmitSpinner"
                          class="d-none">
                        Memproses...
                    </span>

                </button>

            </div>

        </div>

    </div>

</div>
@push('scripts')
<script>
    let cart = [];

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function selectCategory(category) {
    document.getElementById('categoryFilter').value = category;

    document.querySelectorAll('.category-tab').forEach(tab => {

        if (tab.dataset.category === category) {
            tab.classList.remove('btn-outline-secondary');
            tab.classList.add('btn-primary');
        } else {
            tab.classList.remove('btn-primary');
            tab.classList.add('btn-outline-secondary');
        }

    });

    filterMenu();
}

    function filterMenu() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const selectedCat = document.getElementById('categoryFilter').value;
        const rows = document.querySelectorAll('.product-row');

        rows.forEach(row => {
            const cat = row.getAttribute('data-category');
            const name = row.getAttribute('data-name');

            const matchCat = (selectedCat === 'all' || cat === selectedCat);
            const matchName = name.includes(query);

            if (matchCat && matchName) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function addToCart(id, name, price, stock) {
        if (stock <= 0) {
            alert('Stok menu ini habis!');
            return;
        }

        const existing = cart.find(item => item.id === id);
        if (existing) {
            if (existing.qty >= stock) {
                alert('Stok maksimal hanya ' + stock);
                return;
            }
            existing.qty += 1;
        } else {
            cart.push({ id, name, price, qty: 1, stock });
        }

        renderCart();
    }

    function updateQty(id, change) {
        const item = cart.find(i => i.id === id);
        if (!item) return;

        const newQty = item.qty + change;
        if (newQty > item.stock) {
            alert('Stok maksimal hanya ' + item.stock);
            return;
        }

        if (newQty <= 0) {
            removeFromCart(id);
        } else {
            item.qty = newQty;
            renderCart();
        }
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        cart = [];
        document.getElementById('paid_amount').value = '';
        renderCart();
    }

    function getCartTotal() {
        return cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    }

    function getDiscountAmount() {
        const subtotal = getCartTotal();
        const voucher = parseFloat(document.getElementById('voucher').value) || 0;

        if (voucher === 10 || voucher === 20) {
            return subtotal * (voucher / 100);
        }

        if (voucher === 5000) {
            return Math.min(5000, subtotal);
        }

        return 0;
    }

    function getFinalTotal() {
        const subtotal = getCartTotal();
        const discount = getDiscountAmount();

        return subtotal - discount;
    }
    

    function renderCart() {
        const tbody = document.getElementById('cartItemsList');
        const totalText = document.getElementById('cartTotalText');
        const submitBtn = document.getElementById('btnSubmitTransaction');

        if (cart.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-3 text-muted">
                        Belum ada menu dipilih.
                    </td>
                </tr>
            `;
            totalText.innerText = 'Rp 0';
            submitBtn.disabled = true;
            calculateChange();
            return;
        }

        let html = '';
        cart.forEach(item => {
            const subtotal = item.price * item.qty;
            html += `
                <tr>
                    <td>
                        <strong>${item.name}</strong><br>
                        <small class="text-muted">${formatRupiah(item.price)}</small>
                    </td>
                    <td class="text-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="updateQty(${item.id}, -1)">-</button>
                            <span class="btn btn-sm" style="background: #ffffff; cursor: default;">${item.qty}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="updateQty(${item.id}, 1)">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-bold">${formatRupiah(subtotal)}</td>
                    <td class="text-center">
                        <button type="button" style="background: none; border: none; color: #dc3545; font-size: 16px; cursor: pointer;" onclick="removeFromCart(${item.id})">
                            &times;
                        </button>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

        const subtotal = getCartTotal();
        const discount = getDiscountAmount();
        const finalTotal = getFinalTotal();

        totalText.innerText = formatRupiah(finalTotal);

        const discountText = document.getElementById('discountText');

        if (discountText) {
            discountText.innerText = formatRupiah(discount);
        }

        calculateChange();
    }

    function setExactAmount() {
    document.getElementById('paid_amount').value = getFinalTotal();
    calculateChange();
    }

    function addCash(amount) {
        const input = document.getElementById('paid_amount');
        const current = parseInt(input.value) || 0;
        input.value = current + amount;
        calculateChange();
    }

    function calculateChange() {
        const total =  getFinalTotal();
        const paid = parseFloat(document.getElementById('paid_amount').value) || 0;
        const change = paid - total;
        const changeDisplay = document.getElementById('changeAmountDisplay');
        const submitBtn = document.getElementById('btnSubmitTransaction');

        if (cart.length === 0) {
            changeDisplay.innerText = 'Rp 0';
            changeDisplay.className = 'fw-bold text-muted';
            submitBtn.disabled = true;
            return;
        }

        if (paid >= total && total > 0) {
            changeDisplay.innerText = formatRupiah(change);
            changeDisplay.className = 'fw-bold text-success';
            submitBtn.disabled = false;
        } else {
            changeDisplay.innerText = 'Uang Kurang';
            changeDisplay.className = 'fw-bold text-danger';
            submitBtn.disabled = true;
        }
    }

    function submitTransaction() {
        if (cart.length === 0) return;
        const total = getFinalTotal();
        const paid = parseFloat(document.getElementById('paid_amount').value) || 0;
        const note = document.getElementById('trx_note').value;
        const tableNumber = document.getElementById('table_number').value;

        if (paid < total) {
            alert('Uang yang dibayarkan kurang dari total belanja!');
            return;
        }

        const submitBtn = document.getElementById('btnSubmitTransaction');
        const submitText = document.getElementById('btnSubmitText');
        const submitSpinner = document.getElementById('btnSubmitSpinner');

        submitBtn.disabled = true;
        submitText.classList.add('d-none');
        submitSpinner.classList.remove('d-none');

        const payload = {
            items: cart.map(item => ({ id: item.id, qty: item.qty })),
            payment_method: document.getElementById('payment_method').value,
            paid_amount: paid,
            voucher: document.getElementById('voucher').value,
            discount_amount: getDiscountAmount(),
            table_number: tableNumber,
            note: note,
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        fetch("{{ route('transactions.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': payload._token
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                window.location.href = body.redirect_url;
            } else {
                alert('Gagal: ' + (body.message || 'Terjadi kesalahan sistem.'));
                submitBtn.disabled = false;
                submitText.classList.remove('d-none');
                submitSpinner.classList.add('d-none');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan jaringan atau server.');
            submitBtn.disabled = false;
            submitText.classList.remove('d-none');
            submitSpinner.classList.add('d-none');
        });
    }
</script>
@endpush
@endsection
