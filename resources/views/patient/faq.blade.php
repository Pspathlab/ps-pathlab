@extends('patient.layouts.app')

@section('content')
<div class="container my-5">

    <h2 class="mb-4">Frequently Asked Questions</h2>

    <div class="accordion" id="faqAccordion">

        @foreach ($faqs as $i => $faq)
        <div class="accordion-item">
            
            <h2 class="accordion-header" id="heading{{ $i }}">
                <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $i }}">
                    {{ $faq->question }}
                </button>
            </h2>

            <div id="collapse{{ $i }}" class="accordion-collapse collapse"
                 data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    {!! $faq->answer !!}
                </div>
            </div>

        </div>
        @endforeach

    </div>
</div>
@endsection
