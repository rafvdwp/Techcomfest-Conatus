@extends('layout')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-10 bg-cover bg-center"
        style="background-image: url('{{ asset('image/bg4.png') }}');">
        <i class="fa-solid fa-arrow-left fa-2xl"></i>
        <div
            class="relative backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl rounded-3xl p-8 w-full max-w-2xl">
            <div class="relative flex items-center justify-center mb-8">
                <a href="{{ url('/services') }}"><i class="fa-solid fa-arrow-left fa-2xl text-gray-200 absolute left-0"></i></a>
                <p class="font-bold text-3xl text-white text-center">Plan Your Meal!</p>
            </div>
            <form method="POST" action="#" class="space-y-8">
                @csrf
                <div>
                    <label class="text-gray-200 font-semibold block mb-2">1. Berat Badan</label>
                    <input type="type" name="type" required
                        class="mt-1 w-full rounded-xl bg-white/20 text-white px-4 py-2.5 
                              placeholder-gray-300 outline-none focus:ring-2 
                              focus:ring-green-300 transition">
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">2. Tujuan Diet Hari Ini</label>
                    <div class="space-y-2 text-white">

                        <label class="flex items-center gap-2">
                            <input type="radio" name="diet_goal" value="defisit" class="text-green-400">
                            <span>🟢 Defisit Kalori (Turun BB)</span>
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="diet_goal" value="body-recomp" class="text-yellow-400">
                            <span>🟡 Body Recomposition (Jaga BB)</span>
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="diet_goal" value="bulking" class="text-red-400">
                            <span>🔴 Bulking (Naik BB/Otot)</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">3. Tingkat Aktivitas Hari Ini</label>
                    <select name="activity"
                        class="w-full rounded-xl bg-white/20 text-white px-4 py-2 focus:ring-2 focus:ring-green-300">
                        <option class="text-black" value="" selected disabled>-- Pilih --</option>
                        <option class="text-black">Sangat Ringan (Hanya duduk)</option>
                        <option class="text-black">Ringan (Jalan santai)</option>
                        <option class="text-black">Sedang (Olahraga 30-60 menit)</option>
                        <option class="text-black">Berat (Kerja fisik/Latihan intens)</option>
                    </select>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">4. Jumlah Porsi Makan</label>
                    <select name="frekuensi_makan"
                        class="w-full rounded-xl bg-white/20 text-white px-4 py-2 focus:ring-2 focus:ring-green-300">
                        <option class="text-black" value="" selected disabled>-- Pilih --</option>
                        <option class="text-black">2x sehari</option>
                        <option class="text-black">3x sehari</option>
                        <option class="text-black">4x sehari</option>
                        <option class="text-black">5x sehari (Termasuk snack)</option>
                    </select>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">5. Gaya Hidup Diet</label>
                    <select name="diet_lifestyle"
                        class="w-full rounded-xl bg-white/20 text-white px-4 py-2 focus:ring-2 focus:ring-green-300">
                        <option class="text-black" value="" selected disabled>-- Pilih --</option>
                        <option class="text-black">Omnivora</option>
                        <option class="text-black">Vegetarian</option>
                        <option class="text-black">Vegan</option>
                        <option class="text-black">Keto</option>
                        <option class="text-black">Halal</option>
                        <option class="text-black">Lainnya (isi manual)</option>
                    </select>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">6. Sumber Protein Favorit</label>
                    <div class="grid grid-cols-2 gap-2 text-white">

                        @php
                            $proteinList = [
                                'Ayam',
                                'Sapi',
                                'Ikan/Seafood',
                                'Telur',
                                'Tahu/Tempe',
                                'Protein Powder/Nabati',
                            ];
                        @endphp

                        @foreach ($proteinList as $protein)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="protein[]" value="{{ $protein }}">
                                <span>{{ $protein }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">7. Bahan yang Dihindari</label>
                    <textarea name="avoid" rows="3"
                        class="w-full rounded-xl bg-white/20 text-white px-4 py-2 focus:ring-2 focus:ring-green-300"
                        placeholder="Contoh: Jeroan, Brokoli, Nasi putih, Makanan manis..."></textarea>
                </div>

                <hr class="border-white/30">

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">8. Alergi Makanan Serius</label>
                    <div class="grid grid-cols-2 gap-2 text-white">

                        @php
                            $alergiList = [
                                'Kacang-kacangan',
                                'Seafood/Kerang',
                                'Gluten/Gandum',
                                'Susu/Laktosa',
                                'Telur',
                                'Kedelai',
                                'Tidak Ada Alergi',
                            ];
                        @endphp

                        @foreach ($alergiList as $alergi)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="alergi[]" value="{{ $alergi }}">
                                <span>{{ $alergi }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">9. Kondisi Medis Kronis</label>
                    <div class="grid grid-cols-2 gap-2 text-white">

                        @php
                            $medicalList = [
                                'Diabetes',
                                'Hipertensi',
                                'Penyakit Jantung',
                                'Gangguan Ginjal/Hati',
                                'Sedang Hamil/Menyusui',
                                'Tidak Ada',
                            ];
                        @endphp

                        @foreach ($medicalList as $m)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="medical[]" value="{{ $m }}">
                                <span>{{ $m }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="text-gray-200 font-semibold block mb-2">10. Detail Kondisi Tambahan (Opsional)</label>
                    <textarea name="detail" rows="3"
                        class="w-full rounded-xl bg-white/20 text-white px-4 py-2 focus:ring-2 focus:ring-green-300"
                        placeholder="Cth: Sedang minum obat tekanan darah..."></textarea>
                </div>

                <button type="submit"
                    class="w-full py-3 bg-green-600 hover:bg-green-500 text-white font-semibold rounded-xl transition shadow-lg hover:scale-[1.03]">
                    Submit Meal Plan
                </button>
            </form>
        </div>
    </div>
@endsection
