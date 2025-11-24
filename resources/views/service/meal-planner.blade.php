@extends('layout')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-10 relative overflow-hidden bg-cover bg-center bg-no-repeat min-h-screen"
        style="background-image: url('{{ asset('image/bg1.png') }}');">

        <div class="relative backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8 w-full max-w-lg">

            <p class="text-center font-bold text-3xl text-white">Plan Your Meal!</p>

            <form method="POST" action="#" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-200">Email Address</label>
                    <input type="type" name="type" required
                        class="mt-1 w-full rounded-xl bg-white/20 text-white px-4 py-2.5 
                              placeholder-gray-300 outline-none focus:ring-2 
                              focus:ring-green-300 transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-200">Password</label>
                    <input type="type" name="type" required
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
        </div>
    </div>
@endsection
