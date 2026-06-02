@extends('layout.app')
@section('title', 'Produk')
@section('content') 

@php

    $produk = [ 
        [
        "nama" => "ASUS ROG", 
        "deskripsi" => "Laptop gaming terbaik",
        "harga" => "Rp 15.000.000",
        "gambar" => "images/asus rog.jpg",
        ],

        [
        "nama" => "Acer Aspire", 
        "deskripsi" => "Cocok untuk pelajar",
        "harga" => "Rp 8.000.000",
        "gambar" => "images/acer aspire.jpg",
        ], 

        [
        "nama" => "Lenovo IdeaPAd", 
        "deskripsi" => "Desain elegan dan modern",
        "harga" => "Rp 10.000.000",
        "gambar" => "images/Lenovo IdeaPAd.jpg",
        ], 
    ];
@endphp

<h2 class="mb-4">
    Daftar Produk 
</h2>
<div class="row">
    @foreach($produk as $item)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="{{ asset($item['gambar']) }}"
             class="card-img-top"
             style="height: 250px; object-fit: cover;">
             
            <div class="card-body text-center"> 
                <h4>{{ $item['gambar'] }}</h4>
                <p>{{ $item['deskripsi'] }}</p>
                <h5 class="text-success">{{ $item['harga'] }}</h5>

                <button class="btn btn-primary mt-2">
                    Beli Sekarang
                </button>
            </div>
        </div>
    </div> 
@endforeach    
</div>
@endsection