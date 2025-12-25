@extends('kasir.masterKasir')

@section('title', 'Point of Sale')

@section('content')
    <div class="row m-0 pos-container">
        <!-- LEFT SIDE: MENU GRID -->
        <div class="col-lg-8 col-md-8 p-0">
            <div class="d-flex flex-column h-100 bg-light">
                <!-- Header: Search & Categories -->
                <div class="p-3 bg-white border-bottom shadow-sm z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0 fw-bold text-primary"><i class="ti ti-coffee me-2"></i>Kopi Senja</h4>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="#" onclick="event.preventDefault(); this.closest('form').submit();"
                                class="btn btn-sm btn-outline-danger">Logout</a>
                        </form>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="ti ti-search"></i></span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Search menu..."
                            onkeyup="filterMenu()">
                    </div>

                    <ul class="nav nav-pills flex-nowrap overflow-auto pb-2" id="categoryTabs" style="white-space: nowrap;">
                        <li class="nav-item">
                            <button class="nav-link active px-4 rounded-pill category-filter" data-category="all"
                                onclick="filterCategory('all', this)">All</button>
                        </li>
                        @foreach ($categories as $category)
                            <li class="nav-item ms-2">
                                <button class="nav-link px-4 rounded-pill category-filter"
                                    data-category="{{ $category->id }}"
                                    onclick="filterCategory('{{ $category->id }}', this)">{{ $category->name }}</button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Menu Grid -->
                <div class="p-4 menu-grid flex-grow-1" id="menuContainer">
                    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-3">
                        @foreach ($menus as $menu)
                            <div class="col menu-item" data-category="{{ $menu->category_id }}"
                                data-name="{{ strtolower($menu->name) }}">
                                <div class="card h-100 shadow-sm border-0 cursor-pointer hover-scale"
                                    onclick="openMenuModal({{ json_encode($menu) }})">
                                    <div class="card-body p-3 d-flex flex-column text-center">
                                        <div class="bg-light-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                            style="width: 60px; height: 60px;">
                                            @php
                                                $catName = strtolower($menu->category->name);
                                                $icon = 'bi-cup-straw';
                                                $textClass = 'text-primary';

                                                if (
                                                    str_contains($catName, 'food') ||
                                                    str_contains($catName, 'makanan')
                                                ) {
                                                    $icon = 'bi-egg-fried'; // Atau bi-check2-circle, bi-basket
                                                } elseif (
                                                    str_contains($catName, 'snack') ||
                                                    str_contains($catName, 'cemilan')
                                                ) {
                                                    $icon = 'bi-cookie';
                                                } elseif (
                                                    str_contains($catName, 'coffee') ||
                                                    str_contains($catName, 'kopi')
                                                ) {
                                                    $icon = 'bi-cup-straw';
                                                } elseif (str_contains($catName, 'non-coffee')) {
                                                    $icon = 'bi-cup-straw';
                                                }
                                            @endphp
                                            <i class="bi {{ $icon }} fs-3 {{ $textClass }}"></i>
                                        </div>
                                        <h6 class="fw-semibold mb-1 text-truncate" title="{{ $menu->name }}">
                                            {{ $menu->name }}</h6>
                                        <p class="text-muted small mb-0">{{ $menu->category->name }}</p>
                                        <h6 class="fw-bold mt-auto text-primary">Rp
                                            {{ number_format($menu->base_price, 0, ',', '.') }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: CART -->
        <div class="col-lg-4 col-md-4 p-0">
            <div class="cart-panel h-100 d-flex flex-column bg-white border-start">
                <div class="p-3 border-bottom shadow-sm">
                    <h5 class="fw-bold mb-0 text-dark"><i class="ti ti-shopping-cart me-2"></i>Current Order</h5>
                </div>

                <!-- Cart Items List -->
                <div class="cart-items flex-grow-1 p-3 overflow-auto" id="cartItemsContainer">
                    <div class="text-center text-muted mt-5">
                        <i class="ti ti-shopping-cart-off fs-8 d-block mb-3"></i>
                        <p>Cart is empty</p>
                    </div>
                </div>

                <!-- Cart Summary & Checkout -->
                <div class="cart-summary p-3 bg-light border-top">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="cartSubtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Tax ({{ $taxPercent }}%)</span>
                        <span class="fw-bold" id="cartTax">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 pt-3 border-top">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold text-primary" id="cartTotal">Rp 0</h5>
                    </div>
                    <button class="btn btn-primary w-100 py-2 fs-4 fw-semibold rounded-pill" onclick="openPaymentModal()"
                        id="btnCheckout" disabled>
                        Charge Rp 0
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Menu Options -->
    <div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalMenuName">Menu Name</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="text-muted mb-4" id="modalBasePrice">Rp 0</p>

                    <!-- Variants Section -->
                    <div id="variantsSection" class="mb-4 d-none">
                        <h6 class="fw-semibold mb-2">Select Variant</h6>
                        <div id="variantOptions" class="d-flex flex-wrap gap-2"></div>
                    </div>

                    <!-- Qty -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <h6 class="fw-semibold mb-0">Quantity</h6>
                        <div class="input-group w-auto">
                            <button class="btn btn-outline-secondary btn-sm" onclick="adjustModalQty(-1)"><i
                                    class="ti ti-minus"></i></button>
                            <input type="number" class="form-control form-control-sm text-center" id="modalQty"
                                value="1" style="width: 50px;" readonly>
                            <button class="btn btn-outline-secondary btn-sm" onclick="adjustModalQty(1)"><i
                                    class="ti ti-plus"></i></button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0 border-top-0">
                    <button type="button" class="btn btn-primary w-100 rounded-pill py-2" onclick="addToCart()">
                        Add to Cart - <span id="modalTotalBtn">Rp 0</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Payment -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-1" id="paymentTotalDisplay">Rp 0</h3>
                        <p class="text-muted">Total Amount Due</p>
                    </div>

                    <h6 class="fw-semibold mb-2">Payment Method</h6>
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="payment_method" id="payCash" value="CASH"
                                checked onchange="togglePaymentInputs()">
                            <label class="btn btn-outline-primary w-100 py-3" for="payCash">
                                <i class="ti ti-cash fs-6 d-block mb-1"></i> Cash
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="payment_method" id="payQris" value="QRIS"
                                onchange="togglePaymentInputs()">
                            <label class="btn btn-outline-primary w-100 py-3" for="payQris">
                                <i class="ti ti-qrcode fs-6 d-block mb-1"></i> QRIS
                            </label>
                        </div>
                    </div>

                    <div id="cashInputSection">
                        <label class="form-label">Cash Received</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control form-control-lg" id="cashReceived" placeholder="0"
                                onkeyup="calculateChange()">
                        </div>
                        <div class="d-flex justify-content-between p-2 bg-light rounded bg-opacity-50">
                            <span class="fw-semibold">Change</span>
                            <span class="fw-bold text-success" id="changeDisplay">Rp 0</span>
                        </div>
                    </div>

                    <div id="qrisSection" class="d-none text-center p-3 bg-light rounded">
                        <p class="mb-0 text-muted">Scan QRIS on the device/display.</p>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary w-100 py-2 rounded-pill" onclick="processPayment()"
                        id="btnConfirmPay" disabled>
                        Confirm Payment
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // --- Data ---
            const taxPercent = {{ $taxPercent }};
            let cart = [];
            let currentMenu = null;
            let currentModalQty = 1;
            let currentVariants = [];

            // --- References ---
            const menuModal = new bootstrap.Modal(document.getElementById('menuModal'));
            const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));

            // --- Filter & Search ---
            function filterCategory(catId, btn) {
                // Active State
                document.querySelectorAll('.category-filter').forEach(el => el.classList.remove('active', 'btn-primary'));
                document.querySelectorAll('.category-filter').forEach(el => el.classList.add('btn-light'));
                btn.classList.add('active');
                btn.classList.remove('btn-light');

                // Filter Logic
                const items = document.querySelectorAll('.menu-item');
                items.forEach(item => {
                    if (catId === 'all' || item.dataset.category === catId) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });
            }

            function filterMenu() {
                const query = document.getElementById('searchInput').value.toLowerCase();
                const items = document.querySelectorAll('.menu-item');
                items.forEach(item => {
                    const name = item.dataset.name;
                    if (name.includes(query)) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });
            }

            // --- Modal Logic ---
            function openMenuModal(menu) {
                currentMenu = menu;
                currentModalQty = 1;
                document.getElementById('modalMenuName').innerText = menu.name;
                document.getElementById('modalBasePrice').innerText = formatRupiah(menu.base_price);
                document.getElementById('modalQty').value = 1;

                // Variants
                const variantContainer = document.getElementById('variantsSection');
                const variantOptions = document.getElementById('variantOptions');
                variantOptions.innerHTML = '';
                currentVariants = menu.variants || [];

                if (currentVariants.length > 0) {
                    variantContainer.classList.remove('d-none');
                    currentVariants.forEach((v, index) => {
                        const checked = index === 0 ? 'checked' : '';
                        const sign = v.price_delta >= 0 ? '+' : '';
                        const priceTxt = v.price_delta != 0 ? `(${sign}Rp ${formatNumber(v.price_delta)})` : '';

                        const html = `
                    <input type="radio" class="btn-check variant-radio" name="variant" id="v_${v.id}" value="${v.id}" data-price="${v.price_delta}" data-name="${v.name}" ${checked} onchange="calculateModalTotal()">
                    <label class="btn btn-outline-secondary" for="v_${v.id}">${v.name} ${priceTxt}</label>
                `;
                        variantOptions.innerHTML += html;
                    });
                } else {
                    variantContainer.classList.add('d-none');
                }

                calculateModalTotal();
                menuModal.show();
            }

            function adjustModalQty(delta) {
                let newQty = currentModalQty + delta;
                if (newQty < 1) newQty = 1;
                currentModalQty = newQty;
                document.getElementById('modalQty').value = newQty;
                calculateModalTotal();
            }

            function calculateModalTotal() {
                if (!currentMenu) return;
                let price = parseFloat(currentMenu.base_price);

                // Variant
                if (currentVariants.length > 0) {
                    const selectedVariant = document.querySelector('input[name="variant"]:checked');
                    if (selectedVariant) {
                        price += parseFloat(selectedVariant.dataset.price);
                    }
                }

                let total = price * currentModalQty;
                document.getElementById('modalTotalBtn').innerText = formatRupiah(total);
                return total;
            }

            // --- Cart Logic ---
            function addToCart() {
                let basePrice = parseFloat(currentMenu.base_price);
                let variantId = null;
                let variantName = '';
                let variantPrice = 0;

                // Get Variant
                if (currentVariants.length > 0) {
                    const selectedVariant = document.querySelector('input[name="variant"]:checked');
                    if (selectedVariant) {
                        variantId = selectedVariant.value;
                        variantName = selectedVariant.dataset.name;
                        variantPrice = parseFloat(selectedVariant.dataset.price);
                    }
                }

                const unitPrice = basePrice + variantPrice;

                // Check exact duplicate in cart (same item, same variant)
                // Simplified: push new item, but can be improved to merge qty
                const cartItem = {
                    id: Date.now(), // temp unique id
                    menu_id: currentMenu.id,
                    menu_name: currentMenu.name,
                    base_price: basePrice,
                    variant_id: variantId,
                    variant_name: variantName,
                    qty: currentModalQty,
                    unit_price: unitPrice,
                    line_total: unitPrice * currentModalQty
                };

                cart.push(cartItem);
                renderCart();
                menuModal.hide();
            }

            function removeFromCart(id) {
                cart = cart.filter(item => item.id !== id);
                renderCart();
            }

            function renderCart() {
                const container = document.getElementById('cartItemsContainer');
                container.innerHTML = '';

                if (cart.length === 0) {
                    container.innerHTML = `
                <div class="text-center text-muted mt-5">
                    <i class="ti ti-shopping-cart-off fs-8 d-block mb-3"></i>
                    <p>Cart is empty</p>
                </div>
            `;
                    document.getElementById('btnCheckout').disabled = true;
                    updateSummary(0);
                    return;
                }

                document.getElementById('btnCheckout').disabled = false;
                let subtotal = 0;

                cart.forEach(item => {
                    subtotal += item.line_total;

                    let variantsHtml = item.variant_name ?
                        `<small class="d-block text-muted">Variant: ${item.variant_name}</small>` : '';

                    const html = `
                <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-2">
                    <div class="flex-grow-1">
                        <h6 class="fw-semibold mb-0">${item.menu_name}</h6>
                        ${variantsHtml}
                        <div class="mt-1 text-primary fw-bold">Rp ${formatNumber(item.unit_price)} x ${item.qty}</div>
                    </div>
                    <div class="text-end ms-2">
                        <h6 class="fw-bold mb-2">Rp ${formatNumber(item.line_total)}</h6>
                        <button class="btn btn-sm btn-light text-danger p-1" onclick="removeFromCart(${item.id})"><i class="ti ti-trash"></i></button>
                    </div>
                </div>
            `;
                    container.innerHTML += html;
                });

                updateSummary(subtotal);
            }

            function updateSummary(subtotal) {
                const tax = subtotal * (taxPercent / 100);
                const total = subtotal + tax;

                document.getElementById('cartSubtotal').innerText = formatRupiah(subtotal);
                document.getElementById('cartTax').innerText = formatRupiah(tax);
                document.getElementById('cartTotal').innerText = formatRupiah(total);
                document.getElementById('btnCheckout').innerHTML = `Charge ${formatRupiah(total)}`;

                // Payment Modal Update
                document.getElementById('paymentTotalDisplay').innerText = formatRupiah(total);
            }

            // --- Payment Logic ---
            function openPaymentModal() {
                if (cart.length === 0) return;
                document.getElementById('cashReceived').value = '';
                document.getElementById('changeDisplay').innerText = 'Rp 0';
                document.getElementById('payCash').checked = true;
                togglePaymentInputs();
                paymentModal.show();
            }

            function togglePaymentInputs() {
                const method = document.querySelector('input[name="payment_method"]:checked').value;
                const cashSec = document.getElementById('cashInputSection');
                const qrisSec = document.getElementById('qrisSection');
                const btn = document.getElementById('btnConfirmPay');

                if (method === 'CASH') {
                    cashSec.classList.remove('d-none');
                    qrisSec.classList.add('d-none');
                    btn.disabled = true; // wait for input
                    calculateChange();
                } else {
                    cashSec.classList.add('d-none');
                    qrisSec.classList.remove('d-none');
                    btn.disabled = false;
                }
            }

            function calculateChange() {
                const total = getCartTotal();
                const received = parseFloat(document.getElementById('cashReceived').value) || 0;
                const change = received - total;

                const changeDisplay = document.getElementById('changeDisplay');
                const btn = document.getElementById('btnConfirmPay');

                if (change >= 0) {
                    changeDisplay.innerText = formatRupiah(change);
                    changeDisplay.classList.remove('text-danger');
                    changeDisplay.classList.add('text-success');
                    btn.disabled = false;
                } else {
                    changeDisplay.innerText = formatRupiah(change);
                    changeDisplay.classList.add('text-danger');
                    changeDisplay.classList.remove('text-success');
                    btn.disabled = true;
                }
            }

            function getCartTotal() {
                let subtotal = 0;
                cart.forEach(item => subtotal += item.line_total);
                return subtotal + (subtotal * (taxPercent / 100));
            }

            function processPayment() {
                const method = document.querySelector('input[name="payment_method"]:checked').value;
                const received = parseFloat(document.getElementById('cashReceived').value) || 0;
                const total = getCartTotal();

                // Prepare Payload
                const payload = {
                    payment_method: method,
                    cash_received: method === 'CASH' ? received : null,
                    items: cart.map(item => ({
                        menu_id: item.menu_id,
                        variant_name: item.variant_name, // Simplified: sending string snapshot
                        qty: item.qty
                    })),
                    _token: '{{ csrf_token() }}'
                };

                // Disable button
                const btn = document.getElementById('btnConfirmPay');
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Processing...`;

                // AJAX Request
                fetch('{{ route('pos.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Success
                            paymentModal.hide();
                            alert('Order Successful! Invoice: ' + data.invoice_no);

                            // Clear Cart
                            cart = [];
                            renderCart();

                            // Print Receipt (Redirect or Open Window)
                            window.open(data.receipt_url, '_blank');
                        } else {
                            alert('Error: ' + data.message);
                            btn.disabled = false;
                            btn.innerHTML = originalText;
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Something went wrong!');
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    });
            }

            // --- Helpers ---
            function formatNumber(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            }

            function formatRupiah(num) {
                return 'Rp ' + formatNumber(num);
            }
        </script>
    @endpush
