@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h3>Edit Profile</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Penting: ini agar route PUT bisa dijalankan -->

        <div class="mb-3">
            <label for="full_name" class="form-label">Naran Kompletu</label>
            <input type="text" name="full_name" id="full_name"
                   class="form-control @error('full_name') is-invalid @enderror"
                   value="{{ old('full_name', $profile->full_name ?? '') }}" required>
            @error('full_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Telefón</label>
            <input type="text" name="phone" id="phone"
                   class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $profile->phone ?? '') }}">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Adresa</label>
            <input type="text" name="address" id="address"
                   class="form-control @error('address') is-invalid @enderror"
                   value="{{ old('address', $profile->address ?? '') }}">
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="birth_date" class="form-label">Data Moris</label>
            <input type="date" name="birth_date" id="birth_date"
                   class="form-control @error('birth_date') is-invalid @enderror"
                   value="{{ old('birth_date', $profile->birth_date ?? '') }}">
            @error('birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Sexu</label>
            <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                <option value="M" {{ (old('gender', $profile->gender ?? '') == 'M') ? 'selected' : '' }}>M</option>
                <option value="F" {{ (old('gender', $profile->gender ?? '') == 'F') ? 'selected' : '' }}>F</option>
            </select>
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Foto (opsional)</label>
            <input type="file" name="photo" id="photo"
                   class="form-control @error('photo') is-invalid @enderror">
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if(!empty($profile->photo))
                <img src="{{ asset('storage/' . $profile->photo) }}" alt="Foto"
                     style="max-width: 150px; margin-top: 10px;">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Rai</button>
    </form>
</div>
@endsection
