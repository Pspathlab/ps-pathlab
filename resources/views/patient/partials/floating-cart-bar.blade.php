<!-- FLOATING SELECTION BAR -->
@php
    $cart = session()->get('cart', []);
    $hasLab = false;
    $existingLabName = '';
    $sessionCartTotal = 0;
    $sessionCartItemsForDrawer = [];
    foreach ($cart as $key => $item) {
        if (!empty($item['lab_id'])) {
            $hasLab = true;
            $existingLabName = $item['lab_name'] ?? '';
        }
        if (isset($item['price']) && is_numeric($item['price'])) {
            $sessionCartTotal += (float) $item['price'];
        }
        $sessionCartItemsForDrawer[] = [
            'id' => $item['test_id'] ?? $item['package_id'] ?? $key,
            'name' => $item['name'] ?? 'Unknown',
            'price' => $item['price'] ?? 0,
            'type' => $item['type'] ?? 'test',
            'is_session' => true,
            'key' => $key
        ];
    }
@endphp
<style>
.floating-selection-wrapper {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1045;
    background: linear-gradient(180deg, rgba(0, 118, 206, 0.95) 0%, rgba(0, 90, 160, 1) 100%);
    padding: 10px 15px 12px;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    transition: opacity 0.3s ease;
    display: none;
    opacity: 0;
}

.floating-selection-wrapper.show {
    display: block;
    opacity: 1;
    pointer-events: auto;
}

.floating-selection-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 10px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    max-width: 1140px;
    margin: 0 auto;
    gap: 10px;
}

.selection-right {
    flex-shrink: 0;
}

.selection-left {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    user-select: none;
    flex: 1;
    min-width: 0;
}

.selection-icon-box {
    width: 38px;
    height: 38px;
    background: #e8f4fc;
    border-radius: 10px;
    color: #0076ce;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.selection-text {
    font-size: 16px;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
    flex: 1;
    min-width: 0;
}

#floatingBarLabel {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 4px;
    min-width: 0;
}

@media (max-width: 576px) {
    .selection-icon-box {
        display: none !important;
    }
}

.selection-count {
    font-size: 18px;
    font-weight: 700;
    color: #0076ce;
}

.selection-chevron-btn {
    background: none;
    border: none;
    color: #64748b;
    font-size: 14px;
    padding: 4px;
    margin-left: 6px;
    transition: transform 0.2s ease;
}

.selection-chevron-btn.rotated {
    transform: rotate(180deg);
}

.choose-lab-btn {
    background: #e02b20 !important;
    border: none !important;
    color: #ffffff !important;
    padding: 9px 24px !important;
    border-radius: 50px !important;
    font-size: 14.5px !important;
    font-weight: 600 !important;
    letter-spacing: 0.2px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    box-shadow: 0 4px 12px rgba(224, 43, 32, 0.3) !important;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
    cursor: pointer;
    text-decoration: none !important;
    white-space: nowrap !important;
}

.choose-lab-btn:hover {
    background: #c7241a !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(224, 43, 32, 0.4) !important;
    color: #ffffff !important;
}

