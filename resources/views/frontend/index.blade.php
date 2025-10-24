@extends('frontend.layouts.main')

{{-- SEO Meta Tags --}}
@section('title', 'Mohsin Shah | Expert Real Estate Broker, Investor & Builder in New York')
@section('meta_description', 'Mohsin Shah is a trusted real estate broker, investor, and builder with 26+ years of experience in New York. Over 5,000 homes sold and 150+ professionals team.')
@section('canonical', url('/'))
@section('og_title', 'Mohsin Shah | Real Estate Expert in New York & Long Island')
@section('og_description', 'Recognized as one of the best brokers in New York with 26 years of experience, leading 150+ professionals and 5,000+ homes sold.')
@section('og_type', 'website')
@section('og_url', url('/'))
@section('og_image', asset('frontend/img/brokershah.png'))
@section('twitter_title', 'Mohsin Shah | Expert Real Estate Broker')
@section('twitter_description', '26+ years in NY real estate | 5,000+ homes sold | Leading team of 150+ professionals')
@section('twitter_image', asset('frontend/img/brokershah.png'))

{{-- JSON-LD Structured Data --}}
@push('json-ld')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Mohsin Shah",
  "jobTitle": "Real Estate Broker, Investor & Builder",
  "description": "Trusted real estate broker, investor, and builder with over 26 years of experience in the New York and Long Island real estate markets.",
  "url": "{{ url('/') }}",
  "image": "{{ asset('frontend/img/brokershah.png') }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "1561 N Central Ave",
    "addressLocality": "Valley Stream",
    "addressRegion": "NY",
    "addressCountry": "US"
  },
  "telephone": "+1-516-792-6252",
  "email": "nyc512@gmail.com",
  "sameAs": [
    "https://www.facebook.com/BestAmericanHomes",
    "https://www.instagram.com/bestamericanhomes/",
    "https://www.linkedin.com/company/best-american-homes-official",
    "https://www.bestamericanhomes.com"
  ],
  "knowsAbout": [
    "Real Estate",
    "Property Investment",
    "Real Estate Development",
    "Residential Real Estate",
    "Commercial Real Estate",
    "Real Estate Brokerage"
  ],
  "memberOf": {
    "@type": "Organization",
    "name": "Best American Homes"
  }
}
</script>
@endpush

@section('main-content')

