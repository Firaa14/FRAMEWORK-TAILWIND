<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Web Profil</title>
    <!-- Tailwind CDN -->
    @vite('resources/css/app.css')
</head>


<body class="text-gray-800">
    <!-- Header dengan logo dan navigasi -->
    <header class="bg-white border-b-2 border-blue-600">
        <div class="container mx-auto flex items-center justify-between px-4 py-4">
            <!-- Logo -->
            <a href="#" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="" width="186" height="42">
            </a>
            <!-- Menu -->
            <nav class="hidden lg:flex space-x-6">
                <a href="#" class="text-blue-600 font-semibold hover:underline">Beranda</a>
                <a href="#" class="text-blue-600 hover:underline">Profil</a>
                <a href="#" class="text-blue-600 hover:underline">Pendidikan dan Pekerjaan</a>
                <a href="#" class="text-blue-600 hover:underline">Kontak</a>
            </nav>
            <!-- Hamburger untuk mobile -->
            <button id="menu-toggle" class="lg:hidden text-gray-800 text-2xl">
                &#9776;
            </button>
        </div>
    </header>
    <!-- Profil -->
    <section id="profil" class="bg-[#5271ff] min-h-[300px] py-8">
        <div class="container mx-auto grid md:grid-cols-2 gap-6 items-center px-4">
            <div id="profil-content">
                <h3 class="text-white text-2xl font-semibold">
                    Hai, Nama saya Vokasioner
                </h3>
                <p class="text-white text-lg mt-3">
                    Saya adalah seorang profesional dengan pengalaman di bidang TI.
                    Saya memiliki berbagai keterampilan baik soft skill maupun hard skill yang mendukung karir saya.
                </p>
            </div>
            <div id="profil-img" class="flex justify-center">
                <img src="{{ asset('images/images.png') }}" class="max-w-xs md:max-w-sm rounded-lg" />

            </div>
        </div>
    </section>
    <!-- Pendidikan & Pekerjaan -->
    <section id="pendidikan" class="container mx-auto py-12 border-b border-gray-800 px-4">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="md:col-span-2">
                <h4 class="text-xl font-semibold mb-4">Riwayat Pendidikan</h4>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-black text-left text-sm">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-black px-3 py-2">Tahun</th>
                                <th class="border border-black px-3 py-2">Jurusan</th>
                                <th class="border border-black px-3 py-2">Universitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-black px-3 py-2">2021-2024</td>
                                <td class="border border-black px-3 py-2">MIPA</td>
                                <td class="border border-black px-3 py-2">SMAN 1 Sumberpucung</td>
                            </tr>
                            <tr>
                                <td class="border border-black px-3 py-2">2024-on going</td>
                                <td class="border border-black px-3 py-2">D3 Teknologi Informasi</td>
                                <td class="border border-black px-3 py-2">Universitas Brawijaya</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h4 class="text-xl font-semibold mb-4">Riwayat Pekerjaan</h4>
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full border border-black text-left text-sm">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-black px-3 py-2">Tahun</th>
                                <th class="border border-black px-3 py-2">Posisi</th>
                                <th class="border border-black px-3 py-2">Perusahaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-black px-3 py-2">2019-2021</td>
                                <td class="border border-black px-3 py-2">Junior Web Developer</td>
                                <td class="border border-black px-3 py-2">XYZ Corp</td>
                            </tr>
                            <tr>
                                <td class="border border-black px-3 py-2">2021-2023</td>
                                <td class="border border-black px-3 py-2">Senior Web Developer</td>
                                <td class="border border-black px-3 py-2">ABC Ltd.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <aside class="p-4 bg-[#bbb] min-h-[400px] rounded-lg h-fit">
                <h4 class="text-xl font-semibold mb-4">Keterampilan</h4>
                <ol class="list-disc list-inside">
                    <li>HTML, CSS, JavaScript</li>
                    <li>React, Node.js</li>
                    <li>Database Management (MySQL, MongoDB)</li>
                </ol>

                <h4 class="text-lg font-semibold">Hard Skills</h4>
                <ul class="list-disc ml-6">
                    <li>Problem Solving</li>
                    <li>Team Collaboration</li>
                    <li>Effective Communication</li>
                </ul>
            </aside>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-12 container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-2xl font-semibold mb-6">Kontak Kami</h3>
                <form class="space-y-4">
                    <div class="flex items-center">
                        <label for="nama" class="w-24">Nama</label>

                        <input type="text" id="nama" class="flex-1 border border-gray-
400 rounded px-3 py-2" />

                    </div>
                    <div class="flex items-center">
                        <label for="email" class="w-24">Email</label>

                        <input type="email" id="email" class="flex-1 border border-gray-
400 rounded px-3 py-2" />

                    </div>
                    <div class="flex items-center">
                        <label for="topik" class="w-24">Topik</label>
                        <select id="topik" class="flex-1 border border-gray-400 rounded

px-3 py-2">

                            <option selected>Pilih Topik</option>
                            <option value="1">Saran</option>
                            <option value="2">Kritik</option>
                        </select>
                    </div>
                    <div class="flex items-start">
                        <label for="saran" class="w-24">Saran</label>

                        <textarea id="saran" rows="5" class="flex-1 border border-gray-
400 rounded px-3 py-2"></textarea>

                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2

rounded">

                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </section>
    </div>
    </div>
    </section>
    <!-- Footer -->
    <footer>
        <footer class="bg-[#222] text-white text-center py-4">
            &copy; 2024 Vokasioner. All rights reserved.
            </div>
        </footer>
</body>

</html>