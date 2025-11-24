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
        <nav class="flex flex-1 justify-between items-center p-3 bg-[#194738]">
            <div class="flex items-center gap-2">
                <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt="" class="w-15">
                <p class="text-xl font-semibold text-white">Health Force</p>
            </div>
            <ul class="flex gap-5 p-4 font-semibold text-white">
                <li>
                    <a href="{{ url('/home') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('/home') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        HOME
                    </a>
                </li>

                <li>
                    <a href="{{ url('/about') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300
                        {{ Request::is('about') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        ABOUT
                    </a>
                </li>

                <li>
                    <a href="{{ url('/services') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('services') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        SERVICES
                    </a>
                </li>

                <li>
                    <a href="{{ url('/contact') }}"
                        class="font-bold px-3 py-1 rounded-lg transition-all duration-300 
                        {{ Request::is('contact') ? 'bg-white text-[#194738]' : 'hover:bg-white hover:text-[#194738]' }}">
                        CONTACT
                    </a>
                </li>
            </ul>
            <a href="{{ url('/profile') }}" class="flex gap-3">
                <p class="my-auto text-white text-lg font-semibold">Account Name</p>
                <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt="" class="w-12">
            </a>
        </nav>

        <div class="my-10 mx-25">
            <p class="text-3xl txt-color mb-5 font-bold">My Profile</p>
            <div class="p-5 bg-[#194738] rounded-lg shadow-2xl mb-6">
                <div class="flex gap-4 border border-gray-200 p-5 rounded-lg">
                    <div class="relative group w-25 h-25">
                        <img src="{{ asset('image/HealthForce_LightMode.png') }}" alt="Profile Picture"
                            class="w-25 h-25 object-cover rounded-full">

                        <button onclick="openModal()"
                            class="absolute inset-0 bg-gray-500/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full flex items-center justify-center cursor-pointer">
                            <i class="fa-solid fa-pencil fa-xl text-gray-100"></i>
                        </button>
                    </div>


                    <div class="block my-auto">
                        <div class="mb-4">
                            <p class="text-white text-lg font-semibold">example@example.com</p>
                            <p class="text-gray-200/80">Jakarta, Indonesia</p>
                        </div>
                        <p class="text-gray-200/40 text-xs">*You can change your profile picture</p>
                    </div>
                </div>
            </div>


            <div class="p-5 bg-[#194738] rounded-lg shadow-2xl mb-6">
                <div class="gap-4 border border-gray-200 p-5 rounded-lg">
                    <p class="text-white text-lg font-semibold mb-10">Personal Information</p>
                    <form action="{{ url('/profile/create') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-3 gap-10 text-white">
                            <div>
                                <p class="font-semibold">Full Name</p>
                                <input type="text" class="w-full p-2 mt-1 border rounded-lg" placeholder="John Doe">
                            </div>
                            <div>
                                <p class="font-semibold">Gender</p>
                                <select id="Gender" class="w-full p-2 mt-1 border rounded-lg">
                                    <option selected disabled>== Select Gender ==</option>
                                    <option value="Male" class="text-black">Male</option>
                                    <option value="Female" class="text-black">Female</option>
                                </select>
                            </div>
                            <div>
                                <p class="font-semibold">Age</p>
                                <input type="text" class="w-full p-2 mt-1 border rounded-lg" placeholder="21">
                            </div>
                            <div>
                                <p class="font-semibold">Allergies</p>
                                <input type="text" class="w-full p-2 mt-1 border rounded-lg" placeholder="Seafood">
                            </div>
                            <div>
                                <p class="font-semibold">Height</p>
                                <input type="text" class="w-full p-2 mt-1 border rounded-lg" placeholder="165">
                            </div>
                            <div class="mb-5">
                                <p class="font-semibold">Past Medical History</p>
                                <input type="text" class="w-full p-2 mt-1 border rounded-lg" placeholder="Astmha">
                            </div>
                        </div>
                        <button type="submit"
                            class="bg-green-700 py-2 px-5 text-white rounded-lg font-semibold hover:bg-green-600 hover:scale-105 transform transition-all duration-300 shadow-lg">
                            Submit
                        </button>
                    </form>
                </div>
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

    {{-- bagian modalnya --}}
    <div id="modal-profile" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden">
        <div class="bg-white w-[500px] p-6 rounded-2xl shadow-2xl animate-fade-in">
            <h2 class="text-2xl font-bold text-[#194738] mb-4">Profile Picutre</h2>
            {{-- valuenya data yg sblmnya diinput --}}
            <form action="{{ url('/profile/update') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="file_input"
                        class="w-full flex items-center justify-center gap-2 p-2 border rounded-lg cursor-pointer bg-gray-100 hover:bg-gray-200 transition">
                        <i class="fa-solid fa-download text-gray-500"></i>
                        <span class="text-gray-700">Upload Image</span>
                    </label>

                    <input type="file" id="file_input" class="hidden">
                </div>


                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Cancel</button>
                    <button class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-500">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modal-profile').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal-profile').classList.add('hidden');
        }
    </script>
@endsection
