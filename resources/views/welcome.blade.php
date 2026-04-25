<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raymond | Junior Developer</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #1a120b; 
        }
        .section-bg { position: relative; overflow: hidden; }
        .section-bg img { 
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
            object-fit: cover; z-index: -1; 
            filter: sepia(40%) saturate(120%) brightness(30%); /* Efek warm pada gambar */
        }
        .text-warm-white { color: #fdf4ff; }
        .text-amber-glow { color: #fbbf24; }
        .border-warm { border-color: rgba(251, 191, 36, 0.2); }
    </style>
</head>
<body class="text-stone-300 selection:bg-amber-500 selection:text-black">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-[#1a120b]/90 backdrop-blur-md border-b border-amber-900/30">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <span class="text-3xl font-black tracking-tighter italic text-amber-500">R.</span>
            <div class="hidden md:flex space-x-10 text-xs font-bold uppercase tracking-widest text-stone-400">
                <a href="#about" class="hover:text-amber-500 transition">About</a>
                <a href="#skills" class="hover:text-amber-500 transition">Skills</a>
                <a href="#projects" class="hover:text-amber-500 transition">Projects</a>
                <a href="#contact" class="hover:text-amber-500 transition">Contact</a>
            </div>
        </div>
    </nav>

    <main>
        
<section id="about" class="section-bg min-h-screen flex items-center px-6">
    <img src="https://images.unsplash.com/photo-1507608616759-54f48f0af0ee?q=80&w=1920" alt="">
    <div class="max-w-6xl mx-auto w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        
        <!-- Bagian Foto -->
        <div class="flex justify-center md:justify-start order-2 md:order-1">
            <div class="relative">
                <!-- Bingkai Foto Estetik -->
                <div class="absolute -inset-4 border-2 border-amber-600/30 rounded-2xl rotate-3"></div>
                <div class="absolute -inset-4 border-2 border-white/10 rounded-2xl -rotate-3"></div>
                
                <img src="{{ asset('images/profile.jpg') }}" alt="Raymond Matius Siahaan" 
                     class="relative w-64 h-80 md:w-80 md:h-[450px] object-cover rounded-xl shadow-2xl grayscale hover:grayscale-0 transition-all duration-700 border border-white/20">
            </div>
        </div>

        <!--  Teks -->
        <div class="order-1 md:order-2">
            <p class="font-mono text-sm tracking-widest mb-4 uppercase text-amber-600 font-bold">About Me</p>
            <h1 class="text-5xl md:text-7xl font-black mb-2 text-white leading-none uppercase">
                RAYMOND MATIUS <br> <span class="text-amber-700 italic font-light tracking-tighter">SIAHAAN</span>
            </h1>
            <p class="text-xl text-amber-500 font-bold mb-6 tracking-wide uppercase italic">
                Junior Developer / Computer Science Student
            </p>
            <p class="max-w-xl text-lg text-stone-400 leading-relaxed mb-10">
                Hi! I am a junior developer currently pursuing my degree in Computer Science. 
                I specialize in building web applications using the Laravel and other ecosystems. 
                
            </p>
            <div class="flex gap-6">
                <a href="#projects" class="px-8 py-4 bg-amber-600 text-black font-bold uppercase text-xs tracking-widest hover:bg-amber-500 transition shadow-xl shadow-amber-900/20">
                    My Works
                </a>
                <a href="https://github.com/sUper-iMperial" target="_blank" class="px-8 py-4 border border-amber-600/30 text-amber-500 font-bold uppercase text-xs tracking-widest hover:bg-amber-600 hover:text-black transition">
                    GitHub
                </a>
            </div>
        </div>

    </div>
</section>

        <!-- Section 2: Skills -->
        <section id="skills" class="section-bg py-32 px-6 border-t border-amber-900/20">
            <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=1920" alt="">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-4xl font-black mb-16 border-l-4 border-amber-600 pl-6 uppercase italic text-white">Things I Use</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @php $skills = ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'C#', 'React', 'JavaScript', 'Python']; @endphp
                    @foreach($skills as $skill)
                    <div class="border border-amber-900/30 bg-[#1a120b]/40 backdrop-blur-sm p-8 hover:border-amber-500 hover:bg-amber-600 hover:text-black transition-all duration-500 group rounded-sm">
                        <p class="text-2xl font-bold tracking-tighter group-hover:italic">{{ $skill }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Section 3: Projects -->
<section id="projects" class="section-bg py-32 px-6 border-t border-amber-900/20 scroll-mt-20">
    <img src="https://images.unsplash.com/photo-1473448912268-2022ce9509d8?q=80&w=1920" alt="">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-black mb-16 border-l-4 border-amber-600 pl-6 uppercase italic tracking-tighter text-white">Selected Works</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            @foreach($projects as $item)
            <div class="border-b border-amber-900/30 pb-12 group">
                
                <p class="font-mono text-[10px] mb-4 text-amber-600 uppercase font-bold">{{ $item->tech_stack }}</p>
                <h3 class="text-4xl font-black mb-4 group-hover:translate-x-4 transition-transform duration-500 tracking-tighter text-white uppercase">
                    @if(str_contains(strtolower($item->title), 'portofolio') || str_contains(strtolower($item->title), 'saya'))
                        Financial Prediction using S&P500
                    @else
                        {{ $item->title }}
                    @endif
                </h3>
                <p class="text-stone-400 mb-8 max-w-md italic">
                    @if(str_contains(strtolower($item->title), 'portofolio') || str_contains(strtolower($item->title), 'saya'))
                        Financial prediction with S&P500 using AI
                    @else
                        {{ $item->description }}
                    @endif
                </p>
                <a href="https://github.com/sUper-iMperial/himti-bootcamp-finpro" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] border-b-2 border-amber-600 pb-2 hover:text-amber-500 hover:border-amber-500 transition text-white">
                    View Case Study 
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z"/></svg>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

        <!-- Section 4: Contact -->
        <section id="contact" class="section-bg py-40 px-6 text-center border-t border-amber-900/20">
            <img src="https://images.unsplash.com/photo-1513115044-b6389f4f4699?q=80&w=1920" alt="">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-6xl md:text-8xl font-black mb-12 tracking-tighter uppercase text-white">Let's Connect</h2>
                <div class="flex flex-col md:flex-row justify-center items-center gap-10">
                    <a href="mailto:howsoxd@gmail.com" class="group text-stone-300">
                        <p class="text-xs uppercase tracking-widest text-amber-700 mb-1 font-bold">Email</p>
                        <p class="text-xl font-bold group-hover:text-amber-500 transition">howsoxd@gmail.com</p>
                    </a>
                    <div class="w-px h-10 bg-amber-900/40 hidden md:block"></div>
                    <a href="https://discordapp.com/users/t4kenn" target="_blank" class="group text-stone-300">
                        <p class="text-xs uppercase tracking-widest text-amber-700 mb-1 font-bold">Discord</p>
                        <p class="text-xl font-bold group-hover:text-amber-500 transition">t4kenn</p>
                    </a>
                    <div class="w-px h-10 bg-amber-900/40 hidden md:block"></div>
                    <a href="https://github.com/sUper-iMperial/himti-bootcamp" target="_blank" class="group text-stone-300">
                        <p class="text-xs uppercase tracking-widest text-amber-700 mb-1 font-bold">GitHub</p>
                        <p class="text-xl font-bold group-hover:text-amber-500 transition">sUper-iMperial</p>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-12 px-6 border-t border-amber-900/20 text-center">
        <p class="text-[10px] font-mono tracking-widest text-stone-600 uppercase">© 2026 R / Junior Developer / Computer Science Student</p>
    </footer>

</body>
</html>