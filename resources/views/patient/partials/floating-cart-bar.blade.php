<!-- FLOATING SELECTION BAR -->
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
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
    transform: translateY(100%);
    opacity: 0;
    pointer-events: none;
}

.floating-selection-wrapper.show {
    transform: translateY(0);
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
}

.selection-left {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    user-select: none;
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
</div>

<!-- Floating Selection Bottom Bar -->
<div id="floatingSelectionBar" class="floating-selection-wrapper">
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

        <button type="button" class="choose-lab-btn" id="floatingChooseLabBtn" onclick="handleFloatingBarAction(this)">
            <span id="floatingChooseLabText">Choose Lab</span> <i class="fa fa-arrow-right" id="floatingChooseLabIcon"></i>
        </button>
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

function toggleItemSelection(id, name, type = 'test') {
    const isPatientLoggedIn = {!! auth('patient')->check() ? 'true' : 'false' !!};
    const idStr = id.toString();
    let items = getSelectedItems();
    const existingIndex = items.findIndex(i => i.id.toString() === idStr && i.type === type);

    if (existingIndex > -1) {
        // Remove item
        items.splice(existingIndex, 1);
    } else {
        // Add item
        items.push({ id: idStr, name: name, type: type });
    }

    saveSelectedItems(items);

    // If guest clicks add to cart / book now, store pending item & return url pointing to current page, then redirect to login
    if (!isPatientLoggedIn) {
        localStorage.setItem('pending_cart_item', JSON.stringify({ id: idStr, name: name, type: type }));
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

    const totalCount = items.length;
    const testCount = items.filter(i => i.type === 'test').length;
    const packageCount = items.filter(i => i.type === 'package').length;

    // If patient is NOT logged in, strictly hide floating bottom bar and close drawer
    if (!isPatientLoggedIn) {
        if (bar) bar.classList.remove('show');
        closeSelectionDrawer();

        // Keep card buttons in default state for guest
        document.querySelectorAll('[data-selection-id]').forEach(btn => {
            btn.classList.remove('is-selected', 'btn-danger');
            if (btn.dataset.btnStyle === 'primary') {
                btn.classList.add('btn-primary');
            } else if (btn.dataset.btnStyle !== 'none' && !btn.classList.contains('add-to-cart-btn')) {
                btn.classList.add('btn-outline-primary');
            }
            btn.innerHTML = btn.dataset.defaultText || '+ Book Now';
        });

        const selectedChipsBox = document.getElementById('selectedItems');
        if (selectedChipsBox && window.location.pathname.includes('lab-tests')) {
            selectedChipsBox.innerHTML = '';
        }
        return;
    }

    // When logged in: update bottom bar visibility and labels
    if (totalCount > 0) {
        if (bar) bar.classList.add('show');
        if (countEl) countEl.innerText = totalCount;
        if (drawerCountEl) drawerCountEl.innerText = totalCount;

        if (labelEl) {
            if (packageCount === 0) {
                labelEl.innerText = testCount === 1 ? 'Test Added' : 'Tests Added';
                if (iconEl) iconEl.className = 'fa fa-flask';
            } else if (testCount === 0) {
                labelEl.innerText = packageCount === 1 ? 'Package Added' : 'Packages Added';
                if (iconEl) iconEl.className = 'fa fa-box-open';
            } else {
                labelEl.innerText = 'Items Added';
                if (iconEl) iconEl.className = 'fa fa-notes-medical';
            }
        }
    } else {
        if (bar) bar.classList.remove('show');
        closeSelectionDrawer();
    }

    // Render drawer list
    if (drawerListEl) {
        if (items.length === 0) {
            drawerListEl.innerHTML = '<div class="text-center text-muted py-3">No items selected.</div>';
        } else {
            let html = '';
            items.forEach(item => {
                const badge = item.type === 'package' 
                    ? '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-2 py-0.5" style="font-size:10px;">Package</span>'
                    : '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2 py-0.5" style="font-size:10px;">Test</span>';
                
                html += `
                    <div class="selection-item-row">
                        <div class="pe-2">
                            <div class="fw-semibold text-dark small mb-1">${escapeHtml(item.name)}</div>
                            <div>${badge}</div>
                        </div>
                        <button type="button" class="selection-item-remove" title="Remove" onclick="removeItemSelection('${item.id}', '${item.type}')">
                            <i class="fa fa-times"></i>
                        </button>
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
    if (!btn || !textEl) return;

    if (type === 'continue_booking' && data) {
        window.selectedLabForBooking = data;
        btn.classList.add('is-continue-booking');
        textEl.textContent = 'Continue Booking';
        if (iconEl) iconEl.className = 'fa fa-arrow-right ms-1';
    } else {
        window.selectedLabForBooking = null;
        btn.classList.remove('is-continue-booking');
        textEl.textContent = 'Choose Lab';
        if (iconEl) iconEl.className = 'fa fa-arrow-right ms-1';
    }
}

function handleFloatingBarAction(btn) {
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

    redirectToChooseLab();
}

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function() {
    syncSelectionUI();
});
</script>
