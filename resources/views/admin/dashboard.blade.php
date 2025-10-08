{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('content')
    <div class="admin-container">
        <h2>Admin Dashboard</h2>
        
        {{-- These links point to routes we have defined in the admin group --}}
        <a href="{{ route('admin.add') }}" class="admin-btn btn-add"><i class="fa fa-plus"></i>Add Data</a>
        <a href="{{ route('admin.view') }}" class="admin-btn btn-view"><i class="fa fa-table"></i>View All Data</a>
        
        {{-- A secure logout form, styled to look like a button --}}
        <form action="{{ route('logout') }}" method="post" style="margin: 0;">
            @csrf
            <button type="submit" class="admin-btn btn-login"><i class="fa fa-sign-out-alt"></i>Logout</button>
        </form>
    </div>
@endsection