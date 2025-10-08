{{-- resources/views/result.blade.php --}}
@extends('layouts.app')

@section('content')
    <a href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" width="150" alt="The Legit Luxury Logo"></a>
    <p><b>The Luxury Legit&reg; operates independently and is not associated with any brands it authenticates</b></p>
    <div style="padding: 10px"></div>

    <!-- Loader -->
    <div id="loader">
        <img src="{{ asset('images/loading.gif') }}" alt="Loading...">
    </div>

    <!-- Result box -->
    <div class="result-box" style="display: none;">
        <h2>Outcome Result:</h2>

        @if ($product)
            <p class="verified">
                AUTHENTIC VERIFIED
                <img src="{{ asset('images/tick-sign.png') }}" width="18" style="vertical-align:middle" alt="Verified">
            </p>
            <p><strong>Designer Brand:</strong> {{ $product->designer_brand }}</p>
            <p><strong>Model Number:</strong> {{ $product->model_number }}</p>
            <p><strong>Country of Origin:</strong> {{ $product->country_of_origin }}</p>
            <p><strong>Manufactured Year:</strong> {{ $product->manufactured_in }}</p>
        @else
            <p class="invalid">CODE INVALID ❌</p>
            <p>The serial number '<strong>{{ $searchedCode }}</strong>' was not found in our database.</p>
        @endif

        <div style="text-align: center; margin-top: 20px;">
             <a href="{{ route('home') }}" style="text-decoration: none; color: #3C1F1B;">&larr; Search Again</a>
        </div>
    </div>

    {{-- Include the reusable partials --}}
    @include('partials._what_we_authenticate')
    @include('partials._why_us')
    @include('partials._footer')

@endsection

@push('scripts')
<script>
    // Show loader for a few seconds then reveal the result
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            document.getElementById("loader").style.display = "none";
            document.querySelector(".result-box").style.display = "inline-block";
        }, 3000); // 3-second delay
    });
</script>
@endpush