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
        <nav class="flex flex-1 justify-between items-center p-4 bg-[#194738]">
            <div class="flex items-center gap-2">
                <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt="" class="w-15">
                <p class="text-xl font-semibold text-white">Health Force</p>
            </div>
            <ul class="flex gap-5 p-4 font-semibold text-white">
                <li>
                    <a href="{{ url('/') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('/') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        HOME
                    </a>
                </li>

                <li>
                    <a href="{{ url('/logged-out-about') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300
                        {{ Request::is('lo-about') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        ABOUT
                    </a>
                </li>

                <li>
                    <a href="{{ url('/login') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('#') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        SERVICES
                    </a>
                </li>

                <li>
                    <a href="{{ url('/logged-out-contact') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('lo-contact') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        CONTACT
                    </a>
                </li>
            </ul>
            <ul class="font-semibold txt-color">
                <li class="hover:scale-105 transition-all duration-300">
                    <a href="{{ url('/login') }}"
                        class="relative px-10 py-4 bg-white rounded-lg">
                        Get Started
                    </a>
                </li>
            </ul>
        </nav>

        <div class="w-full h-80 bg-cover bg-center bg-no-repeat"
            style="background-image: url('{{ asset('image/bg3.png') }}');">
            <div class="flex w-full">
                <div class="w-1/2 animate-slide-left">
                    <h1 class="text-5xl font-semibold text-white ml-25 mb-2 mt-30">About Us</h1>
                    <div class="flex gap-2">
                        <div class="border border-green-500 border-3 ml-25 w-35"></div>
                        <div class="border border-green-700 border-3 w-7"></div>
                    </div>
                </div>
                <div
                    class="flex mt-24 shadow-lg border border-white border-3 rounded-3xl px-6 py-4 bg-gray-100/80 w-1/2 mr-5 animate-slide-right hover:scale-105 hover:shadow-2xl transition-all duration-300">
                    <img src="{{ asset('image/UNJ.png') }}" alt="" class="h-auto w-35">
                    <p class="txt-color font-semibold text-lg mt-13 ml-7 mr-10">
                        This Website is created by a team named <i>Conatus</i> from Universitas Negeri Jakarta (UNJ).
                    </p>
                </div>
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4 py-12 animate-fade-in">
            <h2 class="text-3xl font-semibold mb-6 txt-color">Our Mission</h2>
            <p class="text-lg mb-8 txt-color">Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis
                aliquid
                nobis tenetur eligendi quia magnam dicta modi at cupiditate, incidunt corrupti officiis unde voluptate
                temporibus expedita accusamus quasi iste iusto commodi quas ex, aut consequatur dolorem. Ipsam iusto
                officia
                odio.
            </p>

            <h2 class="text-3xl font-semibold mb-6 txt-color">Our Vision</h2>
            <p class="text-lg mb-8 txt-color">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Inventore quasi,
                numquam vero distinctio porro laborum itaque pariatur neque impedit velit! At quas quibusdam minima,
                quam
                illo minus saepe assumenda, optio corrupti excepturi ex nobis quo, ullam alias corporis qui? Mollitia.
            </p>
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
