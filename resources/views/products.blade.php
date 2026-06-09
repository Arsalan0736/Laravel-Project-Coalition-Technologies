<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Inventory Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            --glass-bg: rgba(30, 41, 59, 0.65);
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-primary: #6366f1;
            --accent-primary-hover: #4f46e5;
            --accent-success: #10b981;
            --accent-danger: #f43f5e;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .glass-card:hover {
            box-shadow: 0 12px 40px 0 rgba(99, 102, 241, 0.15);
        }

        .navbar {
            background: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(to right, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        h1, h2, h3, h4, h5 {
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-bottom: 6px;
        }

        .form-control {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-radius: 10px;
            padding: 11px 16px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background: rgba(15, 23, 42, 0.7);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.25);
            color: var(--text-main);
        }

        .form-control::placeholder {
            color: #475569;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-primary-hover) 100%);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 11px 24px;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary-action {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-secondary-action:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .btn-success-action {
            background: var(--accent-success);
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-success-action:hover {
            background: #059669;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }

        .btn-danger-action {
            background: rgba(244, 63, 94, 0.15);
            border: 1px solid rgba(244, 63, 94, 0.3);
            color: #fb7185;
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-danger-action:hover {
            background: var(--accent-danger);
            color: #fff;
            border-color: var(--accent-danger);
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--glass-border);
        }

        .table {
            margin-bottom: 0;
            color: var(--text-main);
            background: transparent;
            vertical-align: middle;
        }

        .table th {
            background: rgba(15, 23, 42, 0.7);
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--glass-border);
        }

        .table td {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: transparent;
        }

        .table tbody tr {
            transition: background 0.2s ease;
        }

        .table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02) !important;
        }

        .table-footer-row {
            background: rgba(15, 23, 42, 0.6) !important;
            font-weight: 700;
            border-top: 2px solid var(--glass-border);
        }

        .table-footer-row td {
            color: var(--text-main) !important;
            padding: 18px 20px;
        }

        .edit-input {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid var(--accent-primary);
            color: #fff;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.9rem;
            width: 100%;
        }

        .edit-input:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
            outline: none;
        }

        .invalid-feedback {
            font-weight: 500;
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .toast-container {
            z-index: 1090;
        }

        .custom-toast {
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(8px);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.4s ease forwards;
        }

        .btn-spinner {
            width: 1.25rem;
            height: 1.25rem;
            border-width: 0.15em;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent">
        <div class="container py-1">
            <span class="navbar-brand d-flex align-items-center gap-2 fs-4">
                <i class="bi bi-box-seam-fill text-indigo-400"></i>
                InventoryFlow
            </span>
            <div class="ms-auto text-end d-none d-sm-block">
                <span class="badge bg-secondary-action py-2 px-3 border-0">
                    <i class="bi bi-clock-history me-1 text-primary-emphasis"></i>
                    Live Feed
                </span>
            </div>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <div class="row g-4 justify-content-center">
            
            <div class="col-lg-4 col-md-5">
                <div class="glass-card p-4 h-100 animate-fade-in">
                    <h3 class="mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill text-primary"></i>
                        Add Product
                    </h3>
                    <p class="text-muted small mb-4">Register new stock. All values will be updated in the system dynamically via AJAX.</p>
                    
                    <form id="productForm" novalidate>
                        <div class="mb-3">
                            <label for="product_name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="product_name" placeholder="e.g. Wireless Mouse" required>
                            <div class="invalid-feedback" id="error-product_name"></div>
                        </div>

                        <div class="mb-3">
                            <label for="quantity_in_stock" class="form-label">Quantity in Stock</label>
                            <input type="number" class="form-control" id="quantity_in_stock" min="0" step="1" placeholder="e.g. 25" required>
                            <div class="invalid-feedback" id="error-quantity_in_stock"></div>
                        </div>

                        <div class="mb-4">
                            <label for="price_per_item" class="form-label">Price per Item ($)</label>
                            <input type="number" class="form-control" id="price_per_item" min="0" step="0.01" placeholder="e.g. 19.99" required>
                            <div class="invalid-feedback" id="error-price_per_item"></div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 d-flex justify-content-center align-items-center gap-2" id="submitBtn">
                            <i class="bi bi-save2"></i>
                            Save Product
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8 col-md-7">
                <div class="glass-card p-4 h-100 animate-fade-in" style="animation-delay: 0.1s;">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <div>
                            <h3 class="mb-1 d-flex align-items-center gap-2">
                                <i class="bi bi-grid-3x3-gap-fill text-indigo-400"></i>
                                Inventory Records
                            </h3>
                            <p class="text-muted small mb-0">Total inventory valuation & history, ordered by submission datetime.</p>
                        </div>
                        <button class="btn btn-secondary-action btn-sm" id="refreshBtn">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-dark align-middle">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 25%;">Product Name</th>
                                    <th scope="col" style="width: 15%;">Quantity</th>
                                    <th scope="col" style="width: 15%;">Price</th>
                                    <th scope="col" style="width: 20%;">Submitted At</th>
                                    <th scope="col" style="width: 15%;">Total Value</th>
                                    <th scope="col" style="width: 10%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody">
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                                        Loading inventory database...
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot id="productTableFoot" class="d-none">
                                <tr class="table-footer-row">
                                    <td colspan="4" class="text-end text-uppercase">Sum Total:</td>
                                    <td id="grandTotal" class="text-indigo-400 text-decoration-underline fw-bold">$0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="statusToast" class="toast custom-toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-transparent text-white border-bottom border-light border-opacity-10 d-flex justify-content-between align-items-center">
                <strong class="me-auto d-flex align-items-center gap-2" id="toastTitle">
                    <i class="bi bi-info-circle-fill text-primary"></i>
                    Notification
                </strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productForm = document.getElementById('productForm');
            const submitBtn = document.getElementById('submitBtn');
            const refreshBtn = document.getElementById('refreshBtn');
            const tableBody = document.getElementById('productTableBody');
            const tableFoot = document.getElementById('productTableFoot');
            const grandTotalEl = document.getElementById('grandTotal');
            const toastEl = document.getElementById('statusToast');
            const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let activeEditId = null;
            let originalRowData = null;

            async function fetchProducts() {
                try {
                    const response = await fetch('/api/products');
                    if (!response.ok) throw new Error('Failed to fetch products');
                    const products = await response.json();
                    renderTable(products);
                } catch (error) {
                    console.error('Fetch error:', error);
                    showToast('Error', 'Unable to fetch records from database. Please check server logs.', 'danger');
                }
            }

            function renderTable(products) {
                activeEditId = null;
                originalRowData = null;

                if (products.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-box2-open fs-3 d-block mb-2"></i>
                                No inventory records found. Add your first product to get started.
                            </td>
                        </tr>
                    `;
                    tableFoot.classList.add('d-none');
                    return;
                }

                let rowsHtml = '';
                let grandTotal = 0;

                products.forEach(prod => {
                    const quantity = parseInt(prod.quantity_in_stock) || 0;
                    const price = parseFloat(prod.price_per_item) || 0;
                    const totalValue = quantity * price;
                    grandTotal += totalValue;

                    rowsHtml += `
                        <tr id="row-${prod.id}" class="align-middle">
                            <td class="product-name-cell">${escapeHtml(prod.product_name)}</td>
                            <td class="quantity-cell">${quantity}</td>
                            <td class="price-cell">$${price.toFixed(2)}</td>
                            <td>${escapeHtml(prod.datetime_submitted)}</td>
                            <td class="total-value-cell fw-semibold text-info">$${totalValue.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-secondary-action btn-sm edit-btn" data-id="${prod.id}">
                                    <i class="bi bi-pencil-square text-indigo-300"></i> Edit
                                </button>
                            </td>
                        </tr>
                    `;
                });

                tableBody.innerHTML = rowsHtml;
                grandTotalEl.textContent = `$${grandTotal.toFixed(2)}`;
                tableFoot.classList.remove('d-none');

                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', () => startEdit(btn.getAttribute('data-id')));
                });
            }

            function startEdit(id) {
                if (activeEditId && activeEditId !== id) {
                    cancelEdit(activeEditId);
                }

                const row = document.getElementById(`row-${id}`);
                if (!row) return;

                activeEditId = id;

                const nameCell = row.querySelector('.product-name-cell');
                const quantityCell = row.querySelector('.quantity-cell');
                const priceCell = row.querySelector('.price-cell');

                const currentName = nameCell.textContent;
                const currentQuantity = parseInt(quantityCell.textContent) || 0;
                const currentPrice = parseFloat(priceCell.textContent.replace('$', '')) || 0;

                originalRowData = {
                    id: id,
                    product_name: currentName,
                    quantity_in_stock: currentQuantity,
                    price_per_item: currentPrice,
                    html: row.innerHTML
                };

                nameCell.innerHTML = `<input type="text" class="edit-input" id="edit-name-${id}" value="${escapeHtml(currentName)}" required>`;
                quantityCell.innerHTML = `<input type="number" class="edit-input" id="edit-qty-${id}" min="0" step="1" value="${currentQuantity}" required>`;
                priceCell.innerHTML = `<input type="number" class="edit-input" id="edit-price-${id}" min="0" step="0.01" value="${currentPrice}" required>`;

                const actionCell = row.cells[5];
                actionCell.innerHTML = `
                    <div class="d-flex gap-2">
                        <button class="btn btn-success-action btn-sm save-btn" data-id="${id}">
                            <i class="bi bi-check-lg"></i> Save
                        </button>
                        <button class="btn btn-danger-action btn-sm cancel-btn" data-id="${id}">
                            <i class="bi bi-x-lg"></i> Cancel
                        </button>
                    </div>
                `;

                row.querySelector('.save-btn').addEventListener('click', () => saveEdit(id));
                row.querySelector('.cancel-btn').addEventListener('click', () => cancelEdit(id));

                const inputs = row.querySelectorAll('.edit-input');
                inputs.forEach(input => {
                    input.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') saveEdit(id);
                        if (e.key === 'Escape') cancelEdit(id);
                    });
                });
            }

            function cancelEdit(id) {
                const row = document.getElementById(`row-${id}`);
                if (!row || !originalRowData || originalRowData.id !== id) return;

                row.innerHTML = originalRowData.html;
                
                activeEditId = null;
                originalRowData = null;

                row.querySelector('.edit-btn').addEventListener('click', () => startEdit(id));
            }

            async function saveEdit(id) {
                const nameInput = document.getElementById(`edit-name-${id}`);
                const qtyInput = document.getElementById(`edit-qty-${id}`);
                const priceInput = document.getElementById(`edit-price-${id}`);

                const updatedData = {
                    product_name: nameInput.value.trim(),
                    quantity_in_stock: qtyInput.value,
                    price_per_item: priceInput.value
                };

                [nameInput, qtyInput, priceInput].forEach(inp => inp.classList.remove('border-danger'));

                if (!updatedData.product_name) {
                    nameInput.classList.add('border-danger');
                    nameInput.focus();
                    return;
                }
                if (updatedData.quantity_in_stock === '' || parseInt(updatedData.quantity_in_stock) < 0) {
                    qtyInput.classList.add('border-danger');
                    qtyInput.focus();
                    return;
                }
                if (updatedData.price_per_item === '' || parseFloat(updatedData.price_per_item) < 0) {
                    priceInput.classList.add('border-danger');
                    priceInput.focus();
                    return;
                }

                const saveBtn = document.querySelector(`#row-${id} .save-btn`);
                saveBtn.disabled = true;
                saveBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span>`;

                try {
                    const response = await fetch(`/api/products/${id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(updatedData)
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        if (response.status === 422) {
                            let msg = '';
                            if (result.errors) {
                                Object.keys(result.errors).forEach(key => {
                                    msg += `${result.errors[key].join(' ')}<br>`;
                                    const inputField = document.getElementById(`edit-${key === 'product_name' ? 'name' : (key === 'quantity_in_stock' ? 'qty' : 'price')}-${id}`);
                                    if (inputField) inputField.classList.add('border-danger');
                                });
                            }
                            throw new Error(msg || 'Validation failed');
                        } else {
                            throw new Error(result.message || 'Server returned error');
                        }
                    }

                    showToast('Success', result.message || 'Product updated successfully.', 'success');
                    await fetchProducts();
                } catch (error) {
                    console.error('Update edit error:', error);
                    showToast('Error', error.message || 'Failed to update record.', 'danger');
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = `<i class="bi bi-check-lg"></i> Save`;
                }
            }

            productForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                clearFormErrors();

                const product_name = document.getElementById('product_name').value.trim();
                const quantity_in_stock = document.getElementById('quantity_in_stock').value;
                const price_per_item = document.getElementById('price_per_item').value;

                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <span class="spinner-border btn-spinner text-white" role="status"></span>
                    Saving product...
                `;

                try {
                    const response = await fetch('/api/products', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            product_name,
                            quantity_in_stock,
                            price_per_item
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        if (response.status === 422) {
                            displayFormErrors(result.errors);
                            throw new Error('Please correct the validation errors below.');
                        } else {
                            throw new Error(result.message || 'Server error. Failed to add product.');
                        }
                    }

                    showToast('Success', result.message || 'Product added successfully!', 'success');
                    
                    productForm.reset();
                    
                    await fetchProducts();

                } catch (error) {
                    console.error('Form submission error:', error);
                    showToast('Error', error.message || 'Failed to save product.', 'danger');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <i class="bi bi-save2"></i>
                        Save Product
                    `;
                }
            });

            function displayFormErrors(errors) {
                if (!errors) return;
                Object.keys(errors).forEach(field => {
                    const inputEl = document.getElementById(field);
                    const errorEl = document.getElementById(`error-${field}`);
                    if (inputEl) {
                        inputEl.classList.add('is-invalid');
                    }
                    if (errorEl) {
                        errorEl.innerHTML = errors[field].join('<br>');
                    }
                });
            }

            function clearFormErrors() {
                ['product_name', 'quantity_in_stock', 'price_per_item'].forEach(field => {
                    const inputEl = document.getElementById(field);
                    const errorEl = document.getElementById(`error-${field}`);
                    if (inputEl) {
                        inputEl.classList.remove('is-invalid');
                    }
                    if (errorEl) {
                        errorEl.textContent = '';
                    }
                });
            }

            function showToast(title, message, type = 'success') {
                const toastTitleEl = document.getElementById('toastTitle');
                const toastMsgEl = document.getElementById('toastMessage');

                if (type === 'danger') {
                    toastTitleEl.innerHTML = `<i class="bi bi-exclamation-triangle-fill text-danger"></i> Error`;
                    toastEl.classList.add('border-danger');
                    toastEl.classList.remove('border-success');
                } else {
                    toastTitleEl.innerHTML = `<i class="bi bi-check-circle-fill text-success"></i> Success`;
                    toastEl.classList.add('border-success');
                    toastEl.classList.remove('border-danger');
                }

                toastMsgEl.innerHTML = message;
                toast.show();
            }

            function escapeHtml(unsafe) {
                if (!unsafe) return '';
                return String(unsafe)
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            refreshBtn.addEventListener('click', async () => {
                refreshBtn.disabled = true;
                const originalHtml = refreshBtn.innerHTML;
                refreshBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status"></span> Updating...`;
                
                await fetchProducts();

                refreshBtn.disabled = false;
                refreshBtn.innerHTML = originalHtml;
            });

            fetchProducts();
        });
    </script>
</body>
</html>
