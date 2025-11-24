@extends('layout')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-10 relative overflow-hidden bg-cover bg-center bg-no-repeat min-h-screen"
        style="background-image: url('{{ asset('image/bg1.png') }}');">

        <div class="relative backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8 w-full max-w-md">

            <div class="text-center">
                <img src="{{ asset('image/HealthForce_LightMode.png') }}" class="mx-auto w-24 drop-shadow-xl"
                    alt="HealthForce Logo">

                <h2 class="mt-6 text-3xl font-extrabold text-white tracking-wide">
                    Welcome Back!
                </h2>
                <p class="mt-1 text-sm text-gray-200">
                    Sign in to continue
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
                        <label class="block text-sm font-medium text-gray-200">Password</label>
                        <a href="#" class="text-xs text-green-200 hover:text-white">Forgot Password?</a>
                    </div>

                    <input type="password" name="password" required
                        class="mt-1 w-full rounded-xl bg-white/20 text-white px-4 py-2.5 
                              placeholder-gray-300 outline-none focus:ring-2 
                              focus:ring-green-300 transition">
                </div>

                <button type="submit"
                    class="w-full py-3 bg-green-600 hover:bg-green-500 
                           text-white font-semibold rounded-xl transition 
                           shadow-lg hover:scale-[1.03]">
                    Sign In
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-200">
                Not a member?
                <a href="{{ url('/register') }}" class="font-semibold text-white hover:text-green-300">
                    Create an account
                </a>
            </p>

        </div>
    </div>
@endsection
