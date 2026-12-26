@extends('patient.layouts.app') 
@section('title', 'Select Lab') 
@section('content') 
<style>
    .location-box {
        font-size: 13px;
        color: #6c757d;
        background: #f8f9fa;
        padding: 6px 10px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .select-lab-btn.selected {
        background-color: #198754 !important; /* Bootstrap green */
        border-color: #198754 !important;
        color: #fff;
        cursor: default;
    }
</style>
<div class="container py-4"> 
    <h4 class="mb-4"> Available Labs for 
        <span class="text-primary">{{ $package->package_name }}</span> 
    </h4> @if($labs->isEmpty()) 
    <div class="alert alert-warning"> No labs available for this package. </div>
     @endif 
    <div class="row g-4"> 
        @foreach($labs as $row) 
        <div class="col-md-4 d-flex"> 
            <div class="card shadow-sm h-100 w-100 d-flex flex-column justify-content-between"> 
                <div class="card-body d-flex flex-column flex-grow-1 justify-content-between"> 
                    <div>
                        <h5 class="fw-bold">{{ $row->lab->name }}</h5> 
                        <p class="mb-1">
                            @if($row->service_type === 'Home Visit')
                                <span class="badge bg-success">🏠 Home Visit</span>
                            @elseif($row->service_type === 'Lab Visit')
                                <span class="badge bg-primary">🏥 Lab Visit</span>
                            @elseif($row->service_type === 'Both')
                                <span class="badge bg-success">🏠 Home Visit</span>
                                <span class="badge bg-primary">🏥 Lab Visit</span>
                            @endif
                        </p>

                        <div class="location-box mb-2">
                            <i class="bi bi-geo-alt-fill me-1"></i>
                            <span>
                                {{$row->lab->address}} – {{ $row->lab->pincode }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-auto pt-3 border-top">
                        <div class="mb-2">
                            <span class="fw-bold text-danger fs-5">
                                ₹{{ number_format($package->offer_price, 2) }}
                            </span>

                            @if($package->mrp_price > $package->offer_price)
                                <span class="text-muted text-decoration-line-through ms-2">
                                    ₹{{ number_format($package->mrp_price, 2) }}
                                </span>
                            @endif
                        </div>

                        <button type="button" class="btn btn-primary w-100 select-lab-btn fw-semibold" data-package-id="{{ $package->id }}" data-mapping-id="{{ $row->id }}" onclick="addPackageToCart({{ $package->id }}, {{ $row->id }}, this)">Select Lab</button>
                    </div>

                 </div> 
             </div> 
         </div> 
        @endforeach 
    </div> 
</div>

<script>
function addPackageToCart(packageId, mappingId, btn) {
    @guest('patient')
        // Save current URL as intended redirect URL
        localStorage.setItem("intended_url", window.location.href);
        // Redirect to login page
        window.location.href = "{{ route('patient.login') }}";
        return;
    @else
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';

        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                package_id: packageId,
                package_mapping_id: mappingId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update badge count
                document.querySelectorAll('.cartCountBadge').forEach(badge => {
                    badge.textContent = data.cart_count;
                });

                // Mark button as selected
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-success', 'selected');
                btn.textContent = 'Selected';
                
                // Redirect to cart
                window.location.href = "{{ route('cart.index') }}";
            } else if (data.conflict) {
                btn.disabled = false;
                btn.textContent = 'Select Lab';
                
                // Ask user to clear cart
                if (confirm(`Your cart already contains items from "${data.existing_lab}". Do you want to clear your cart and select "${data.new_lab}"?`)) {
                    clearCartAndAddPackage(packageId, mappingId, btn);
                }
            } else {
                btn.disabled = false;
                btn.textContent = 'Select Lab';
                alert(data.message || 'An error occurred.');
            }
        })
        .catch(err => {
            console.error(err);
            btn.disabled = false;
            btn.textContent = 'Select Lab';
            alert('Something went wrong.');
        });
    @endguest
}

function clearCartAndAddPackage(packageId, mappingId, btn) {
    fetch("{{ route('cart.clear') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            addPackageToCart(packageId, mappingId, btn);
        } else {
            alert('Failed to clear cart.');
        }
    });
}
</script>
 @endsection

