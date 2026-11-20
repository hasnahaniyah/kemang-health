@extends('layouts.app')

@section('title', 'Ubah Password - KEMANG HEALTH')

@section('content')
<div class="page-heading">
    <div>
        <h1>Ubah Password</h1>
        <p>Perbarui password akun Anda secara berkala.</p>
    </div>
</div>

<div class="content-card" style="max-width: 650px">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="password_lama" required autocomplete="current-password">
        </div>

        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" required minlength="8" autocomplete="new-password">
            <small>Minimal 8 karakter.</small>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_baru_confirmation" required minlength="8" autocomplete="new-password">
        </div>

        <button type="submit" class="btn-add">Simpan Password</button>
    </form>
</div>
@endsection
