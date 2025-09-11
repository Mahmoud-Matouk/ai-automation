<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alconic - To Be Iconic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|playfair-display:400i" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-serif-italic {
            font-family: 'Playfair Display', serif;
            font-style: italic;
        }
        .hero-bg {
            background-image: url('/app/default/Home/1757446066120.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            border: 1px solid black; /* Added black border */
        }
    </style>
</head>
<body class="relative text-white antialiased">
    <div class="hero-bg absolute inset-0 z-0"></div>
    <div class="relative flex flex-col min-h-screen bg-black/50">
        <!-- Header -->
        <header class="absolute top-6 left-1/2 -translate-x-1/2 w-full max-w-7xl px-4 sm:px-6 lg:px-8 z-20">
            <nav class="flex items-center justify-between bg-[rgba(110,110,110,0.2)] rounded-[15px] px-[10px] py-2">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <a href="#">
                        <div style="background-image: url('/logo.png')" class="w-[107px] h-[66px] bg-cover bg-center">
                            <span class="sr-only">Alconic Logo</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="hover:text-gray-300 transition-colors">Features</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Pricing</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Changelog</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Contact</a>
                    <a href="{{ route('services') }}" class="hover:text-gray-300 transition-colors">Services</a>
                </div>

                <!-- CTA Button -->
                <a href="#" class="hidden md:inline-block bg-black text-white font-semibold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Start Now
                </a>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button class="text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <main class="flex-grow flex items-center justify-center text-center z-10 px-4 pt-24">
            <div class="flex flex-col items-center">
                <!-- Icon Placeholder -->
                <div class="box-border w-24 h-24 flex flex-row justify-center items-center p-2.5 shadow-[0px_0.7065919983928324px_0.7065919983928324px_-0.6666666666666666px_rgba(21,26,31,0.37),0px_1.8065619053231785px_1.8065619053231785px_-1.3333333333333333px_rgba(21,26,31,0.36),0px_3.6217592146567767px_3.6217592146567767px_-2px_rgba(21,26,31,0.34),0px_6.8655999097303715px_6.8655999097303715px_-2.6666666666666665px_rgba(21,26,31,0.31),0px_13.646761411524492px_13.646761411524492px_-3.3333333333333335px_rgba(21,26,31,0.25),0px_30px_30px_-4px_rgba(21,26,31,0.09)] bg-[#04070d] overflow-visible content-center flex-nowrap gap-2.5 relative rounded-2xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="none" overflow="visible"><path d="M 30 60 C 43.678 59.999 55.625 50.751 59.053 37.51 M 30 60 C 16.322 59.999 4.375 50.751 0.947 37.51 M 30 60 C 38.283 60 45 46.567 45 30 C 45 13.433 38.283 0 30 0 M 30 60 C 21.717 60 15 46.567 15 30 C 15 13.433 21.717 0 30 0 M 30 0 C 40.833 -0.005 50.827 5.834 56.143 15.273 M 30 0 C 19.167 -0.005 9.173 5.834 3.857 15.273 M 56.143 15.273 C 48.886 21.56 39.602 25.014 30 25 C 20.007 25 10.867 21.333 3.857 15.273 M 56.143 15.273 C 58.68 19.767 60.008 24.84 60 30 C 60 32.593 59.67 35.11 59.053 37.51 M 59.053 37.51 C 50.164 42.438 40.164 45.016 30 45 C 19.836 45.016 9.836 42.438 0.947 37.51 M 0.947 37.51 C 0.316 35.057 -0.002 32.533 0 30 C 0 24.65 1.4 19.623 3.857 15.273" fill="transparent" stroke-width="3.5" stroke="rgb(210, 216, 227)" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray=""></path></svg>
                </div>

                <p class="text-sm font-semibold uppercase tracking-widest text-gray-400 mb-4">NEW GEN AI AUTOMATION PARTNER</p>

                <h1 class="text-4xl sm:text-5xl md:text-7xl font-extrabold leading-tight">
                    <span class="block">Automate Smarter.</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400">Grow Faster.</span>
                    <span class="block font-serif-italic text-3xl sm:text-4xl md:text-6xl mt-2">With AI.</span>
                </h1>

                <p class="mt-6 max-w-2xl text-lg text-gray-300">
                    AI Automation for Modern Businesses Made Simple.
                </p>

                <a href="#" class="mt-8 inline-flex items-center justify-center bg-black text-white font-semibold py-3 px-8 rounded-full transition-transform duration-300 hover:scale-105 shadow-lg">
                    Start Now
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </main>

        <!-- Footer -->
         <footer class="w-full h-min-content flex flex-row justify-center items-center overflow-hidden z-50 px-4 sm:px-6 lg:px-8 py-6 absolute bottom-0 left-1/2 -translate-x-1/2 gap-8">
            <div class="flex justify-center space-x-6">
                <!-- Social Media Icons Placeholders -->
                <a href="#" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.024.06 1.378.06 3.808s-.012 2.784-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.024.048-1.378.06-3.808.06s-2.784-.012-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.048-1.024-.06-1.378-.06-3.808s.012-2.784.06-3.808c.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 016.08 2.525c.636-.247 1.363-.416 2.427-.465C9.53 2.013 9.884 2 12.315 2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 8a3 3 0 110-6 3 3 0 010 6zm6.406-11.845a1.25 1.25 0 100 2.5 1.25 1.25 0 000-2.5z" clip-rule="evenodd"></path></svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path></svg>
                </a>
            </div>
        </footer> --}}
    </div>
</body>
</html>
