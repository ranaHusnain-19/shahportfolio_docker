@include('frontend.layouts.header')

@yield('main-content')

@include('frontend.layouts.footer')

<div class="fixed left-0 z-50 hidden transform -translate-y-1/2 top-1/2 md:block">
  <div class="flex flex-col w-12 p-1 space-y-1 rounded-r-lg shadow-lg bg-slate-300 backdrop-blur-lg">
    
    <a href="https://www.facebook.com/BestAmericanHomes" target="_blank"
      class="flex items-center justify-center p-2 transition rounded-lg group">
      <i class="text-2xl text-[#111f30] group-hover:bg-gradient-to-r group-hover:from-[#027f82] group-hover:to-[#00e0b3] group-hover:bg-clip-text group-hover:text-transparent transition-all duration-300 bx bxl-facebook"></i>
    </a>

    <a href="https://www.instagram.com/bestamericanhomes/" target="_blank"
      class="flex items-center justify-center p-2 transition rounded-lg group">
      <i class="text-2xl text-[#111f30] group-hover:bg-gradient-to-r group-hover:from-[#027f82] group-hover:to-[#00e0b3] group-hover:bg-clip-text group-hover:text-transparent transition-all duration-300 bx bxl-instagram"></i>
    </a>

    <a href="https://www.linkedin.com/company/best-american-homes-official" target="_blank"
      class="flex items-center justify-center p-2 transition rounded-lg group">
      <i class="text-2xl text-[#111f30] group-hover:bg-gradient-to-r group-hover:from-[#027f82] group-hover:to-[#00e0b3] group-hover:bg-clip-text group-hover:text-transparent transition-all duration-300 bx bxl-linkedin"></i>
    </a>

    <a href="mailto:shah@bestamericanhomes.com"
      class="flex items-center justify-center p-2 transition rounded-lg group">
      <i class="text-2xl text-[#111f30] group-hover:bg-gradient-to-r group-hover:from-[#027f82] group-hover:to-[#00e0b3] group-hover:bg-clip-text group-hover:text-transparent transition-all duration-300 bx bx-envelope"></i>
    </a>
  </div>
</div>

