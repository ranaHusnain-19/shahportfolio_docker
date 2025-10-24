<footer class="text-white bg-[#111f30] font-galano">
  <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
    <!-- Grid Layout -->
    <div class="grid grid-cols-1 gap-10 md:grid-cols-5 items-start">

      <!-- Left Column -->
      <div class="md:col-span-2">
        <div class="flex items-center space-x-6">
          <!-- Circular Logo -->
          <a href="{{ url('/') }}" class="flex items-center group">
            <div class="relative w-28 h-28 flex items-center justify-center rounded-full bg-white shadow-lg 
                        transition-all duration-500 ease-out group-hover:scale-105">
              <div class="absolute inset-0 rounded-full p-[2px] bg-gradient-to-r from-[#027f82] to-[#00e0b3] 
                          opacity-0 group-hover:opacity-100 group-hover:shadow-[0_0_15px_rgba(0,224,179,0.5)] 
                          transition-all duration-500">
                <div class="w-full h-full bg-white rounded-full"></div>
              </div>
              <div class="relative z-10 flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full">
                <img src="{{ asset('frontend/img/footer-logo.png') }}" 
                     alt="Mohsin Shah - Broker, Investor & Builder" 
                     class="w-32 h-32 object-contain rounded-full"
                     style="image-rendering: optimizeQuality;">
              </div>
            </div>
          </a>

          <!-- Name -->
          <div>
            <h2 class="text-2xl font-bold text-white">Mohsin&nbsp;Shah</h2>
            <p class="text-[#00e0b3] text-sm font-medium mt-1">CEO &amp; Founder</p>
            <a href="https://www.bestamericanhomes.com" target="_blank" class="text-white text-xs hover:text-[#ff9500] hover:underline transition-all font-medium mt-1">Best American Homes</a>
          </div>
        </div>

        <!-- About -->
        <p class="max-w-md mt-4 text-base text-justify leading-relaxed text-gray-400">
          A trusted name in the New York real estate market, Mohsin Shah is a successful
          <span class="font-semibold text-white">businessman</span> who
          turns dreams into reality.
        </p>
      </div>

      <!-- Navigation Columns -->
      <div class="grid grid-cols-2 gap-4 md:col-span-3 md:grid-cols-5">
        <!-- Services -->
        <div>
          <h3 class="mb-3 text-lg font-semibold text-[#00e0b3]">Services</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Buy a Home</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Sell Your Property</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Interest Free</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Development</a></li>
          </ul>
        </div>

        <!-- Explore -->
        <div>
          <h3 class="mb-3 text-lg font-semibold text-[#00e0b3]">Explore</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Home</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Projects</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">About</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Awards</a></li>
          </ul>
        </div>

        <!-- Resources -->
        <div>
          <h3 class="mb-3 text-lg font-semibold text-[#00e0b3]">Support</h3>
          <ul class="space-y-2">
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Listings</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Testimonials</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Consulting</a></li>
            <li><a href="#" class="text-sm hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">FAQs</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-span-2 md:col-span-2">
          <h3 class="mb-3 text-lg font-semibold text-[#00e0b3]">Contact</h3>
          <ul class="space-y-3 text-sm">
            <li class="flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 md:mr-3 text-[#00e0b3] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.518 4.55a1 1 0 
                         01-.502 1.21l-2.257 1.13a11.042 11.042 0 
                         005.516 5.516l1.13-2.257a1 1 0 
                         011.21-.502l4.55 1.518a1 1 0 
                         01.684.949V19a2 2 0 01-2 2h-1C9.163 21 
                         3 14.837 3 7V5z" />
              </svg>
              <a href="tel:+15167926252" class="hover:underline">+1 (516) 792-6252</a>
            </li>

            <li class="flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 md:mr-3 text-[#00e0b3] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 
                         002-2V7a2 2 0 00-2-2H5a2 2 0 
                         00-2 2v10a2 2 0 002 2z" />
              </svg>
              <a href="mailto:nyc512@gmail.com" class="hover:underline break-all">nyc512@gmail.com</a>
            </li>

            <li class="flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 md:mr-3 text-[#00e0b3] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 
                      1.343-3 3 1.343 3 3 3z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 22s8-4.5 8-12a8 8 0 
                      10-16 0c0 7.5 8 12 8 12z" />
              </svg>
              <span class="break-words">1561 N Central Ave Valley Stream NY</span>
            </li>
          </ul>

            <!-- Follow Us Section (Moved here) -->
            <div class="mt-5">
                <p class="flex flex-wrap items-center gap-2 md:gap-2 text-sm text-gray-400">
                <span class="text-base font-semibold text-[#00e0b3]">Follow Me :</span>

                <a href="https://www.facebook.com/BestAmericanHomes" target="_blank"
                    class="flex items-center justify-center text-white transition rounded-lg 
                            hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">
                    <i class='text-xl bx bxl-facebook'></i>
                </a>
                <a href="https://www.instagram.com/bestamericanhomes/" target="_blank"
                    class="flex items-center justify-center text-white transition rounded-lg 
                            hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">
                    <i class='text-xl bx bxl-instagram'></i>
                </a>
                <a href="https://www.linkedin.com/company/best-american-homes-official" target="_blank"
                    class="flex items-center justify-center text-white transition rounded-lg 
                            hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">
                    <i class='text-xl bx bxl-linkedin'></i>
                </a>
                </p>
            </div>
        </div>
      </div>
    </div>

    <!-- Copyright -->
    <div class="pt-4 mt-4 border-t border-gray-700 text-center text-gray-400 text-sm">
      © {{ date('Y') }} 
      <span class="inline-block text-white mb-2 font-semibold hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">
        Mohsin Shah
      </span>. All rights reserved.
      <br>
      <span class="text-xs">Developed by : <span class="text-white font-semibold hover:text-transparent hover:bg-clip-text hover:bg-gradient-to-r from-[#027f82] to-[#00e0b3] transition-all">Engr. Husnain</span></span>
    </div>
  </div>
</footer>

<!--========== SCROLL UP ==========-->
<a href="" class="scrollup" id="scroll-up">
  <i class='bx bxs-chevrons-up'></i>
</a>

<!--=============== CUSTOM STYLES ===============-->
@stack('styles')

<!--=============== SCRIPTS ===============-->
<script src="{{ asset('frontend/js/main.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!--=============== AOS ANIMATION LIBRARY ===============-->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  // Initialize AOS
  AOS.init({
    duration: 1000, // Animation duration
    easing: 'ease-out', // Animation easing
    once: true, // Animation happens only once
    offset: 100, // Offset from original trigger point
  });
</script>

<!--=============== CUSTOM SCRIPTS ===============-->
@stack('scripts')

</body>
</html>
