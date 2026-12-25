@extends('patient.layouts.app')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold mb-4">All Cities</h2>

    <div class="row">
        @foreach($cities as $city)
            <div class="col-md-3 col-6 mb-3">
                <div class="p-2 border rounded text-center">
                    {{ $city->name }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $cities->links() }}
    </div>

</div>
@endsection
