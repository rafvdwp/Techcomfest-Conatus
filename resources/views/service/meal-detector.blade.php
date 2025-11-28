@extends('layout')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-10 bg-cover bg-center"
        style="background-image: url('{{ asset('image/bg4.png') }}');">
        <div
            class="relative backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8 w-full max-w-2xl">
            <div class="relative flex items-center justify-center mb-8">
                <a href="{{ url('/services') }}"><i class="fa-solid fa-arrow-left fa-2xl text-gray-200 absolute left-0 hover:text-gray-400 hover:scale-110 transition-all duration-300"></i></a>
                <p class="font-bold text-3xl text-white text-center">Detect Your Meal!</p>
            </div>
            <form method="POST" action="#" class="space-y-8">
                @csrf
                <div class="mb-4">
                    <label class="text-gray-200 font-semibold block mb-2">Choose Your Image</label>
                    <label for="file_input"
                        class="w-full flex items-center justify-center gap-2 p-2 border rounded-lg cursor-pointer bg-gray-100 hover:bg-gray-200 transition">
                        <i class="fa-solid fa-download text-gray-500"></i>
                        <span class="text-gray-700">Upload Image</span>
                    </label>

                    <input type="file" id="file_input" class="hidden">
                </div>

                <button type="submit"
                    class="w-full py-3 bg-green-600 hover:bg-green-500 text-white font-semibold rounded-xl transition shadow-lg hover:scale-[1.03]">
                    Submit
                </button>
            </form>
        </div>
    </div>
@endsection
