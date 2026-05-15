@extends('layouts.index')
@section('content')
<div class="card">
    <div class="card-body">
        <br />
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h5 class="card-title">Form Staff</h5>

        <form class="row g-3" method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="col-md-12">
                <label class="form-label">NIP</label>
                <input type="text" class="form-control" name="nip" value="{{ old('nip') }}" placeholder="NIP">
                @error('nip')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" placeholder="Nama Staff">
                @error('nama')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Jenis Kelamin</label>
                @foreach($ar_gender as $g)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" value="{{ $g }}" {{ old('gender') == $g ? 'checked' : '' }}>
                        <label class="form-check-label">{{ $g }}</label>
                    </div>
                @endforeach
                @error('gender')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" cols="50" rows="5" placeholder="Alamat Staff">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Email">
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Foto</label>
                <input type="file" class="form-control" name="foto">
                @error('foto')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                <a href="{{ url('/staff') }}" class="btn btn-secondary btn-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
