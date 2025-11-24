@extends('layout')

@section('content')
    <div class="relative bg-cover bg-center bg-no-repeat min-h-screen pb-40 overflow-hidden"
        style="background-image: url('{{ asset('image/bg2.png') }}');">
        <nav class="flex flex-1 justify-between items-center p-5">
            <div class="flex items-center gap-2">
                <img src="{{ asset('image/HealthForce_Logo.png') }}" alt="" class="w-15">
                <p class="text-xl font-semibold txt-color">Health Force</p>
            </div>
            <ul class="flex gap-5 font-semibold txt-color">
                <li>
                    <a href="{{ url('/') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('/') ? 'bg-[#194738] text-white' : 'hover:bg-[#194738] hover:text-white' }}">
                        HOME
                    </a>
                </li>

                <li>
                    <a href="{{ url('/logged-out-about') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('lo-about') ? 'bg-[#194738] text-white' : 'hover:bg-[#194738] hover:text-white' }}">
                        ABOUT
                    </a>
                </li>

                <li>
                    <a href="{{ url('/login') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('#') ? 'bg-[#194738] text-white' : 'hover:bg-[#194738] hover:text-white' }}">
                        SERVICES
                    </a>
                </li>

                <li>
                    <a href="{{ url('/logged-out-contact') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('lo-contact') ? 'bg-[#194738] text-white' : 'hover:bg-[#194738] hover:text-white' }}">
                        CONTACT
                    </a>
                </li>

            </ul>
            <ul class="font-semibold txt-color">
                <li class="animate-bounce">
                    <a href="{{ url('/login') }}"
                        class="relative px-10 py-4 bg-white rounded-lg
                          transition-all duration-300 ease
                          before:content-[''] before:absolute before:inset-0 before:bg-green-700 before:-rotate-5
                          before:rounded-lg before:-z-10 before:opacity-0 before:transition-all before:duration-700 before:ease
                          hover:before:opacity-100 hover:before:translate-x-1 hover:before:translate-y-1 hover:bg-[#194738] hover:text-white">
                        Get Started
                    </a>
                </li>
            </ul>
        </nav>

        <div class="flex flex-col txt-color justify-center mt-25 ml-23">
            <h1 class="text-5xl font-bold mb-6">Welcome to Health Force!!</h1>
            <p id="typingText" class="text-xl mb-6 max-w-3xl font-semibold">
                Your trusted partner in health management. Join us to take control of your well-being with personalized care
                and support.
            </p>

            <a href="{{ url('/login') }}"
                class="px-5 py-2 bg-white max-w-43 mb-10 font-semibold text-xl rounded-lg
                  transition-all duration-300 ease-in-out 
                  hover:bg-[#194738] hover:text-white hover:scale-110">
                Join Us Now!
            </a>

            <div class="relative w-full max-w-lg overflow-hidden rounded-2xl shadow-lg">
                <div id="slider" class="flex transition-transform duration-700 ease-in-out">
                    <img src="{{ asset('image/footage1.jpg') }}" alt="Footage 1" class="w-full flex-shrink-0">
                    <img src="{{ asset('image/footage1.jpg') }}" alt="Footage 1" class="w-full flex-shrink-0">
                    <img src="{{ asset('image/footage1.jpg') }}" alt="Footage 1" class="w-full flex-shrink-0">
                    <img src="{{ asset('image/footage1.jpg') }}" alt="Footage 2" class="w-full flex-shrink-0">
                    <img src="{{ asset('image/footage1.jpg') }}" alt="Footage 3" class="w-full flex-shrink-0">
                </div>

                <button id="prev"
                    class="absolute top-1/2 left-3 -translate-y-1/2 bg-white/70 text-[#194738] rounded-full p-2 hover:bg-white transition">
                    &#10094;
                </button>
                <button id="next"
                    class="absolute top-1/2 right-3 -translate-y-1/2 bg-white/70 text-[#194738] rounded-full p-2 hover:bg-white transition">
                    &#10095;
                </button>
            </div>
        </div>
    </div>

    <div class="py-15 bg-[#194738] w-full">
        <p class="text-5xl text-white font-semibold ml-10 w-1/2">About Us</p>
        <div class="flex justify-between">
            <p class="text-sm text-gray-100 opacity-40 ml-10"> &copy; Conatus - State University of Jakarta</p>
            <p class="text-2xl text-white max-w-3xl">Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita,
                velit
                obcaecati!</p>
        </div>
        <div class="flex text-center justify-center mt-10 gap-23 text-white">
            <div
                class="py-5 px-25 border border-2 border-white rounded-lg mt-5 hover:bg-white hover:text-[#194738] transition-colors duration-300">
                <p class="text-xl font-semibold">Test</p>
                <span class="text-sm opacity-50">Test Text</span>
            </div>
            <div
                class="py-5 px-25 border border-2 border-white rounded-lg mt-5 hover:bg-white hover:text-[#194738] transition-colors duration-300">
                <p class="text-xl font-semibold">Test</p>
                <span class="text-sm opacity-50">Test Text</span>
            </div>
            <div
                class="py-5 px-25 border border-2 border-white rounded-lg mt-5 hover:bg-white hover:text-[#194738] transition-colors duration-300">
                <p class="text-xl font-semibold">Test</p>
                <span class="text-sm opacity-50">Test Text</span>
            </div>
            <div
                class="py-5 px-25 border border-2 border-white rounded-lg mt-5 hover:bg-white hover:text-[#194738] transition-colors duration-300">
                <p class="text-xl font-semibold">Test</p>
                <span class="text-sm opacity-50">Test Text</span>
            </div>
        </div>
    </div>

    <div class="py-15 bg-gray-100">
        <div class="absolute overflow-hidden spin1">
            <svg width="250" height="250" viewBox="-27.875 -27.875 278.75 278.75" version="1.1"
                xmlns="http://www.w3.org/2000/svg">
                <circle r="101.5" cx="111.5" cy="111.5" fill="transparent" stroke="#e0e0e0" stroke-width="1">
                </circle>
                <circle r="101.5" cx="111.5" cy="111.5" stroke="#194738" stroke-width="25" stroke-linecap="round"
                    stroke-dashoffset="96px" fill="transparent" stroke-dasharray="638.4200000000001px"></circle>
                <text x="70px" y="128px" fill="#6bdba7" font-size="52px" font-weight="bold"
                    style="transform:rotate(90deg) translate(0px, -219px)"></text>
            </svg>
        </div>

        <div class="absolute overflow-hidden ml-200 mt-7 spin3">
            <svg width="223" height="223" viewBox="-27.875 -27.875 278.75 278.75" version="1.1"
                xmlns="http://www.w3.org/2000/svg">
                <circle r="101.5" cx="111.5" cy="111.5" fill="transparent" stroke="#e0e0e0" stroke-width="1">
                </circle>
                <circle r="101.5" cx="111.5" cy="111.5" stroke="#194738" stroke-width="25"
                    stroke-linecap="round" stroke-dashoffset="96px" fill="transparent"
                    stroke-dasharray="638.4200000000001px"></circle>
                <text x="70px" y="128px" fill="#6bdba7" font-size="52px" font-weight="bold"
                    style="transform:rotate(90deg) translate(0px, -219px)"></text>
            </svg>
        </div>

        <div class="absolute ml-302 mt-35 overflow-hidden spin2">
            <svg width="250" height="250" viewBox="-31.25 -31.25 312.5 312.5" version="1.1"
                xmlns="http://www.w3.org/2000/svg">
                <circle r="115" cx="125" cy="125" fill="transparent" stroke="#e0e0e0" stroke-width="1">
                </circle>
                <circle r="115" cx="125" cy="125" stroke="#194833" stroke-width="27" stroke-linecap="round"
                    stroke-dashoffset="96px" fill="transparent" stroke-dasharray="722.2px"></circle>
                <text x="84px" y="142px" fill="#6bdba7" font-size="52px" font-weight="bold"
                    style="transform:rotate(90deg) translate(0px, -246px)"></text>
            </svg>
        </div>

        <p class="text-[#194738] text-5xl mb-15 font-bold text-center">Our Services</p>
        <div class="justify-center flex gap-10">
            <div
                class="relative max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm 
                transition-all duration-300 ease-in-out
                before:content-[''] before:absolute before:inset-0 before:bg-green-700 before:-rotate-3
                before:rounded-lg before:-z-10 before:opacity-0 before:transition-all before:duration-700 before:ease-in-out
                hover:before:opacity-100 hover:before:translate-x-1 hover:before:translate-y-1 hover:bg-[#194738] hover:text-white hover:shadow-lg hover:scale-[1.02]">

                <div class="flex text-center items-center gap-2 mb-3">
                    <i class="fa-solid fa-list-check text-2xl"></i>
                    <h5 class="text-xl font-bold">Meal Planner</h5>
                </div>

                <p class="mb-7">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste, libero?</p>

                <a href="{{ url('/services') }}"
                    class="px-5 py-3 bg-[#194738] text-white font-semibold rounded-lg 
                  transition-all duration-300 ease-in-out
                  hover:bg-white hover:text-[#194738]">
                    View More!
                </a>
            </div>
            <div
                class="relative max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm mx-8
                transition-all duration-300 ease-in-out
                before:content-[''] before:absolute before:inset-0 before:bg-green-700 before:-rotate-3
                before:rounded-lg before:-z-10 before:opacity-0 before:transition-all before:duration-700 before:ease-in-out
                hover:before:opacity-100 hover:before:translate-x-1 hover:before:translate-y-1 hover:bg-[#194738] hover:text-white hover:shadow-lg hover:scale-[1.02]">

                <div class="flex text-center items-center gap-2 mb-3">
                    <i class="fa-brands fa-searchengin text-2xl"></i>
                    <h5 class="text-xl font-bold">Meal Detector</h5>
                </div>

                <p class="mb-7">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste, libero?</p>

                <a href="{{ url('/services') }}"
                    class="px-5 py-3 bg-[#194738] text-white font-semibold rounded-lg 
                  transition-all duration-300 ease-in-out
                  hover:bg-white hover:text-[#194738]">
                    View More!
                </a>
            </div>
            <div
                class="relative max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm 
                transition-all duration-300 ease-in-out
                before:content-[''] before:absolute before:inset-0 before:bg-green-700 before:-rotate-3
                before:rounded-lg before:-z-10 before:opacity-0 before:transition-all before:duration-700 before:ease-in-out
                hover:before:opacity-100 hover:before:translate-x-1 hover:before:translate-y-1 hover:bg-[#194738] hover:text-white hover:shadow-lg hover:scale-[1.02]">

                <div class="flex text-center items-center gap-2 mb-3">
                    <i class="fa-solid fa-chart-simple text-2xl"></i>
                    <h5 class="text-xl font-bold">Meal Tracker</h5>
                </div>

                <p class="mb-7">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste, libero?</p>

                <a href="{{ url('/services') }}"
                    class="px-5 py-3 bg-[#194738] text-white font-semibold rounded-lg 
                  transition-all duration-300 ease-in-out
                  hover:bg-white hover:text-[#194738]">
                    View More!
                </a>
            </div>
        </div>
    </div>

    <div class="py-20 bg-gray-100">
        <div class="text-center py-21 bg-[#194738] mx-40 rounded-3xl shadow-lg">
            <p class="text-white text-5xl font-semibold">It's Time to Change Your Life Today!</p>
            <p class="text-white text-lg mt-5 max-w-3xl mx-auto">Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                Ea aperiam eius tempore quam voluptates asperiores.</p>
            <a href="{{ url('/contact') }}"
                class="inline-block mt-10 py-3 px-6 bg-white text-[#194738] rounded-lg font-semibold hover:text-white hover:bg-green-700 hover:shadow-lg hover:scale-110 transform-all duration-200 ease-out">Contact Us</a>
        </div>
    </div>

    <div class="w-full overflow-hidden leading-none bg-gray-100 -mt-20">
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


    <script>
        const slider = document.getElementById('slider');
        const slides = slider.children;
        const totalSlides = slides.length;
        let index = 0;

        function showSlide(i) {
            index = (i + totalSlides) % totalSlides;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }

        document.getElementById('prev').addEventListener('click', () => showSlide(index - 1));
        document.getElementById('next').addEventListener('click', () => showSlide(index + 1));

        setInterval(() => showSlide(index + 1), 4000);

        const typingText = document.getElementById('typingText');
        const text = typingText.textContent;
        typingText.textContent = '';
        let charIndex = 0;

        function type() {
            if (charIndex < text.length) {
                typingText.textContent += text.charAt(charIndex);
                charIndex++;
                setTimeout(type, 25);
            }
        }
        type();
    </script>
@endsection