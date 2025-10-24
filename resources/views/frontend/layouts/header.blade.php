<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="shortcut icon" href="{{ asset('frontend/img/favicon.png') }}" type="image/x-icon">
  
  <!-- SEO Meta Tags -->
  <meta name="description" content="@yield('meta_description', 'Mohsin Shah - Expert Real Estate Broker, Investor & Builder with 26+ years of experience in New York and Long Island. Over 5,000 homes sold.')">
  <link rel="canonical" href="@yield('canonical', url()->current())">
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:url" content="@yield('og_url', url()->current())">
  <meta property="og:title" content="@yield('og_title', 'Mohsin Shah | Real Estate Broker, Investor & Builder')">
  <meta property="og:description" content="@yield('og_description', 'Expert real estate services in New York with 26+ years of experience.')">
  <meta property="og:image" content="@yield('og_image', asset('frontend/img/brokershah.png'))">
  
  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="@yield('og_url', url()->current())">
  <meta property="twitter:title" content="@yield('twitter_title', 'Mohsin Shah | Real Estate Broker')">
  <meta property="twitter:description" content="@yield('twitter_description', 'Expert real estate services in New York.')">
  <meta property="twitter:image" content="@yield('twitter_image', asset('frontend/img/brokershah.png'))">
  <!--=============== BOXICONS ===============-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  
  <!--=============== AOS ANIMATION LIBRARY ===============-->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  
  <!--=============== CSS ===============-->
    <link rel="stylesheet" href="{{ asset('frontend/css/styles.css') }}">
  @vite('resources/css/app.css')
  @vite('resources/js/app.js')
  <title>@yield('title', 'Mohsin Shah | Real Estate Broker, Investor & Builder')</title>
  
  <!-- JSON-LD Structured Data -->
  @stack('json-ld')
  
  <!-- Custom Styles Stack -->
  @stack('styles')
</head>

<body class="bg-white text-slate-900 font-galano">

