@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 text-black">

            {{-- Informasi Profil --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-semibold mb-4">Informasi Profil</h2>
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Ubah Password --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-semibold mb-4">Ubah Password</h2>
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Hapus Akun --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-semibold mb-4">Hapus Akun</h2>
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
@endsection
