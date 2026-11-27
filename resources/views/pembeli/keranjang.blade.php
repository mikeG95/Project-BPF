@extends('layouts.pembeli')

@section('content')

<div class="text-end mt-3">
    <h5>
        Total:
        <span class="text-primary">
            Rp{{ number_format($total, 0, ',', '.') }}
        </span>
    </h5>
</div>

<div class="text-end mt-3">
    <a href="{{ route('pembeli.checkout') }}"
       class="btn btn-success">
        Lanjut Checkout
    </a>
</div>

@endsection