<header class="fixed inset-x-0 top-0 z-50" x-data="{ open: false }">
  <div class="backdrop-blur-2xl bg-white/80 border-b border-gray-200">
    <nav class="flex items-center justify-between h-24 max-w-screen-xl mx-auto px-6">
      
      <!-- LOGO (left) - Made responsive for mobile -->
      <a href="{{ url('/') }}" class="flex items-center gap-3 flex-shrink-0">
        <div class="inline-flex items-center justify-center rounded-sm p-2 transition-all duration-500 ease-out hover:scale-105 hover:shadow-[0_0_15px_rgba(2,127,130,0.7),0_0_30px_rgba(17,32,48,0.5)]">
          <img src="{{ asset('frontend/img/logo.png') }}"
               alt="BROKER MOHSIN SHAH"
               class="object-contain w-auto h-10 sm:h-12 md:h-14 lg:h-16"
               style="image-rendering: optimizeQuality;">
        </div>
      </a>

      <!-- NAV (center) - Hidden on mobile -->
      <div class="hidden lg:flex flex-1 justify-center">
        <div class="w-full max-w-[40rem] mx-auto bg-gradient-to-r from-[#027f82] to-[#112030] shadow-lg py-6 px-4 rounded-sm">
          <ul class="flex items-center justify-center gap-6">
            @php $nav = ['Home','Projects','Services','About','Contact']; @endphp
            @foreach($nav as $item)
              <li>
                <a href="#{{ Str::slug($item) }}"
                   class="relative font-xl font-bold text-white/95 hover:text-white transition-colors duration-200 py-2 px-3 group text-[15px]">
                  <span class="relative z-10">{{ $item }}</span>
                  <span class="absolute bottom-0 left-1/2 w-0 h-[2px] bg-white transition-all duration-300 group-hover:left-0 group-hover:w-full"></span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="flex items-center gap-3 flex-shrink-0">
        <!-- HIRE ME Button - Hidden on mobile -->
        <a href="#hire"
           class="hidden lg:inline-flex relative items-center justify-center px-8 py-3
                  rounded-md text-black font-semibold tracking-[2px] uppercase
                  bg-slate-100 backdrop-blur-md border border-[#59f0ff]/40
                  overflow-hidden transition-all duration-500 ease-out group">

            <!-- Animated Border Lines -->
            <span class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-[#027f82] to-transparent 
                        animate-[border-move-x_3s_linear_infinite]"></span>
            <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-[#112030] to-transparent 
                        animate-[border-move-x_3s_linear_infinite_reverse]"></span>
            <span class="absolute top-0 left-0 h-full w-[2px] bg-gradient-to-b from-transparent via-[#027f82] to-transparent 
                        animate-[border-move-y_3s_linear_infinite]"></span>
            <span class="absolute top-0 right-0 h-full w-[2px] bg-gradient-to-b from-transparent via-[#112030] to-transparent 
                        animate-[border-move-y_3s_linear_infinite_reverse]"></span>

          <!-- Animated Text -->
          <div class="relative z-10 text-center leading-tight">
            <div class="relative h-6 overflow-hidden text-[13px] font-normal tracking-[3px]">
              <span class="absolute inset-0 animate-fadeText">BROKER</span>
              <span class="absolute inset-0 animate-fadeText [animation-delay:2s]">INVESTOR</span>
              <span class="absolute inset-0 animate-fadeText [animation-delay:4s]">BUILDER</span>
            </div>
            <span class="block text-md font-bold mt-1 animate-hirePulse">LET'S&nbsp;TALK</span>
          </div>
        </a>

        <!-- Animated Hamburger -->
        <button @click="open = !open"
                class="lg:hidden relative w-10 h-10 flex flex-col justify-center items-center transition-all duration-300 focus:outline-none">
          <span :class="open ? 'rotate-45 translate-y-[6px]' : ''"
                class="block w-6 h-[2px] bg-gradient-to-r from-[#027f82] to-[#00e0b3] mb-1 rounded-full transition-all duration-300"></span>
          <span :class="open ? 'opacity-0' : 'opacity-100'"
                class="block w-6 h-[2px] bg-gradient-to-r from-[#027f82] to-[#00e0b3] rounded-full transition-all duration-300"></span>
          <span :class="open ? '-rotate-45 -translate-y-[6px]' : ''"
                class="block w-6 h-[2px] bg-gradient-to-r from-[#027f82] to-[#00e0b3] mt-1 rounded-full transition-all duration-300"></span>
        </button>
      </div>

    </nav>
  </div>

  <!-- MOBILE MENU -->
  <div
    x-show="open"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 -translate-y-5"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-400"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-5"
    @click.away="open = false"
    class="lg:hidden absolute top-24 left-0 w-full z-40 hidden"
    :class="{ 'block': open, 'hidden': !open }"
  >
    <div class="bg-white shadow-2xl rounded-b-xl border-t border-gray-200 px-6 py-6 flex flex-col space-y-4 text-center">
      @php $nav = ['Home','Projects','Services','About','Contact']; @endphp
      @foreach($nav as $item)
        <a href="#{{ Str::slug($item) }}"
           class="relative block py-3 text-slate-800 font-bold text-lg hover:text-[#027f82] transition-all duration-300 group">
          <span class="relative z-10">{{ $item }}</span>
          <span class="absolute bottom-0 left-1/2 w-0 h-[2px] bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all duration-300 group-hover:left-0 group-hover:w-full"></span>
        </a>
      @endforeach

      <!-- HIRE ME Button for Mobile Drawer -->
      <div class="mt-4 w-full max-w-xs mx-auto py-4 px-4 rounded-sm">
        <a href="#hire"
           class="inline-flex relative items-center justify-center px-6 py-3 w-full
                  rounded-md text-black font-semibold tracking-[2px] uppercase
                  bg-cyan-50 backdrop-blur-md border border-[#59f0ff]/40
                  overflow-hidden transition-all duration-500 ease-out group">

          <!-- Animated Border Lines -->
            <span class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-[#027f82] to-transparent 
                        animate-[border-move-x_3s_linear_infinite]"></span>
            <span class="absolute bottom-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-[#112030] to-transparent 
                        animate-[border-move-x_3s_linear_infinite_reverse]"></span>
            <span class="absolute top-0 left-0 h-full w-[2px] bg-gradient-to-b from-transparent via-[#027f82] to-transparent 
                        animate-[border-move-y_3s_linear_infinite]"></span>
            <span class="absolute top-0 right-0 h-full w-[2px] bg-gradient-to-b from-transparent via-[#112030] to-transparent 
                        animate-[border-move-y_3s_linear_infinite_reverse]"></span>

          <!-- Animated Text -->
          <div class="relative z-10 text-center leading-tight">
            <div class="relative h-6 overflow-hidden text-[13px] font-normal tracking-[3px]">
              <span class="absolute inset-0 animate-fadeText">BROKER</span>
              <span class="absolute inset-0 animate-fadeText [animation-delay:2s]">INVESTOR</span>
              <span class="absolute inset-0 animate-fadeText [animation-delay:4s]">BUILDER</span>
            </div>
            <span class="block text-md font-bold mt-1 animate-hirePulse">LET'S&nbsp;TALK</span>
          </div>
        </a>
      </div>
    </div>
  </div>

</header>