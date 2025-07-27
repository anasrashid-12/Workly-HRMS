  {{-- <header id="header" class="header fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="/" class="logo d-flex align-items-center">
        <img src="{{config('config.assets.logo')}}" alt="">
      </a>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="/#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="/#features">Features</a></li>
          <li><a class="nav-link scrollto" href="/#pricing">Pricing</a></li>
          <li><a class="nav-link scrollto" href="/#faq">FAQ</a></li>
          <li><a class="nav-link scrollto" href="/#testimonials">Testimonials</a></li>
          <li><a class="nav-link scrollto" href="/#contact">Contact</a></li>
          <li><a class="getstarted scrollto" href="/#signup">Get Started</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header> --}}


  <header class="sticky top-0 z-[1000] px-5 w-100 border-b border-[#DEE2F1] bg-white">
    <nav class="py-4">
      <div class="max-w-7xl mx-auto flex justify-between items-center">
        <!-- Left side with logo and navigation links -->
        <div class="flex items-center space-x-8">
          <!-- Logo placeholder - replace with your actual logo -->
          <div class="text-2xl font-bold">
            <a href="#" class="mb-0">
              <img src="{{ config('config.assets.logo') }}" alt="Elmo" class="w-[150px] h-[40px] object-cover" />
            </a>
          </div>

          <!-- Navigation links -->
          <div class="hidden md:flex space-x-8">
            <a href="#features" class="text-gray-600 hover:text-gray-900 font-medium">Features</a>
            <a href="#modules" class="text-gray-600 hover:text-gray-900 font-medium">Modules</a>
            <a href="#cta" class="text-gray-600 hover:text-gray-900 font-medium">Contact</a>
          </div>
        </div>

        <!-- Right side button -->
        <div>
          <a href="#get-started"
            class="bg-black text-white px-4 py-2 rounded-md font-medium hover:bg-gray-800 transition-colors">
            GET STARTED
          </a>
        </div>
      </div>
    </nav>
  </header>
