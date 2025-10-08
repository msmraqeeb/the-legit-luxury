{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('content')
    <a href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" width="150" alt="The Legit Luxury Logo"></a>
    <p><b>The Luxury Legit&reg; operates independently and is not associated with any brands it authenticates</b></p>
    <div style="padding: 10px"></div>
    <h3 style="margin-bottom: 5px;">Search With Serial Number</h3>
    
    {{-- The form now points to our named route --}}
    <form action="{{ route('search.result') }}" method="get">
        <div class="search-wrapper">
            <i class="fa fa-search"></i>
            <input type="text" name="code" placeholder="Enter Serial Number" required>
        </div>
    </form>
    
    <div style="padding: 10px"></div>
    <h2>HOW IT WORKS?</h2>
    <p style="margin-bottom: -15px;" class="padd"><b>1. Find the serial number of your luxury item.</b></p>
    <p style="margin-bottom: -15px;" class="padd"><b>2. Type the serial number in our search engine.</b></p>
    <p style="margin-bottom: -15px;" class="padd"><b>3. Do not use any special character or '_' space between the serial number.</b></p>
    <div style="padding: 10px"></div>
    <h3>What we authenticate?</h3>
    <div class="container">
        <div class="icon-item">
            <i class="fa-solid fa-bag-shopping"></i>
            <span class="text">Handbags</span>
        </div>
        <div class="icon-item">
            <i class="fa-solid fa-shirt"></i>
            <span class="text">Clothing</span>
        </div>
        <div class="icon-item">
            <i class="fa-solid fa-shoe-prints"></i>
            <span class="text">Shoes</span>
        </div>
        <div class="icon-item">
            <i class="fa-solid fa-gem"></i>
            <span class="text">Jewelry</span>
        </div>
        <div class="icon-item">
            <i class="fa-solid fa-clock"></i>
            <span class="text">Watches</span>
        </div>
        <div class="icon-item">
            <i class="fa-solid fa-glasses"></i>
            <span class="text">Eyewear</span>
        </div>
    </div>
    <div style="padding: 10px"></div>
    <h3>Why The Legit Luxury</h3>
    <div class="container">
        <div class="icon-item-1">
            <i class="fa-brands fa-space-awesome"></i>
            <span class="text"><b>Proven accuracy</b><br>
                Trusted &gt;99.3% authentication accuracy rate</span>
        </div>
        <div class="icon-item-1">
            <i class="fa-solid fa-shield-halved"></i>
            <span class="text"><b>Global trust</b><br>
                Relied on by over 100K users worldwide</span>
        </div>
        <div class="icon-item-1">
            <i class="fa-solid fa-list-check"></i>
            <span class="text"><b>Coverage</b><br>
                Authenticate 550+ brands across luxury, hype & beauty;</span>
        </div>
    </div>
    <div style="padding: 10px"></div>
    <div style="background-color:#3C1F1B; width: 100%">
        <footer>
            <div class="trust">Trusted by industry leaders</div>
            <div class="note">Legit Luxury is trusted by resellers, collectors, and businesses worldwide</div>
            <img src="{{ asset('images/footer-logos.png') }}" style="width: 70%" alt="Footer Logos">
        </footer>
    </div>
@endsection