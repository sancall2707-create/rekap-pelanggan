@extends('layouts.app')

@section('title', 'Reset Password')
@section('page-title', 'Reset Password Pengguna')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Pengguna</a></li>
    <li class="breadcrumb-item active">Reset Password</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-key mr-1"></i> Reset Password: {{ $user->name }}</h3>
            </div>
            <form action="{{ route('admin.users.reset-password.post', $user->id) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="callout callout-warning">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Reset password akan mengubah password pengguna <strong>{{ $user->name }}</strong>.
                    </div>
                    <div class="form-group">
                        <label>Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-danger"><i class="fas fa-key mr-1"></i> Reset Password</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary ml-2"><i class="fas fa-times mr-1"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