.choose-lab-btn.is-continue-booking {
    background: linear-gradient(135deg, #0076ce 0%, #005691 100%) !important;
    box-shadow: 0 4px 14px rgba(0, 118, 206, 0.35) !important;
}

.choose-lab-btn.is-continue-booking:hover {
    background: linear-gradient(135deg, #005fad 0%, #003e6b 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 118, 206, 0.45) !important;
    color: #ffffff !important;
}

/* Slide-up Drawer for viewing selected items */
.selection-drawer-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 1044;
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.selection-drawer-backdrop.show {
    display: block;
    opacity: 1;
}

.selection-drawer {
    position: fixed;
    bottom: 75px;
    left: 50%;
    transform: translateX(-50%) translateY(20px);
    width: 95%;
    max-width: 600px;
    max-height: 70vh;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    z-index: 1046;
    display: none;
    flex-direction: column;
    overflow: hidden;
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.selection-drawer.show {
    display: flex;
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

.selection-drawer-header {
    padding: 14px 20px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
}

.selection-drawer-body {
    padding: 12px 20px;
    overflow-y: auto;
    max-height: calc(70vh - 70px);
}

.selection-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #f1f5f9;
}

.selection-item-row:last-child {
    border-bottom: none;
}

.selection-item-remove {
    color: #ef4444;
    background: #fee2e2;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.2s ease;
}

.selection-item-remove:hover {
    background: #ef4444;
    color: #ffffff;
}

/* Card Button States */
.card-action-btn.is-selected {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    color: #ffffff !important;
}

@media (max-width: 991.98px) {
    .floating-selection-wrapper {
        bottom: 58px;
    }
    .selection-drawer {
        bottom: 133px;
    }
}
@media (max-width: 576px) {
    .floating-selection-wrapper {
        padding: 8px 10px 10px;
    }
    .floating-selection-card {
        padding: 8px 12px;
    }
    .selection-text {
        font-size: 14px;
    }
    .selection-count {
        font-size: 16px;
    }
    .choose-lab-btn {
        padding: 7px 16px !important;
        font-size: 13.5px !important;
    }
}
</style>

<!-- Drawer Backdrop -->
<div id="selectionDrawerBackdrop" class="selection-drawer-backdrop" onclick="closeSelectionDrawer()"></div>

<!-- Slide-up Drawer -->
<div id="selectionDrawer" class="selection-drawer">
    <div class="selection-drawer-header">
        <div class="d-flex align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark">Selected Items (<span id="drawerItemsCount">0</span>)</h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-pill small" onclick="clearAllSelection()">
                <i class="fa fa-trash-alt me-1"></i> Clear all
            </button>
            <button type="button" class="btn-close ms-2" onclick="closeSelectionDrawer()" aria-label="Close"></button>
        </div>
    </div>
    <div class="selection-drawer-body" id="selectionDrawerList">
        <!-- Selected item rows rendered dynamically -->
    </div>
    <div class="selection-drawer-footer border-top p-3 d-flex justify-content-between align-items-center bg-light" id="drawerFooterPrice" style="display: none;">
        <span class="fw-semibold text-muted">Total Price:</span>
        <span class="fw-bold fs-5 text-primary" id="drawerTotalPrice">₹0</span>
    </div>
</div>

<!-- Floating Selection Bottom Bar -->
<div id="floatingSelectionBar" class="floating-selection-wrapper {{ count($cart ?? []) > 0 ? 'show' : '' }}">
    <div class="floating-selection-card">
        <div class="selection-left" onclick="toggleSelectionDrawer()">
            <div class="selection-icon-box">
                <i class="fa fa-flask" id="floatingBarIcon"></i>
            </div>
            <div class="selection-text">
                <span class="selection-count" id="floatingBarCount">0</span>
                <span id="floatingBarLabel" class="fw-bold">Tests Added</span>
                <button type="button" class="selection-chevron-btn" id="drawerChevronBtn" aria-label="Toggle drawer">
                    <i class="fa fa-chevron-up"></i>
                </button>
            </div>
        </div>

        <div class="selection-right d-flex align-items-center gap-3">
            <div class="selection-price-box text-end" id="floatingBarPriceWrapper" style="display: none;">
                <div class="text-muted" style="font-size: 11px; font-weight: 500; line-height: 1;" id="floatingBarPriceLabel">Total Price</div>
                <div class="fw-bold text-primary" style="font-size: 18px; line-height: 1.2;" id="floatingBarPrice">₹0</div>
            </div>

            <button type="button" class="choose-lab-btn" id="floatingChooseLabBtn" onclick="handleFloatingBarAction(this)">
                <span id="floatingChooseLabText">Continue Booking</span> <i class="fa fa-arrow-right ms-1" id="floatingChooseLabIcon"></i>
            </button>
        </div>
    </div>
</div>

<script>
const SELECTION_STORAGE_KEY = 'selected_lab_items';

function getSelectedItems() {
    try {
        const stored = localStorage.getItem(SELECTION_STORAGE_KEY);
        return stored ? JSON.parse(stored) : [];
    } catch (e) {
        console.error('Error parsing selection storage', e);
        return [];
    }
}

function saveSelectedItems(items) {
    try {
        localStorage.setItem(SELECTION_STORAGE_KEY, JSON.stringify(items));
    } catch (e) {
        console.error('Error saving selection storage', e);
    }
}

function toggleItemSelection(id, name, type = 'test', price = 0) {
    const isPatientLoggedIn = {!! auth('patient')->check() ? 'true' : 'false' !!};
    const idStr = id.toString();
    let items = getSelectedItems();
    const existingIndex = items.findIndex(i => i.id.toString() === idStr && i.type === type);

    if (existingIndex > -1) {
        // Remove item
        items.splice(existingIndex, 1);
    } else {
        // Add item with price
        items.push({ 
            id: idStr, 
            name: name, 
            type: type,
            price: parseFloat(price) || 0 
        });
    }

    saveSelectedItems(items);

    // If guest clicks add to cart / book now, store pending item & return url pointing to current page, then redirect to login
    if (!isPatientLoggedIn) {
        localStorage.setItem('pending_cart_item', JSON.stringify({ id: idStr, name: name, type: type, price: parseFloat(price) || 0 }));
        localStorage.setItem('intended_url', window.location.href);
        syncSelectionUI();
        window.location.href = "{{ route('patient.login') }}";
        return;
    }

    syncSelectionUI();
}

function removeItemSelection(id, type = 'test') {
    let items = getSelectedItems();
    const idStr = id.toString();
    items = items.filter(i => !(i.id.toString() === idStr && i.type === type));
    saveSelectedItems(items);
    syncSelectionUI();
}

function clearAllSelection() {
    saveSelectedItems([]);
    closeSelectionDrawer();
    syncSelectionUI();
}

function toggleSelectionDrawer() {
    const isPatientLoggedIn = {!! auth('patient')->check() ? 'true' : 'false' !!};
    if (!isPatientLoggedIn) {
        closeSelectionDrawer();
        return;
    }
    const drawer = document.getElementById('selectionDrawer');
    const backdrop = document.getElementById('selectionDrawerBackdrop');
    const chevron = document.getElementById('drawerChevronBtn');

    if (drawer.classList.contains('show')) {
        closeSelectionDrawer();
    } else {
        drawer.classList.add('show');
        backdrop.classList.add('show');
        if (chevron) chevron.classList.add('rotated');
    }
}

function closeSelectionDrawer() {
    const drawer = document.getElementById('selectionDrawer');
    const backdrop = document.getElementById('selectionDrawerBackdrop');
    const chevron = document.getElementById('drawerChevronBtn');

    if (drawer) drawer.classList.remove('show');
    if (backdrop) backdrop.classList.remove('show');
    if (chevron) chevron.classList.remove('rotated');
}

function syncSelectionUI() {
    const isPatientLoggedIn = {!! auth('patient')->check() ? 'true' : 'false' !!};
    const bar = document.getElementById('floatingSelectionBar');
    const items = getSelectedItems();
    const countEl = document.getElementById('floatingBarCount');
    const labelEl = document.getElementById('floatingBarLabel');
    const iconEl = document.getElementById('floatingBarIcon');
    const drawerCountEl = document.getElementById('drawerItemsCount');
    const drawerListEl = document.getElementById('selectionDrawerList');
    const priceWrapper = document.getElementById('floatingBarPriceWrapper');
    const priceEl = document.getElementById('floatingBarPrice');
    const priceLabel = document.getElementById('floatingBarPriceLabel');
    const drawerFooterPrice = document.getElementById('drawerFooterPrice');
    const drawerTotalPriceEl = document.getElementById('drawerTotalPrice');

    const safeItems = Array.isArray(items) ? items : [];
    const totalCount = safeItems.length;
    const testCount = safeItems.filter(i => i.type === 'test').length;
    const packageCount = safeItems.filter(i => i.type === 'package').length;

    // Calculate sum of item prices
    let calculatedTotal = 0;
    safeItems.forEach(i => {
        if (i.price && !isNaN(i.price)) {
            calculatedTotal += parseFloat(i.price);
        }
    });

    // When logged in or guest: update bottom bar visibility and labels
    const sessionCartCount = {{ count($cart ?? []) }};
    const sessionCartTotal = {{ $sessionCartTotal }};
    
    const combinedTotalCount = totalCount + sessionCartCount;
    const combinedTotalPrice = calculatedTotal + sessionCartTotal;
    
    if (combinedTotalCount > 0 && isPatientLoggedIn) {
        if (bar) bar.classList.add('show');
        if (countEl) countEl.innerText = combinedTotalCount;
        if (drawerCountEl) drawerCountEl.innerText = combinedTotalCount;

        if (labelEl) {
            if (combinedTotalCount > 0 && sessionCartCount > 0) {
                labelEl.innerHTML = '<span class="d-none d-sm-inline">Items in Cart</span><span class="d-inline d-sm-none">Items</span>';
                if (iconEl) iconEl.className = 'fa fa-cart-shopping';
            } else if (packageCount === 0) {
                labelEl.innerHTML = testCount === 1 
                    ? '<span class="d-none d-sm-inline">Test Added</span><span class="d-inline d-sm-none">Test</span>' 
                    : '<span class="d-none d-sm-inline">Tests Added</span><span class="d-inline d-sm-none">Tests</span>';
                if (iconEl) iconEl.className = 'fa fa-flask';
            } else if (testCount === 0) {
                labelEl.innerHTML = packageCount === 1 
                    ? '<span class="d-none d-sm-inline">Package Added</span><span class="d-inline d-sm-none">Pkg</span>' 
                    : '<span class="d-none d-sm-inline">Packages Added</span><span class="d-inline d-sm-none">Pkgs</span>';
                if (iconEl) iconEl.className = 'fa fa-box-open';
            } else {
                labelEl.innerHTML = '<span class="d-none d-sm-inline">Items Added</span><span class="d-inline d-sm-none">Items</span>';
                if (iconEl) iconEl.className = 'fa fa-notes-medical';
            }
            
            // Re-evaluate button state based on new/unprocessed items vs existing cart
            const hasExistingLabInCart = {{ $hasLab ? 'true' : 'false' }};
            const existingLabName = @json($existingLabName ?? '');
            const tempLabId = localStorage.getItem('temp_selected_lab_id');
            const tempLabName = localStorage.getItem('temp_selected_lab_name');
            
            const textEl = document.getElementById('floatingChooseLabText');
            const btn = document.getElementById('floatingChooseLabBtn');
            const actionIconEl = document.getElementById('floatingChooseLabIcon');
            
            // If we have an existing lab, keep the button as Continue Booking even for new items
            if ((hasExistingLabInCart || tempLabId) && !window.selectedLabForBooking) {
                const labNameToShow = hasExistingLabInCart ? existingLabName : tempLabName;
                
                if (textEl && btn) {
                    textEl.innerHTML = 'Continue Booking';
                    btn.classList.add('is-continue-booking');
                    if (actionIconEl) actionIconEl.className = 'fa fa-arrow-right ms-1';
                }
                
                // Show lab name in label
                if (!labelEl.innerHTML.includes('Selected:')) {
                    labelEl.innerHTML = labelEl.innerHTML + ' <span class="badge bg-white text-primary ms-2 border text-truncate" style="font-size:11px; max-width: 100px; display: inline-block; vertical-align: middle;" title="Selected: ' + escapeHtml(labNameToShow) + '">Selected: ' + escapeHtml(labNameToShow) + '</span>';
                }
            } else {
                // There ARE new unprocessed items (totalCount > 0) OR no lab selected yet
                if (textEl && btn) {
                    textEl.innerHTML = window.selectedLabForBooking ? 'Book Now' : 'Choose Lab';
                    btn.classList.remove('is-continue-booking');
                    if (actionIconEl) actionIconEl.className = 'fa fa-vial ms-1';
                }
                
                // Remove lab name from label if we are showing unprocessed items
                if (labelEl.innerHTML.includes('Selected:')) {
                    labelEl.innerHTML = labelEl.innerHTML.split(' <span class="badge')[0];
                }
            }
        }

        // Display price in floating bar
        if (priceWrapper && priceEl) {
            if (window.selectedLabForBooking && window.selectedLabForBooking.price !== undefined && window.selectedLabForBooking.price !== null) {
                priceWrapper.style.display = 'block';
                // Add new items total to the selected lab price (which is just the old items, maybe?)
                // Actually if window.selectedLabForBooking exists, we might be on results page. 
                // Let's just use combinedTotalPrice if they aren't replacing it
                priceEl.innerText = '₹' + Number(window.selectedLabForBooking.price + calculatedTotal).toLocaleString('en-IN');
                if (priceLabel) priceLabel.innerText = 'Total Price';
            } else if (combinedTotalPrice > 0) {
                priceWrapper.style.display = 'block';
                priceEl.innerText = '₹' + Number(combinedTotalPrice).toLocaleString('en-IN');
                if (priceLabel) priceLabel.innerText = window.location.pathname.includes('results') ? 'From' : 'Total Price';
            } else {
                const firstLabCard = document.querySelector('.lab-card');
                if (firstLabCard && firstLabCard.dataset.price && parseFloat(firstLabCard.dataset.price) > 0) {
                    priceWrapper.style.display = 'block';
                    priceEl.innerText = '₹' + Number(firstLabCard.dataset.price).toLocaleString('en-IN');
                    if (priceLabel) priceLabel.innerText = 'From';
                } else {
                    priceWrapper.style.display = 'none';
                }
            }
        }

        // Update drawer footer total price
        if (drawerFooterPrice && drawerTotalPriceEl) {
            const activePrice = (window.selectedLabForBooking && window.selectedLabForBooking.price) ? window.selectedLabForBooking.price + calculatedTotal : combinedTotalPrice;
            if (activePrice > 0) {
                drawerFooterPrice.style.display = 'flex';
                drawerTotalPriceEl.innerText = '₹' + Number(activePrice).toLocaleString('en-IN');
            } else {
                drawerFooterPrice.style.display = 'none';
            }
        }
    } else {
        if (bar) bar.classList.remove('show');
        if (priceWrapper) priceWrapper.style.display = 'none';
        closeSelectionDrawer();
    }

    // Render drawer list
    const sessionItems = @json($sessionCartItemsForDrawer ?? []);
    const allItemsToRender = [...sessionItems, ...items];

    if (drawerListEl) {
        if (allItemsToRender.length === 0) {
            drawerListEl.innerHTML = '<div class="text-center text-muted py-3">No items selected.</div>';
        } else {
            let html = '';
            allItemsToRender.forEach(item => {
                const badge = item.type === 'package' 
                    ? '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-2 py-0.5" style="font-size:10px;">Package</span>'
                    : '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size:10px;">Test</span>';
                
                const itemPrice = item.price && !isNaN(item.price) && parseFloat(item.price) > 0 
                    ? `<span class="fw-bold text-primary small ms-2">₹${Number(item.price).toLocaleString('en-IN')}</span>` 
                    : '';

                let removeAction = '';
                if (item.is_session) {
                    removeAction = `<a href="{{ route('cart.index') }}" class="selection-item-remove text-decoration-none" title="Manage in Cart"><i class="fa fa-pen" style="font-size: 12px; color: #6c757d;"></i></a>`;
                } else {
                    removeAction = `<button type="button" class="selection-item-remove" title="Remove" onclick="removeItemSelection('${item.id}', '${item.type}')">
                                        <i class="fa fa-times"></i>
                                    </button>`;
                }

                html += `
                    <div class="selection-item-row">
                        <div class="pe-2">
                            <div class="fw-semibold text-dark small mb-1">${escapeHtml(item.name)}</div>
                            <div class="d-flex align-items-center">
                                ${badge}
                                ${itemPrice}
                            </div>
                        </div>
                        ${removeAction}
                    </div>
                `;
            });
            drawerListEl.innerHTML = html;
        }
    }

    // Sync all test/package card buttons on the current page
    document.querySelectorAll('[data-selection-id]').forEach(btn => {
        const id = btn.dataset.selectionId;
        const type = btn.dataset.selectionType || 'test';
        const isSelected = items.some(i => i.id.toString() === id.toString() && i.type === type);

        if (isSelected) {
            btn.classList.add('is-selected');
            if (btn.classList.contains('btn-outline-primary')) {
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-danger');
            } else if (btn.classList.contains('btn-primary')) {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-danger');
            }
            btn.innerHTML = '<i class="fa fa-times me-1"></i> Remove';
        } else {
            btn.classList.remove('is-selected', 'btn-danger');
            if (btn.dataset.btnStyle === 'primary') {
                btn.classList.add('btn-primary');
            } else if (btn.dataset.btnStyle !== 'none' && !btn.classList.contains('add-to-cart-btn')) {
                btn.classList.add('btn-outline-primary');
            }
            btn.innerHTML = btn.dataset.defaultText || '+ Book Now';
        }
    });

    // Also sync selected chips container in search box if on tests/index
    const selectedChipsBox = document.getElementById('selectedItems');
    if (selectedChipsBox && window.location.pathname.includes('lab-tests')) {
        let chipsHtml = '';
        items.forEach(item => {
            chipsHtml += `
                <span class="badge bg-primary p-2 me-2 mb-2 d-inline-flex align-items-center">
                    ${escapeHtml(item.name)}
                    <i class="fa fa-times ms-2" style="cursor:pointer"
                       onclick="removeItemSelection('${item.id}', '${item.type}')"></i>
                </span>
            `;
        });
        selectedChipsBox.innerHTML = chipsHtml;
    }
}

function redirectToChooseLab() {
    const items = getSelectedItems();
    if (items.length === 0) {
        alert('Please select at least one Test or Package.');
        return;
    }

    const isPatientLoggedIn = {!! auth('patient')->check() ? 'true' : 'false' !!};

    const testIds = items.filter(i => i.type === 'test').map(i => i.id);
    const packageIds = items.filter(i => i.type === 'package').map(i => i.id);
    const city = localStorage.getItem('selectedCity') || 'Delhi';

    // Build the second screen lab results URL with selected tests & packages
    let resultsUrl = "{{ route('tests.results') }}";
    let params = [];
    if (city && city !== 'null' && city !== 'undefined' && city !== 'All') {
        params.push("city=" + encodeURIComponent(city));
    }
    if (testIds.length > 0) {
        params.push("items=" + encodeURIComponent(testIds.join(',')));
    }
    if (packageIds.length > 0) {
        params.push("packages=" + encodeURIComponent(packageIds.join(',')));
    }
    if (params.length > 0) {
        resultsUrl += "?" + params.join("&");
    }

    if (!isPatientLoggedIn) {
        if (items.length > 0) {
            localStorage.setItem('pending_cart_item', JSON.stringify(items[0]));
        }
        localStorage.setItem("intended_url", resultsUrl);

        const mobileInput = document.getElementById('mobileInput');
        if (mobileInput) {
            mobileInput.focus();
            mobileInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        const firstOtp = document.querySelector('.otp-input');
        if (firstOtp) {
            firstOtp.focus();
            firstOtp.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        window.location.href = "{{ route('patient.login') }}";
        return;
    }
    // When logged in, navigate to the Second Screen UI for available labs
    window.location.href = resultsUrl;
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

window.selectedLabForBooking = null;

function updateFloatingBarAction(type, data = null) {
    const btn = document.getElementById('floatingChooseLabBtn');
    const textEl = document.getElementById('floatingChooseLabText');
    const iconEl = document.getElementById('floatingChooseLabIcon');
    const priceWrapper = document.getElementById('floatingBarPriceWrapper');
    const priceEl = document.getElementById('floatingBarPrice');
    const priceLabel = document.getElementById('floatingBarPriceLabel');
    if (!btn || !textEl) return;

    if (type === 'continue_booking' && data) {
        window.selectedLabForBooking = data;
        btn.classList.add('is-continue-booking');
        textEl.textContent = 'Continue Booking';
        if (iconEl) iconEl.className = 'fa fa-arrow-right ms-1';
        if (data.price !== undefined && data.price !== null) {
            if (priceWrapper) priceWrapper.style.display = 'block';
            if (priceEl) priceEl.innerText = '₹' + Number(data.price).toLocaleString('en-IN');
            if (priceLabel) priceLabel.innerText = 'Total Price';
        }
    } else {
        window.selectedLabForBooking = null;
        btn.classList.remove('is-continue-booking');
        textEl.textContent = 'Continue Booking';
        if (iconEl) iconEl.className = 'fa fa-arrow-right ms-1';
        syncSelectionUI();
    }
}

function handleFloatingBarAction(btn) {
    const items = getSelectedItems();
    const sessionCartCount = {{ count($cart ?? []) }};
    if (items.length === 0 && sessionCartCount > 0) {
        window.location.href = "{{ route('cart.index') }}";
        return;
    }

    if (window.selectedLabForBooking && typeof submitLabToCart === 'function') {
        submitLabToCart(btn, window.selectedLabForBooking.mappingIds, window.selectedLabForBooking.packageMappingIds);
        return;
    }

    if (window.location.pathname.includes('results')) {
        const firstLabCard = document.querySelector('.lab-card');
        if (firstLabCard) {
            firstLabCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstLabCard.classList.add('pulse-highlight');
            setTimeout(() => firstLabCard.classList.remove('pulse-highlight'), 1500);
            return;
        }
    }

    // Check if we already have a lab in the cart

    const hasExistingLabInCart = {{ $hasLab ? 'true' : 'false' }};
    const tempLabId = localStorage.getItem('temp_selected_lab_id');

    if (hasExistingLabInCart || tempLabId) {
        const items = getSelectedItems();
        if (items.length === 0) {
            alert('Please select at least one Test or Package.');
            return;
        }

        const testIds = items.filter(i => i.type === 'test').map(i => i.id);
        const packageIds = items.filter(i => i.type === 'package').map(i => i.id);

        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Adding...';

        const payload = {
            test_ids: testIds,
            package_ids: packageIds
        };
        
        if (tempLabId && !hasExistingLabInCart) {
            payload.requested_lab_id = tempLabId;
        }

        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear local storage and go to cart
                saveSelectedItems([]);
                localStorage.removeItem('temp_selected_lab_id');
                localStorage.removeItem('temp_selected_lab_name');
                window.location.href = "{{ route('cart.index') }}";
            } else if (data.conflict) {
                // Should not happen easily since we are adding by IDs and it falls back, 
                // but just in case.
                alert('Conflict with existing lab. Please choose again.');
                redirectToChooseLab();
            } else {
                alert(data.message || 'Error adding to cart.');
                btn.disabled = false;
                btn.innerHTML = 'Add to Cart';
            }
        })
        .catch(err => {
            console.error(err);
            redirectToChooseLab();
        });

        return;
    }

    redirectToChooseLab();
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function() {
    syncSelectionUI();
});
</script>
