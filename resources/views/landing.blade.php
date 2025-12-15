<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kost Dhimas Jaya | Premium Living</title>
    
    <!-- TAILWIND CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FONTS: Playfair Display (Serif Mewah) & Plus Jakarta Sans (Modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#D4AF37', // Emas Mewah
                            500: '#C5A028',
                            600: '#B08D1E',
                        },
                        dark: {
                            900: '#0F172A', // Navy Gelap
                            800: '#1E293B',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-gray-50 text-slate-800 font-sans antialiased">

    <!-- NAVBAR (Glassmorphism) -->
    <nav class="glass-nav fixed w-full z-50 top-0 border-b border-white/10 transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-serif font-bold text-gold-400 tracking-wider">
                DHIMAS<span class="text-white">JAYA</span>
            </a>
            <div class="flex items-center space-x-6">
                <!-- Menu Desktop -->
                <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-300">
                    <a href="#kamar" class="hover:text-gold-400 transition">KOLEKSI KAMAR</a>
                    <a href="#fasilitas" class="hover:text-gold-400 transition">FASILITAS</a>
                </div>
                <!-- Auth Buttons -->
                <div class="flex space-x-3">
                    <a href="/portal/login" class="px-5 py-2 text-sm text-white border border-white/20 rounded-full hover:bg-white/10 transition">
                        Tenant Login
                    </a>
                    <a href="/admin/login" class="px-5 py-2 text-sm bg-gold-400 text-dark-900 font-bold rounded-full hover:bg-gold-500 transition shadow-lg shadow-gold-400/20">
                        Owner
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION (Dark & Gold) -->
    <header class="relative bg-dark-900 min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-dark-900 via-slate-900 to-black opacity-90"></div>
        <!-- Pattern Overlay -->
        <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/cube-coat.png');"></div>

        <div class="container mx-auto px-6 relative z-10 text-center pt-20">
            <span class="text-gold-400 tracking-[0.3em] text-sm font-bold uppercase mb-4 block animate-fade-in-up">Executive Living</span>
            <h1 class="text-5xl md:text-7xl font-serif font-bold text-white mb-6 leading-tight">
                Kemewahan dalam <br> <span class="italic text-gold-400">Setiap Sudut</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10 font-light leading-relaxed">
                Rasakan pengalaman tinggal di hunian eksklusif dengan fasilitas premium. 
                Didesain untuk kenyamanan, privasi, dan gaya hidup modern Anda.
            </p>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <a href="#kamar" class="px-8 py-4 bg-gold-400 text-dark-900 font-bold rounded-sm hover:bg-gold-500 transition transform hover:-translate-y-1 shadow-xl shadow-gold-400/20">
                    LIHAT KETERSEDIAAN
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="px-8 py-4 border border-white/30 text-white font-medium rounded-sm hover:bg-white/10 transition">
                    HUBUNGI KAMI
                </a>
            </div>
        </div>
    </header>

    <!-- SECTION: KOLEKSI KAMAR -->
    <section id="kamar" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-serif font-bold text-dark-900 mb-4">Koleksi Hunian</h2>
                <div class="w-24 h-1 bg-gold-400 mx-auto"></div>
                <p class="text-gray-500 mt-6 max-w-xl mx-auto">Pilih tipe kamar yang merefleksikan kepribadian dan kebutuhan ruang Anda.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @forelse($rooms as $room)
                <div class="group bg-white rounded-none border border-gray-100 hover:shadow-2xl hover:shadow-gray-200/50 transition duration-500 ease-in-out transform hover:-translate-y-2">
                    <!-- Image Area -->
                    <div class="h-64 bg-gray-200 relative overflow-hidden">
                        @if($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}" alt="Kamar" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center bg-slate-100 text-slate-400">
                                <span class="font-serif italic text-lg">No Image Available</span>
                            </div>
                        @endif
                        <div class="absolute top-0 right-0 bg-dark-900 text-gold-400 text-xs font-bold px-4 py-2 uppercase tracking-widest">
                            Available
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div class="p-8">
                        <div class="flex justify-between items-end mb-4">
                            <div>
                                <h3 class="text-2xl font-serif font-bold text-dark-900 group-hover:text-gold-600 transition">Unit {{ $room->room_number }}</h3>
                                <p class="text-sm text-gray-400 uppercase tracking-wide mt-1">{{ $room->type }} Suite</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-400 mb-1">Mulai dari</p>
                                <p class="text-xl font-bold text-dark-900">Rp {{ number_format($room->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        
                        <div class="h-px bg-gray-100 w-full my-6"></div>

                        <p class="text-gray-600 text-sm leading-relaxed mb-6 font-light">
                            {{ Str::limit($room->description ?? 'Nikmati fasilitas premium dengan pencahayaan alami dan interior modern.', 80) }}
                        </p>

                        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20tertarik%20kamar%20{{ $room->room_number }}" target="_blank" class="block w-full py-3 border border-dark-900 text-dark-900 text-center text-sm font-bold uppercase tracking-wider hover:bg-dark-900 hover:text-white transition duration-300">
                            Book Appointment
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-20">
                    <p class="text-gray-400 font-serif italic text-xl">Mohon maaf, saat ini seluruh unit telah terisi penuh.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-dark-900 text-white py-16 border-t border-white/10">
        <div class="container mx-auto px-6 text-center">
            <h4 class="text-3xl font-serif font-bold text-gold-400 mb-6">DHIMAS JAYA</h4>
            <p class="text-gray-400 mb-10 font-light max-w-lg mx-auto">Menyediakan pengalaman hunian terbaik dengan standar kenyamanan dan keamanan tertinggi di kelasnya.</p>
            <div class="flex justify-center space-x-6 mb-10">
                <a href="#" class="text-gray-400 hover:text-white transition">Instagram</a>
                <a href="#" class="text-gray-400 hover:text-white transition">WhatsApp</a>
                <a href="#" class="text-gray-400 hover:text-white transition">Email</a>
            </div>
            <p class="text-xs text-gray-600 tracking-widest uppercase">&copy; {{ date('Y') }} Dhimas Jaya Residence. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>