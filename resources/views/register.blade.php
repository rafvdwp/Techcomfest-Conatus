@extends('layout')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10 relative overflow-hidden bg-cover bg-center bg-no-repeat min-h-screen" style="background-image: url('{{ asset('image/bg1.png') }}');">

        <div class="relative backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8 w-full max-w-md">

            <div class="text-center">
                <img src="{{ asset('image/HealthForce_LightMode.png') }}"
                    class="mx-auto w-24 drop-shadow-xl" alt="HealthForce Logo">

                <h2 class="mt-6 text-3xl font-extrabold text-white tracking-wide">
                    New Account!
                </h2>
                <p class="mt-1 text-sm text-gray-200">
                    Welcome, Create Your New Account First
                </p>
            </div>

            <form method="POST" action="#" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-200">Email Address</label>
                    <input type="email" name="email" required
                        class="mt-1 w-full rounded-xl bg-white/20 text-white px-4 py-2.5 
                              placeholder-gray-300 outline-none focus:ring-2 
                              focus:ring-green-300 transition">
                </div>

                <div>
                    <div class="flex justify-between items-center">
                        <label class="block text-sm font-medium text-gray-200">New Password</label>
                    </div>

                    <input type="password" name="password" required
                        class="mt-1 w-full rounded-xl bg-white/20 text-white px-4 py-2.5 
                        placeholder-gray-300 outline-none focus:ring-2 
                        focus:ring-green-300 transition">
                </div>

                <div>
                    <div class="flex justify-between items-center">
                        <label class="block text-sm font-medium text-gray-200">Confirm Password</label>
                    </div>

                    <input type="password" name="confirm_password" required
                        class="mt-1 w-full rounded-xl bg-white/20 text-white px-4 py-2.5 
                              placeholder-gray-300 outline-none focus:ring-2 
                              focus:ring-green-300 transition">
                </div>

                <button type="submit"
                    class="w-full py-3 bg-green-500 hover:bg-green-400 
                           text-white font-semibold rounded-xl transition 
                           shadow-lg hover:shadow-green-300/40 hover:scale-[1.03]">
                    Create
                </button>
            </form>
        </div>
    </div>
@endsection
