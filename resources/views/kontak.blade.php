@extends('layout.app')
@section('title', 'Kontak')
@section('content')
<div clss="card shadow p-4">
    <h2 class="mb-4">
        Hubungi Kami
    </h2>
    <form>
        <div class="mb-3">
            <label>
                Nama
            </label>
            <input type="email"
            class="form-control">
        </div>
        <div class="mb-3">
            <label>
                Email
            </label>
            <input type="email"
            class="form-control">
        </div>
        <div class="mb-3">
            <label>
                Pesan
            </label>
            <textarea class="form-control"></textarea>
        </div>
        <button class="btn btn-success">
            Kirim
        </button>
    </form>
</div>
@endsection