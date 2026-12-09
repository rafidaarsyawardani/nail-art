@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Pengajuan Pembatalan Reservasi</h2>

    <p>
        Reservasi ID: {{ $reservasi->id }}
    </p>

    <form action="{{ route('pembatalan.store', $reservasi->id) }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="alasan">Alasan Pembatalan</label>
            <textarea
                name="alasan"
                id="alasan"
                class="form-control"
                rows="4"
                required
            >{{ old('alasan') }}</textarea>

            @error('alasan')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-danger mt-3">
            Ajukan Pembatalan
        </button>

        <a href="{{ route('reservasi.show', $reservasi->id) }}"
            class="btn btn-secondary mt-3">
            Kembali
        </a>
    </form>
</div>
@endsection