{{-- Hero Section --}}
<main class="main relative min-h-screen bg-white overflow-hidden">
  
  {{-- Animated Background Elements --}}
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-20 left-10 w-72 h-72 bg-[#027f82]/5 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#00e0b3]/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
  </div>

  {{-- Hero Content --}}
  <div class="relative container mx-auto px-6 lg:px-12 pt-24 pb-16 mt-8">
    <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
      
      {{-- Left Side - Text Content (7 columns on large screens) --}}
      <div class="lg:col-span-7 order-1 lg:order-1" data-aos="fade-right" data-aos-duration="1200">
        
        {{-- Main Heading --}}
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-[#111f30] mb-4 leading-tight tracking-tight">
          Shah <span class="text-[#027f82]">Portfolio</span>
        </h1>

        {{-- Subtitle --}}
        <div class="flex items-center gap-3 mb-6">
          <div class="h-1 w-12 bg-[#027f82] rounded-full"></div>
          <p class="text-xl md:text-2xl text-[#111f30] font-bold tracking-wide">
            Real Estate Broker | Investor | Builder
          </p>
        </div>

        {{-- Glassy Description Box --}}
        <div class="relative group">
          {{-- Animated Border using Tailwind animations --}}
          <div class="absolute -inset-1 bg-gradient-to-r from-[#027f82] via-[#00e0b3] to-[#027f82] rounded-2xl opacity-5 group-hover:opacity-10 blur-sm transition duration-700"></div>
          
          {{-- Content Box --}}
          <div class="relative bg-white rounded-sm p-8 lg:p-10 hover:border-[#027f82]/40 hover:border-2 transition-all duration-500">
            <p class="text-base md:text-lg text-[#111f30] leading-relaxed text-justify">
              Trusted <span class="font-bold text-[#027f82]">real estate broker, investor, and builder</span> with over 
              <span class="font-bold text-[#111f30]">26 years of experience</span> in the New York and Long Island real estate markets. 
              Recognized as one of the <span class="font-bold text-[#111f30]">best brokers in New York</span>, I lead a team of 
              <span class="font-bold text-[#027f82]">150+ professionals</span> specializing in property investments, new developments, 
              and residential and commercial projects. With over <span class="font-bold text-[#027f82]">5,000 homes sold</span> and 
              many successful developments completed, I focus on creating high-value real estate opportunities through ethical investments, 
              innovative construction, and long-term community growth.
            </p>

            {{-- Achievement Icons --}}
            <div class="grid grid-cols-3 gap-6 mt-8 pt-8 border-t-2 border-[#027f82]/20">
              <div class="text-center transform hover:scale-110 transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-14 h-14 mx-auto mb-3 rounded-xl bg-[#111f30] flex items-center justify-center shadow-lg hover:shadow-xl hover:bg-[#027f82] transition-all duration-300">
                  <i class='bx bx-time text-3xl text-white'></i>
                </div>
                <p class="text-3xl font-extrabold text-[#111f30]" data-target="26">0+</p>
                <p class="text-sm text-slate-600 font-semibold">Years Exp.</p>
              </div>
              <div class="text-center transform hover:scale-110 transition-all duration-300" data-aos="fade-up" data-aos-delay="450">
                <div class="w-14 h-14 mx-auto mb-3 rounded-xl bg-[#027f82] flex items-center justify-center shadow-lg hover:shadow-xl hover:bg-[#111f30] transition-all duration-300">
                  <i class='bx bx-group text-3xl text-white'></i>
                </div>
                <p class="text-3xl font-extrabold text-[#027f82]" data-target="150">0+</p>
                <p class="text-sm text-slate-600 font-semibold">Realestate Agents</p>
              </div>
              <div class="text-center transform hover:scale-110 transition-all duration-300" data-aos="fade-up" data-aos-delay="600">
                <div class="w-14 h-14 mx-auto mb-3 rounded-xl bg-[#111f30] flex items-center justify-center shadow-lg hover:shadow-xl hover:bg-[#027f82] transition-all duration-300">
                  <i class='bx bx-home-heart text-3xl text-white'></i>
                </div>
                <p class="text-3xl font-extrabold text-[#111f30]" data-target="5000">0+</p>
                <p class="text-sm text-slate-600 font-semibold">Homes Sold</p>
              </div>
            </div>
          </div>
        </div>

      </div>

      {{-- Right Side - Image (5 columns on large screens) --}}
      <div class="lg:col-span-5 order-2 lg:order-2" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
        <div class="relative group">
          {{-- Image Container without animated border --}}
          <div class="relative overflow-hidden rounded-md transform transition-all duration-700 hover:scale-[1.03] hover:shadow-[#027f82]/20 bg-gradient-to-br from-slate-50 to-slate-100">
            
            {{-- Direct Image that fits the space --}}
            <img src="{{ asset('frontend/img/broker2.png') }}" 
                 alt="Mohsin Shah - Real Estate Broker, Investor & Builder" 
                 class="w-full h-auto object-contain opacity-95"
                 loading="eager"
                 style="image-rendering: optimizeQuality;">
          </div>

          {{-- Floating Stats Badge --}}
          <div class="absolute -bottom-4 -right-4 bg-white backdrop-blur-xl rounded-xl shadow-2xl p-4 border-2 border-[#027f82] transform transition-all duration-500 hover:scale-110 hover:rotate-2 z-20">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full bg-[#027f82] flex items-center justify-center">
                <i class='bx bxs-badge-check text-xl text-white'></i>
              </div>
              <div>
                <p class="text-xl font-bold text-[#111f30]">5,000+</p>
                <p class="text-xs text-slate-600 font-medium">Homes Sold</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- Scroll Indicator --}}
  <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 animate-bounce">
    <a href="#projects" class="flex flex-col items-center gap-2 text-[#111f30] hover:text-[#027f82] transition-colors duration-300">
      <span class="text-sm font-semibold">Explore More</span>
      <i class='bx bx-chevron-down text-3xl'></i>
    </a>
  </div>

</main>

@endsection
