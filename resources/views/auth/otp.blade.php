@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md bg-white p-6 rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4 text-center">Verifikasi OTP</h1>

        {{-- Demo OTP tampilkan langsung --}}
        <div class="bg-yellow-100 text-yellow-800 p-2 rounded mb-4">
            OTP Anda: <b>{{ $otp }}</b>
        </div>

        <form action="{{ route('verify.otp') }}" method="POST">
            @csrf
            <input type="hidden" name="nisn" value="{{ $nisn }}">

            <div class="mb-4">
                <label for="otp" class="block text-gray-700">Masukkan OTP</label>
                <input type="text" name="otp" id="otp"
                       class="w-full border rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-green-500"
                       required>
                @error('otp') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">
                Verifikasi
            </button>
        </form>
    </div>
</div>
@endsection
