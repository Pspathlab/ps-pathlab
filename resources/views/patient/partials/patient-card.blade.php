<label class="patient-card">
    <input type="radio" name="patient" value="{{ $patient->id }}">

    <div>
        <div class="fw-bold">
            {{ $patient->name }}
            <span class="badge">Self</span>
        </div>

        <div class="text-muted mb-1">
            Age: {{ $patient->age }} yrs
        </div>

        {{-- TESTS (hidden initially) --}}
        @if(session('cart'))
            <div class="selected-tests mt-2" style="display:none">
                <ul class="fw-semibold mb-0 ps-3" style="font-size:13px">
                    @foreach(session('cart') as $item)
                        <li>✔ {{ $item['name'] }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</label>
