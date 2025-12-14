@extends('layouts.app')

@section('content')

@php
    $genderArray = ['Male', 'Female'];
    $provinceArray = ['Kirkuk', 'Baghdad', 'Basra', 'Erbil'];
@endphp

<div class="container" style="padding-top: 3%;">

{{-- Success Message --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PUT')

    {{-- NAME --}}
    <div class="form-group">
        <label>Name</label>
        <input type="text" class="form-control" name="name" value="{{ $user->name }}">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- PHONE - USER ENTERS ONLY 10 DIGITS --}}
    <div class="form-group">
        <label>Phone (Iraq)</label>

        <div class="input-group">
            <span class="input-group-text">+964</span>

            <input type="text"
                   class="form-control"
                   name="phone_raw"
                   placeholder="7701234567"
                   value="{{ old('phone_raw', $user->profile->phone ? substr($user->profile->phone, 4) : '') }}">
        </div>

        @error('phone_raw') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- FACEBOOK --}}
    <div class="form-group">
        <label>Facebook</label>
        <input type="text" class="form-control" name="facebook" value="{{ $user->profile->facebook }}">
        @error('facebook') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- GENDER --}}
    <div class="form-group">
        <label>Gender</label>
        <select class="form-control" name="gender">
            @foreach ($genderArray as $item)
                <option value="{{ $item }}" {{ $user->profile->gender == $item ? 'selected' : '' }}>{{ $item }}</option>
            @endforeach
        </select>
        @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- PROVINCE --}}
    <div class="form-group">
        <label>Province</label>
        <select class="form-control" name="province">
            @foreach ($provinceArray as $item)
                <option value="{{ $item }}" {{ $user->profile->province == $item ? 'selected' : '' }}>{{ $item }}</option>
            @endforeach
        </select>
        @error('province') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- BIO --}}
    <div class="form-group">
        <label>Bio</label>
        <textarea class="form-control" name="bio" rows="3">{{ $user->profile->bio }}</textarea>
        @error('bio') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- PASSWORD --}}
    <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" name="password">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- CONFIRM PASSWORD --}}
    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" class="form-control" name="confirm_password">
        @error('confirm_password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- SUBMIT --}}
    <div class="form-group">
        <button type="submit" class="btn btn-success">Update</button>
    </div>

</form>
</div>

@endsection
