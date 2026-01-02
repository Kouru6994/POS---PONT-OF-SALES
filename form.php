<?php
include 'functions.php';
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Penjualan</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="img/kopi.png">
    <style>
        :root {
            --bs-primary-rgb: 13, 110, 253;
            --bs-secondary-rgb: 108, 117, 125;
            --bs-success-rgb: 25, 135, 84;
            --bs-danger-rgb: 220, 53, 69;
        }

        body {
            background-color: #f8f9fa;
            color: #212529;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .navbar-brand img {
            width: 45px;
            height: 40px;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }

        .menu-item {
            background: #fff;
            color: #212529;
            border-radius: 0.5rem;
            text-align: center;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: all 0.3s ease;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .menu-item img {
            border-radius: 0.5rem;
            width: 150px;
            height: 150px;
            object-fit: cover;
        }

        .menu-item h4 {
            margin-top: 1rem;
            font-weight: 600;
        }

        .menu-item .price {
            margin-top: 0.5rem;
            font-size: 1.1rem;
            color: #0d6efd;
            font-weight: 500;
        }

        .btn-control {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .cart-container {
            background: #fff;
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .cart-header {
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        .table {
            font-size: 0.9rem;
        }

        .table th {
            font-weight: 600;
        }

        .total-amount {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #dee2e6;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
        }

        .badge-quantity {
            background-color: #0d6efd;
            color: white;
            padding: 0.35rem 0.65rem;
            font-size: 0.85rem;
            border-radius: 0.25rem;
        }

        .quantity {
            min-width: 30px;
            text-align: center;
            font-weight: bold;
        }

        /* Dark mode styles */
        body.dark-mode {
            background-color: #212529;
            color: #f8f9fa;
        }

        .dark-mode .menu-item,
        .dark-mode .cart-container {
            background-color: #343a40;
            color: #f8f9fa;
        }

        .dark-mode .menu-item .price {
            color: #6ea8fe;
        }

        .dark-mode .table {
            color: #f8f9fa;
        }

        .dark-mode .cart-header,
        .dark-mode .total-amount {
            border-color: #495057;
        }

        /* Alert styling */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            max-width: 350px;
        }

        /* Transaction Success Modal Styling */
        .modal-receipt {
            font-family: 'Courier New', monospace;
        }

        .modal-header.receipt-header {
            background-color: #198754;
            color: white;
        }

        .receipt-info {
            border-bottom: 1px dashed #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .receipt-items {
            margin: 15px 0;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .receipt-totals {
            border-top: 1px dashed #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 20px;
            font-style: italic;
        }

        /* Dark mode for modal */
        .dark-mode .modal-content {
            background-color: #343a40;
            color: #f8f9fa;
        }

        .dark-mode .modal-header {
            border-bottom-color: #495057;
        }

        .dark-mode .modal-footer {
            border-top-color: #495057;
        }

        .dark-mode .receipt-info,
        .dark-mode .receipt-totals {
            border-color: #495057;
        }
    </style>
</head>

<body>
    <!-- Alert Container -->
    <div class="alert-container" id="alertContainer"></div>

    <!-- Transaction Success Modal -->
    <div class="modal fade" id="transactionSuccessModal" tabindex="-1" aria-labelledby="transactionSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-receipt">
                <div class="modal-header receipt-header">
                    <h5 class="modal-title" id="transactionSuccessModalLabel">
                        <i class="bi bi-check-circle-fill me-2"></i>Transaksi Berhasil
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="receipt-info">
                        <div class="row">
                            <div class="col-6">
                                <p class="mb-1"><strong>Tanggal:</strong> <span id="receiptDate"></span></p>
                                <p class="mb-1"><strong>Waktu:</strong> <span id="receiptTime"></span></p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-1"><strong>No. Transaksi:</strong></p>
                                <p class="mb-1"><span id="receiptTransactionNumber"></span></p>
                            </div>
                        </div>
                        <p class="mb-1"><strong>Kasir:</strong> <?php echo $_SESSION['username']; ?></p>
                    </div>

                    <div class="receipt-items">
                        <h6 class="fw-bold mb-3">Detail Pesanan:</h6>
                        <div id="receiptItems"></div>
                    </div>

                    <div class="receipt-totals">
                        <div class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span id="receiptSubtotal"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Pajak (12%):</span>
                            <span id="receiptTax"></span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-2">
                            <span>Total:</span>
                            <span id="receiptTotal"></span>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Tunai:</span>
                            <span id="receiptCash"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Kembalian:</span>
                            <span id="receiptChange"></span>
                        </div>
                    </div>

                    <div class="receipt-footer">
                        <p class="mb-1">Terima kasih atas kunjungan Anda!</p>
                        <p class="mb-0">Selamat menikmati pesanan Anda.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" id="printReceiptBtn">
                        <i class="bi bi-printer me-1"></i>Cetak
                    </button>
                    <button type="button" class="btn btn-success" id="newTransactionBtn">
                        <i class="bi bi-plus-circle me-1"></i>Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="form.php">
                <img src="img/boss.png" alt="Logo" class="me-2">
                <span class="fw-bold">Kasir</span>
            </a>
            <div class="ms-auto d-flex align-items-center">
                <div class="navbar-text text-light me-3">
                    Selamat datang, <?php echo $_SESSION['username']; ?>
                </div>
                <a href="logout.php" class="btn btn-danger">Log Out</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row g-4">
            <!-- Menu Items Section -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="mb-0">Menu</h2>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="darkModeSwitch">
                        <label class="form-check-label" for="darkModeSwitch">Dark Mode</label>
                    </div>
                </div>
                <div class="menu-container">
                    <?php
                    // Fetch all menu items from the database
                    $menus = mysqli_query($conn, "SELECT menu.*, stock.jumlah AS stok_tersedia FROM menu JOIN stock ON menu.stock_id = stock.id ORDER BY menu.nama ASC;");
                    
                    // Check if there are menu items
                    if (mysqli_num_rows($menus) > 0) {
                        while ($menu = mysqli_fetch_assoc($menus)) {
                            // Get the image path, use default if not available
                            $gambar = !empty($menu['gambar']) ? 'uploads/' . $menu['gambar'] : 'img/default.png';
                            // Convert price to float by removing any commas
                            $harga = (float)str_replace(',', '', $menu['harga']);
                    ?>
                    <div class="menu-item">
                        <img src="<?= $gambar ?>" alt="<?= $menu['nama'] ?>" class="img-fluid">
                        <h4><?= $menu['nama'] ?></h4>
                        <div class="price">Rp <?= number_format($harga, 0, ',', '.') ?></div>
                        <div class="btn-control">
                            <button class="btn btn-danger btn-sm" onclick="removeFromCart(<?= $menu['ID'] ?>)">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <input max="<?= $menu['stok_tersedia'] ?>" class="quantity" id="qty-<?= $menu['ID'] ?>" value="0" onchange="changeCart(<?= $menu['ID'] ?>)" />
                            <button class="btn btn-success btn-sm" onclick="addToCart(<?= $menu['ID'] ?>, '<?= $menu['nama'] ?>', <?= $harga ?>, '<?= $menu['stok_tersedia'] ?>')">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                    <?php 
                        }
                    } else {
                        // Display message if no menu items found
                        echo '<div class="alert alert-info">Tidak ada menu yang tersedia.</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Shopping Cart Section -->
            <div class="col-lg-4">
                <div class="cart-container">
                    <div class="cart-header">
                        <h3 class="mb-0">Keranjang Belanja</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Jumlah</th>
                                    <th class="text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody id="cart"></tbody>
                        </table>
                    </div>
                    <div class="total-amount">
                        <span>Subtotal:</span>
                            <span id="subtotalHarga">Rp 0</span>
                    </div>
                        <div class="total-amount">
                            <span>Pajak (12%):</span>
                            <span id="pajakHarga">Rp 0</span>
                    </div>
                        <div class="total-amount">
                            <span><strong>Total:</strong></span>
                            <span id="totalHarga"><strong>Rp 0</strong></span>
                    </div>

                    <div class="mt-3">
                        <!-- Bayar section -->
                        <div id="cashPaymentSection" class="payment-section mb-3">
                            <div class="input-group mb-2">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="cashAmount" placeholder="Jumlah uang">
                            </div>
                            <div id="changeAmount" class="text-end text-success mb-2">
                                Kembalian: <span id="changeValue">Rp 0</span>
                            </div>
                        </div>

                        <form id="paymentForm" method="POST" action="process_payment.php">
                            <input type="hidden" name="cartData" id="cartData">
                            <input type="hidden" name="total" id="totalAmount">
                            <input type="hidden" name="paymentMethod" id="selectedPaymentMethod">
                            <input type="hidden" name="cashAmount" id="cashAmountInput">
                            <input type="hidden" name="changeAmount" id="changeAmountInput">
                            
                            <button type="button" class="btn btn-primary w-100" onclick="processPayment()">
                                <i class="bi bi-cash-coin me-2"></i>BAYAR
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Sistem Kasir. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let cart = {};
        
        // Initialize payment method handler
        const paymentMethodSelect = document.getElementById('paymentMethod');
        const cashPaymentSection = document.getElementById('cashPaymentSection');
        const cashAmountInput = document.getElementById('cashAmount');
        const changeAmountDiv = document.getElementById('changeAmount');
        const changeValue = document.getElementById('changeValue');

        if (paymentMethodSelect) {
            paymentMethodSelect.addEventListener('change', function() {
                if (this.value === 'cash') {
                    cashPaymentSection.style.display = 'block';
                } else {
                    cashPaymentSection.style.display = 'none';
                    changeAmountDiv.style.display = 'none';
                }
            });
        }

        // Calculate change when cash amount is entered
        cashAmountInput.addEventListener('input', function() {
            // Dapatkan total dengan pajak dari elemen HTML
            const totalStr = document.getElementById('totalHarga').textContent.replace('Rp ', '').replaceAll('.', '').replaceAll(',', '');
            const totalValue = parseFloat(totalStr);
            const cashValue = parseFloat(this.value) || 0;
            
            if (cashValue >= totalValue && totalValue > 0) {
                const change = cashValue - totalValue;
                changeValue.innerText = 'Rp ' + Math.round(change).toLocaleString();
                changeAmountDiv.style.display = 'block';
                document.getElementById('changeAmountInput').value = change;
            } else {
                changeAmountDiv.style.display = 'none';
            }
            
            document.getElementById('cashAmountInput').value = cashValue;
        });

        function changeCart(id) {
            if (!cart[id]) {
                cart[id] = { name, price, quantity: 0 };
            }
            cart[id].quantity = document.getElementById('qty-'+id).value;
            document.getElementById(`qty-${id}`).value = cart[id].quantity;
            updateCart();
            
            // Show notification
            showAlert(`${name} perubahan ke keranjang`, "success");
        }

        function addToCart(id, name, price, max_item) {
            if (!cart[id]) {
                cart[id] = { name, price, quantity: 0 };
            }

            if (cart[id].quantity >= max_item) {
                showAlert(`Stok ${name} tidak cukup`, "danger");
            } else {
                cart[id].quantity++;
                document.getElementById(`qty-${id}`).value = cart[id].quantity;
                updateCart();
                
                // Show notification
                showAlert(`${name} ditambahkan ke keranjang`, "success");
            }
        }

        function removeFromCart(id) {
            if (cart[id]) {
                cart[id].quantity--;
                document.getElementById(`qty-${id}`).value = cart[id].quantity > 0 ? cart[id].quantity : 0;
                
                if (cart[id].quantity <= 0) {
                    showAlert(`${cart[id].name} dihapus dari keranjang`, "warning");
                    delete cart[id];
                } else {
                    showAlert(`Jumlah ${cart[id].name} dikurangi`, "info");
                }
                
                updateCart();
            }
        }

        function updateCart() {
            let cartTable = document.getElementById('cart');
            let subtotal = 0;
            cartTable.innerHTML = '';

            if (Object.keys(cart).length === 0) {
                cartTable.innerHTML = `<tr><td colspan="3" class="text-center py-3">Keranjang kosong</td></tr>`;
                // Reset semua tampilan harga menjadi nol
                document.getElementById('subtotalHarga').innerText = 'Rp 0';
                document.getElementById('pajakHarga').innerText = 'Rp 0';
                document.getElementById('totalHarga').innerText = 'Rp 0';
            } else {
                for (let id in cart) {
                    let item = cart[id];
                    let itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;
                    cartTable.innerHTML += `
                        <tr>
                            <td>${item.name}</td>
                            <td class="text-center">
                                <span class="badge-quantity">${item.quantity}</span>
                            </td>
                            <td class="text-end">Rp ${itemTotal.toLocaleString()}</td>
                        </tr>
                    `;
                }
                
                // Hitung pajak (12% dari subtotal)
                const pajak = subtotal * 0.12;
                // Hitung total (subtotal + pajak)
                const total = subtotal + pajak;
                
                // Update tampilan harga
                document.getElementById('subtotalHarga').innerText = `Rp ${subtotal.toLocaleString()}`;
                document.getElementById('pajakHarga').innerText = `Rp ${Math.round(pajak).toLocaleString()}`;
                document.getElementById('totalHarga').innerText = `Rp ${Math.round(total).toLocaleString()}`;
            }
            
            // Update perhitungan jumlah uang jika sudah dimasukkan
            if (cashAmountInput.value) {
                const cashEvent = new Event('input');
                cashAmountInput.dispatchEvent(cashEvent);
            }
        }

        // Generate transaction number
        function generateTransactionNumber() {
            const now = new Date();
            const year = now.getFullYear().toString().substr(-2);
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hour = String(now.getHours()).padStart(2, '0');
            const minute = String(now.getMinutes()).padStart(2, '0');
            const second = String(now.getSeconds()).padStart(2, '0');
            const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
            
            return `TRX-${year}${month}${day}-${hour}${minute}${second}-${random}`;
        }

        let cartPayments = [];

        function processPayment() {
            if (Object.keys(cart).length === 0) {
                showAlert("Keranjang belanja kosong!", "warning");
                return;
            }

            const jumlah_uang_yang_dibayarkan = parseFloat(document.getElementById('cashAmount').value) || 0;
            // Ambil nilai total (termasuk pajak) dan konversi ke angka
            const totalStr = document.getElementById('totalHarga').textContent.replace('Rp ', '').replaceAll('.', '').replaceAll(',', '');
            const total = parseFloat(totalStr);
            
            if (jumlah_uang_yang_dibayarkan <= 0) {
                showAlert("Masukkan jumlah uang!", "warning");
                return;
            }
            
            if (jumlah_uang_yang_dibayarkan < total) {
                showAlert("Jumlah uang kurang dari total belanja!", "danger");
                return;
            }
            
            const kembalian = jumlah_uang_yang_dibayarkan - total;
            document.getElementById('changeValue').innerHTML = `Rp ${Math.round(kembalian).toLocaleString()}`;
            
            // Persiapkan data untuk dikirim ke server
            let cartData = [];
            for (let id in cart) {
                let item = cart[id];
                cartData.push({
                    menu_id: id,
                    name: item.name,
                    quantity: item.quantity,
                    price: item.price,
                    total: item.price * item.quantity
                });

                cartPayments.push({
                    menu_id: id,
                    name: item.name,
                    quantity: item.quantity,
                    price: item.price,
                    total: ((item.price * item.quantity) * 0.12) + item.price * item.quantity
                });
            }
            
            // Subtotal
            const subtotal = cartData.reduce((sum, item) => sum + item.total, 0);
            // Pajak 12%
            const pajak = subtotal * 0.12;
            // Total keseluruhan
            const totalAmount = subtotal + pajak;
            
            document.getElementById('cartData').value = JSON.stringify(cartData);
            document.getElementById('totalAmount').value = totalAmount;
            
            // Generate transaction data
            const transactionNumber = generateTransactionNumber();
            const now = new Date();
            const dateString = now.toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            const timeString = now.toLocaleTimeString('id-ID');
            
            // Fill receipt details
            document.getElementById('receiptDate').textContent = dateString;
            document.getElementById('receiptTime').textContent = timeString;
            document.getElementById('receiptTransactionNumber').textContent = transactionNumber;
            
            // Fill receipt items
            let receiptItemsHtml = '';
            for (let id in cart) {
                let item = cart[id];
                receiptItemsHtml += `
                <div class="receipt-item">
                    <div>
                        <span>${item.name} x ${item.quantity}</span>
                    </div>
                    <div>
                        <span>Rp ${(item.price * item.quantity).toLocaleString()}</span>
                    </div>
                </div>`;
            }
            document.getElementById('receiptItems').innerHTML = receiptItemsHtml;
            
            // Fill receipt totals
            document.getElementById('receiptSubtotal').textContent = `Rp ${subtotal.toLocaleString()}`;
            document.getElementById('receiptTax').textContent = `Rp ${Math.round(pajak).toLocaleString()}`;
            document.getElementById('receiptTotal').textContent = `Rp ${Math.round(totalAmount).toLocaleString()}`;
            document.getElementById('receiptCash').textContent = `Rp ${Math.round(jumlah_uang_yang_dibayarkan).toLocaleString()}`;
            document.getElementById('receiptChange').textContent = `Rp ${Math.round(kembalian).toLocaleString()}`;
            
            // Show transaction success modal
            const transactionModal = new bootstrap.Modal(document.getElementById('transactionSuccessModal'));
            transactionModal.show();
            
            // Tampilkan pesan sukses
            showAlert("Pembayaran berhasil!", "success");
            
            // Submit form to server (can be uncommented when server-side is ready)
            // document.getElementById('paymentForm').submit();
        }

        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const alertContainer = document.getElementById('alertContainer');
            alertContainer.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.classList.remove('show');
                setTimeout(() => alertDiv.remove(), 150);
            }, 3000);
        }

        // Dark mode toggle
        const darkModeSwitch = document.getElementById('darkModeSwitch');
        darkModeSwitch.addEventListener('change', () => {
            document.body.classList.toggle('dark-mode');
        });

        // Initialize cart display
        updateCart();
        
        // Check for localStorage saved cart (optional feature)
        window.addEventListener('load', function() {
            const savedCart = localStorage.getItem('cart');
            if (savedCart) {
                try {
                    cart = JSON.parse(savedCart);
                    // Update quantity displays
                    for (let id in cart) {
                        const qtyElement = document.getElementById(`qty-${id}`);
                        if (qtyElement) {
                            qtyElement.value = cart[id].quantity;
                        }
                    }
                    updateCart();
                    showAlert("Keranjang belanja dipulihkan", "info");
                } catch (e) {
                    console.error("Error loading saved cart:", e);
                    localStorage.removeItem('cart');
                }
            }
        });
        
        // Save cart to localStorage when updated (optional feature)
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }
        
        // Update original functions to save cart
        // const originalAddToCart = addToCart;
        // addToCart = function(id, name, price) {
        //     originalAddToCart(id, name, price);
        //     saveCart();
        // }
        
        const originalRemoveFromCart = removeFromCart;
        removeFromCart = function(id) {
            originalRemoveFromCart(id);
            saveCart();
        }
        
        // New Transaction button handler
        document.getElementById('newTransactionBtn').addEventListener('click', function() {
            // Clear the cart
            cart = {};
            // Reset all quantity inputs
            const qtyInputs = document.querySelectorAll('[id^="qty-"]');
            qtyInputs.forEach(input => {
                input.value = 0;
            });
            // Reset cash amount input
            document.getElementById('cashAmount').value = '';
            // Update cart display
            updateCart();
            // Hide modal
            const transactionModal = bootstrap.Modal.getInstance(document.getElementById('transactionSuccessModal'));
            transactionModal.hide();
            // Show notification
            showAlert("Transaksi baru dimulai", "info");
            // Clear localStorage
            localStorage.removeItem('cart');
        });
        
        // Print Receipt button handler (simulated)
        document.getElementById('printReceiptBtn').addEventListener('click', function() {
            showAlert("Mencetak struk pembayaran...", "info");

            fetch('save_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    cart: cartPayments
                })
            })
            .then((result) => result.json()) // Tambahin ini untuk baca response JSON
            .then((data) => {
                console.log(cartPayments)
                console.log(data)
                alert("Data berhasil disimpan ke database!");
            })
            .catch((err) => console.error(err));

            // In a real application, you would implement actual printing logic here
            // For example:
            window.print();
        });
    </script>
</body>

</html>