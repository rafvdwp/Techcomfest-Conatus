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

                        <button onclick="openModalProfile()"
                            class="absolute inset-0 bg-gray-500/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-full flex items-center justify-center cursor-pointer">
                            <i class="fa-solid fa-pencil fa-xl text-gray-100"></i>
                        </button>
                    </div>

                    <div class="block my-auto">
                        <p class="text-white text-lg font-semibold">example@example.com</p>
                        <p class="text-gray-200/80">Jakarta, Indonesia</p>
                    </div>
                </div>
            </div>

            <div class="p-5 bg-[#194738] rounded-lg shadow-2xl mb-6">
                <div class="gap-4 border border-gray-200 p-5 rounded-lg">
                    <div class="flex gap-4 mb-10 justify-between">
                        <p class="text-white text-lg font-semibold">Personal Information</p>
                        <button onclick="openModal()"
                            class="bg-yellow-600 rounded-lg shadow-lg text-white font-semibold gap-1 py-2 px-3 items-center hover:bg-yellow-500 hover:scale-105 hover:shadow-2xl transform-all duration-300">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit
                        </button>
                    </div>
                    <div class="grid grid-cols-3 gap-10 text-white">
                        <div>
                            <p class="font-semibold">Full Name</p>
                            <p>John Doe</p>
                        </div>
                        <div>
                            <p class="font-semibold">Age</p>
                            <p>18</p>
                        </div>
                        <div>
                            <p class="font-semibold">Allergies</p>
                            <p>Seafood</p>
                        </div>
                        <div>
                            <p class="font-semibold">Gender</p>
                            <p>Male</p>
                        </div>
                        <div>
                            <p class="font-semibold">Height</p>
                            <p>165</p>
                        </div>
                        <div>
                            <p class="font-semibold">Past Medical History</p>
                            <p>Astmha</p>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="shadow-xl bg-[#194738] hover:bg-[#194738]/90 hover:shadow-2xl hover:scale-105 transform-all duration-300 text-white text-xl font-semibold px-5 py-3 rounded-lg w-fit">
                <a href="{{ url('/meal-planner') }}">Let's get into it!</a>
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

    {{-- ini modal buat input edit --}}
    <div id="modal-edit" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden">
        <div class="bg-white w-[500px] p-6 rounded-2xl shadow-2xl animate-fade-in">
            <h2 class="text-2xl font-bold text-[#194738] mb-4">Edit Profile</h2>

            {{-- valuenya data yg sblmnya diinput --}}
            <form action="{{ url('/profile/update') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="font-semibold">Full Name</label>
                    <input type="text" class="w-full p-2 mt-1 border rounded-lg" value="John Doe">
                </div>

                <div class="mb-4">
                    <label for="Gender" class="font-semibold">Select Your Gender</label>
                    <select id="Gender"
                        class="w-full p-2 mt-1 border rounded-lg">
                        <option selected disabled>== Select Gender ==</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Age</label>
                    <input type="text" class="w-full p-2 mt-1 border rounded-lg" value="18">
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Height</label>
                    <input type="text" class="w-full p-2 mt-1 border rounded-lg" value="165">
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Allergies</label>
                    <input type="text" class="w-full p-2 mt-1 border rounded-lg" value="Allergies">
                </div>

                <div class="mb-4">
                    <label class="font-semibold">Past Medical Story</label>
                    <input type="text" class="w-full p-2 mt-1 border rounded-lg" value="Astmha">
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Cancel</button>
                    <button class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-500">Save</button>
                </div>
            </form>
        </div>
    </div>

    {{-- bagian modal change profile --}}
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
                    <button type="button" onclick="closeModalProfile()"
                        class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Cancel</button>
                    <button class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-500">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // fungsi js buat buka modal edit
        function openModal() {
            document.getElementById('modal-edit').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal-edit').classList.add('hidden');
        }

        //fungsi js buat buka modal profile
        function openModalProfile() {
            document.getElementById('modal-profile').classList.remove('hidden');
        }

        function closeModalProfile() {
            document.getElementById('modal-profile').classList.add('hidden');
        }
    </script>
@endsection
