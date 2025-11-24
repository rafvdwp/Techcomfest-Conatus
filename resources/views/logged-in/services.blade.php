@extends('layout')

@section('content')
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slide-left {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slide-right {
            from {
                opacity: 0;
                transform: translateX(40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }

        .animate-slide-left {
            animation: slide-left 1s ease-out;
        }

        .animate-slide-right {
            animation: slide-right 1s ease-out;
        }
    </style>

    <div>
        <nav class="flex flex-1 justify-between items-center p-3 bg-[#194738] shadow-xl backdrop-blur-md">
            <div class="flex items-center gap-2">
                <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt=""
                    class="w-15 hover:scale-105 transition-transform duration-300">
                <p class="text-xl font-semibold text-white tracking-wide hover:text-gray-200 transition">
                    Health Force
                </p>
            </div>

            <ul class="flex gap-5 p-4 font-semibold text-white">
                <li>
                    <a href="{{ url('/home') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                    {{ Request::is('/home') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738] hover:shadow-lg' }}">
                        HOME
                    </a>
                </li>

                <li>
                    <a href="{{ url('/about') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                    {{ Request::is('about') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738] hover:shadow-lg' }}">
                        ABOUT
                    </a>
                </li>

                <li>
                    <a href="{{ url('/services') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                    {{ Request::is('services') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738] hover:shadow-lg' }}">
                        SERVICES
                    </a>
                </li>

                <li>
                    <a href="{{ url('/contact') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                    {{ Request::is('contact') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738] hover:shadow-lg' }}">
                        CONTACT
                    </a>
                </li>
            </ul>
            <a href="{{ url('/profile') }}" class="flex gap-3">
                <p class="my-auto text-white text-lg font-semibold">Account Name</p>
                <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt="" class="w-12">
            </a>
        </nav>

        <div class="w-full h-80 bg-cover bg-center bg-no-repeat shadiw-lg"
            style="background-image: url('{{ asset('image/bg3.png') }}');">
            <div class="relative flex w-full px-10">

                <div class="w-1/3 animate-slide-left">
                    <h1 class="text-5xl font-semibold text-white ml-25 mb-2 mt-30 drop-shadow-lg">
                        Our Services
                    </h1>

                    <div class="flex gap-2 ml-25">
                        <div class="border border-green-500 border-3 w-50"></div>
                        <div class="border border-green-700 border-3 w-17"></div>
                    </div>
                </div>

                <div class="mx-auto animate-slide-right">
                    <p
                        class="txt-color text-xl font-semibold mt-32 mr-10 border border-white border-3 
                          rounded-2xl px-6 py-4 bg-gray-100/80 shadow-lg backdrop-blur-sm
                          hover:shadow-2xl hover:scale-[1.03] transition-all duration-300">
                        <i>"Your life does not get better by chance, it gets better by change."</i>
                        - Jim Rohn
                    </p>
                </div>

            </div>
        </div>

        <div class="py-15 space-y-6 animate-fade-in">
            <div>
                <a href="{{ url('/meal-planner') }}"
                    class="px-10 py-5 mx-20 flex gap-10 justify-center
                       bg-[#194738] rounded-3xl shadow-lg backdrop-blur-sm
                       hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.03] 
                       transition-all duration-300">

                    <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt=""
                        class="w-50 hover:rotate-6 transition-transform duration-500">

                    <div class="my-auto">
                        <h2 class="text-3xl text-white font-bold mb-2 drop-shadow-lg">Meal Planner</h2>
                        <p class="text-white text-lg">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae labore repudiandae doloribus
                            tenetur earum eveniet hic exercitationem repellendus at repellat.
                        </p>
                    </div>
                </a>
            </div>

            <div>
                <a href="{{ url('/meal-detector') }}"
                    class="px-10 py-5 mx-20 my-7 flex gap-10 justify-center
                       bg-[#194738] rounded-3xl shadow-lg backdrop-blur-sm
                       hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.03] 
                       transition-all duration-300">

                    <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt=""
                        class="w-50 hover:rotate-6 transition-transform duration-500">

                    <div class="my-auto">
                        <h2 class="text-3xl text-white font-bold mb-2 drop-shadow-lg">Meal Detector</h2>
                        <p class="text-white text-lg">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae labore repudiandae doloribus
                            tenetur earum eveniet hic exercitationem repellendus at repellat.
                        </p>
                    </div>
                </a>
            </div>

            <div>
                <a href="{{ url('/meal-tracker') }}"
                    class="px-10 py-5 mx-20 flex gap-10 justify-center
                       bg-[#194738] rounded-3xl shadow-lg backdrop-blur-sm
                       hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.03] 
                       transition-all duration-300">

                    <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt=""
                        class="w-50 hover:rotate-6 transition-transform duration-500">

                    <div class="my-auto">
                        <h2 class="text-3xl text-white font-bold mb-2 drop-shadow-lg">Meal Tracker</h2>
                        <p class="text-white text-lg">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Vitae labore repudiandae doloribus
                            tenetur earum eveniet hic exercitationem repellendus at repellat.
                        </p>
                    </div>
                </a>
            </div>
        </div>

        <div class="w-full overflow-hidden leading-none -mt-20">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="w-full h-auto">
                <path class="wave" fill="#194738"
                    d="M0,224L60,218.7C120,213,240,203,360,176C480,149,600,107,720,117.3C840,128,960,192,1080,197.3C1200,203,1320,149,1380,122.7L1440,96V320H0Z">
                </path>
            </svg>
        </div>

        <footer class="bg-[#194738] text-white py-10 px-8">
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <h2 class="text-2xl font-bold mb-3">Health Force</h2>
                    <p class="text-gray-200">
                        Your trusted partner in health management. Stay healthy with us.
                    </p>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-3">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="hover:text-gray-300">Home</a></li>
                        <li><a href="/about" class="hover:text-gray-300">About</a></li>
                        <li><a href="/services" class="hover:text-gray-300">Services</a></li>
                        <li><a href="/contact" class="hover:text-gray-300">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-3">Contact</h3>
                    <p>Email: example@gmail.com</p>
                    <p>Phone: +62 812-0000-0000</p>
                    <p>Location: Jakarta, Indonesia</p>
                </div>

            </div>

            <div class="text-center mt-10 text-gray-300">
                © 2025 Health Force — All Rights Reserved
            </div>
        </footer>
    </div>
@endsection