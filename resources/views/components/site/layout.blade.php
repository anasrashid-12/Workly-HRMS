<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ config('config.general.meta_description') }}">
    <meta name="keywords" content="{{ config('config.general.meta_keywords') }}">
    <meta name="author" content="{{ config('config.general.meta_author') }}">
    <title>{{ config('config.general.app_name', config('app.name', 'ScriptMint')) }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" href="{{ config('config.assets.favicon') }}" type="image/png">

    <!-- Favicons -->
    <link href="{{ config('config.assets.favicon') }}" rel="icon">

    <!-- Google Fonts -->
    {{-- <link
      href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
      rel="stylesheet"> --}}

    <style>
      @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Syne:wght@400..800&display=swap");

      body {
        font-family: "Syne", sans-serif;
      }

      /* body {
        font-family: "Open Sans", sans-serif;
        color: #444444;
      }

      h1,
      h2,
      h3,
      h4,
      h5,
      h6 {
        font-family: "Nunito", sans-serif;
      } */
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @vite(['resources/js/site.js', 'resources/sass/site.scss'], 'site/build')
    @livewireStyles

  </head>

  <body class="theme-{{ config('config.site.color_scheme', 'default') }}" site="44">

    @livewire('cookie-consent')

    <x-site.header />

    {{ $slot }}

    <x-site.footer />

    <!-- Vendor JS Files -->
    <script src="/site/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Template Main JS File -->
    {{-- <script src="/site/js/main.js"></script> --}}
    @livewireScriptConfig
    <script defer>
      function heroCarousel() {
        return {
          currentIndex: 0,
          slidesCount: 3, // Update this to match your number of slides

          slides: [{
              title: "Your modern HR command centre.",
              description: "The modern HR software designed to protect and power your business — so you can scale with confidence, stay compliant, and lead smarter.",
              buttons: [{
                text: "Get Started",
                href: "#get-started",
                class: "text-white bg-green-500  font-medium hover:bg-green-600 transition-colors"
              }, ],
              image: "./images/Home-HeroNew-03a.webp"
            },

          ],
          interval: null,
          isDragging: false,
          startX: 0,
          dragThreshold: 50,
          autoplayInterval: 5000,

          init() {
            this.start();
            this.slidesCount = this.$refs.slider.children.length;
          },

          start() {
            this.stop(); // Clear existing interval
            this.interval = setInterval(() => this.next(), this.autoplayInterval);
          },

          stop() {
            if (this.interval) {
              clearInterval(this.interval);
              this.interval = null;
            }
          },

          next() {
            this.currentIndex = (this.currentIndex + 1) % this.slides.length;
            // this.currentIndex = (this.currentIndex + 1) % this.slides.length;
          },

          prev() {
            return
            // this.currentIndex = (this.currentIndex - 1 + this.slides.length) % this.slides.length;
          },

          goTo(index) {
            this.currentIndex = index;
          },

          // Touch/Mouse drag handling
          startDrag(e) {
            this.stop();
            this.isDragging = true;
            this.startX = e.clientX || e.touches[0].clientX;
          },

          onDrag(e) {


            if (!this.isDragging) return;

            const currentX = e.clientX || e.touches[0].clientX;
            const diff = this.startX - currentX;

            if (diff > this.dragThreshold) {
              this.isDragging = false;
              this.next(); // only allow forward
            }
          },

          endDrag() {
            this.isDragging = false;
            this.start();
          },

          // Cleanup when component is removed
          destroy() {
            this.stop();
          }
        }
      }


      function productAccordionData() {
        return {
          open: 0,
          active: 0,
          toggle(index) {
            if (this.open === index) {
              this.open = null;
            } else {
              this.open = index;
              this.active = index;
            }
          },
          items: [{
              title: 'HR Core',
              description: 'Centralise and automate your people management with an HR software solution that’s built to suit the needs of your business.',
              image: './images/HRCore-CLP-1.webp',
              cards: [{
                  icon: './images/ELMO_Icon_ReducedTime-to-Hire_COLOUR.webp',
                  text: 'Employee self-service (ESS)'
                },
                {
                  icon: './images/ELMO_Icon_RealTimeCustomisedReporting_COLOUR (1).webp',
                  text: 'Single source of truth for employee data'
                },
                {
                  icon: './images/ELMO_Icon_IntegratedSecure_COLOUR.webp',
                  text: 'Trusted Data Protection'
                }
              ]
            },
            {
              title: 'Recruitment',
              description: 'Find the right talent and reduce time to hire by automating your recruitment functions.',
              image: './images/Recruit-CLP-1.webp',
              cards: [{
                  icon: './images/ELMO_Icon_ReducedCost-to-Hire_COLOUR (1).webp',
                  text: 'Fill roles faster and reduce costs'
                },
                {
                  icon: './images/ELMO_Icon_HireToRetireInsights_COLOUR.webp',
                  text: 'Great candidate experiences'
                },
                {
                  icon: './images/ELMO_Icon_EmployeeFlightRisk_COLOUR (1).webp',
                  text: 'Move the right talent forward'
                }
              ]

            },
            {
              title: 'Onboarding/Offboarding',
              description: 'Give your new hires the best possible start, and make first impressions count.',
              image: './images/Onboarding-CLP-1.webp',
              cards: [{
                  icon: './images/ELMO_Icon_SaveTimeMoney_COLOUR.webp',
                  text: 'Reduce time-to-productivity'
                },
                {
                  icon: './images/ELMO_Icon_SimplifiedAutomatedWorkflows_COLOUR.webp',
                  text: 'Streamline onboarding essentials'
                },
                {
                  icon: './images/ELMO_Icon_SmoothPathNewHires_COLOUR.webp',
                  text: 'Track the whole process'
                }
              ]

            },
            {
              title: 'Performance Management',
              description: 'Drive meaningful conversations that empower your employees to achieve their goals.',
              image: './images/Perform-CLP-1.webp',
              cards: [{
                  icon: './images/ELMO_Icon_IndepthReports_COLOUR.webp',
                  text: 'Team reporting and insights'
                },
                {
                  icon: './images/ELMO_Icon_ComprehensiveLearnerEvaluation_COLOUR.webp',
                  text: 'Set goals and collaborate'
                },
                {
                  icon: './images/ELMO_Icon_HireToRetireInsights_COLOUR (1).webp',
                  text: 'Mitigate turnover risks'
                }
              ]

            },
            {
              title: 'Learning Management',
              description: 'Keep employee skills relevant and your business compliant.',
              image: './images/Learning-CLP-1.webp',
              cards: [{
                  icon: './images/ELMO_Icon_SimplePublishing_COLOUR.webp',
                  text: 'Create a culture of learning'
                },
                {
                  icon: './images/ELMO_Icon_IndepthReports_COLOUR (1).webp',
                  text: 'Powerful reporting and insights'
                },
                {
                  icon: './images/ELMO_Icon_PredictivePeopleAnalytics_RGB.webp',
                  text: 'Boost employee engagement'
                }
              ]

            },
            {
              title: 'Human Resource Management System',
              description: 'Tailored to suit your needs today and tomorrow, Frappeos one-stop HRIS fits your specific HR processes and workflows.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
            {
              title: 'Employee Experience',
              description: 'Frappeos fully integrated HR solutions can be used as stand-alone products or together as a complete HR platform.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
            {
              title: 'Employee Voice',
              description: 'We grow with you, catering to your organizations level of maturity and scaling with you as your organization evolves.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
            {
              title: 'Workforce Management',
              description: 'We have teams across multiple regions with deep local marketplace knowledge to support your needs.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
            {
              title: 'Talent Management',
              description: 'Help is there for you when you need it.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
            {
              title: 'Workforce Planning',
              description: 'Our regionally based teams bring deep knowledge of your local market and compliance landscape. Whether it’s a quick question or critical issue, expert support is always within reach — whenever you need it.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
            {
              title: 'Analytics and Reporting',
              description: 'Our HR platform adapts to your unique needs — whether you start with a single module or the full suite. Every feature is customisable to suit your processes, policies, and team structure. As your business evolves, our system scales with you, supporting every stage of growth and complexity.',
              image: './images/Learning-CLP-1.webp',
              cards: []
            },
          ]
        };
      }

      function modules() {
        return {
          items: [{
              title: 'HR Core',
              description: 'Centralise and automate your people management with an HR software solution that’s built to suit the needs of your business.',
              image: './images/modules/hr-core.jpg',
              buttonText: '',
              buttonLink: '#',
              order: 1,
              status: 1,
              lists: [
                'Employee self - service(ESS)',
                'Single source of truth for employee data',
                'Trusted Data Protection',
              ]
            },
            {
              title: 'Recruitment',
              description: 'Find the right talent and reduce time to hire by automating your recruitment functions.',
              image: './images/modules/recruitment.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Onboarding/Offboarding',
              description: 'Give your new hires the best possible start, and make first impressions count.',
              image: './images/modules/Onboarding-Offboarding.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Performance Management',
              description: 'Drive meaningful conversations that empower your employees to achieve their goals.',
              image: './images/modules/Performance-Management.png',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]

            },
            {
              title: 'Learning Management',
              description: 'Keep employee skills relevant and your business compliant.',
              image: './images/modules/Learning-Management.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Human Resource Management System',
              description: 'Tailored to suit your needs today and tomorrow, Frappeos one-stop HRIS fits your specific HR processes and workflows.',
              image: './images/modules/hrm-system.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Employee Experience',
              description: 'Frappeos fully integrated HR solutions can be used as stand-alone products or together as a complete HR platform.',
              image: './images/modules/Employee-Experience.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Employee Voice',
              description: 'We grow with you, catering to your organizations level of maturity and scaling with you as your organization evolves.',
              image: './images/modules/Employee-Voice.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Workforce Management',
              description: 'We have teams across multiple regions with deep local marketplace knowledge to support your needs.',
              image: './images/modules/Workforce-Management.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Talent Management',
              description: 'Help is there for you when you need it.',
              image: './images/modules/Talent-Management.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Workforce Planning',
              description: 'Our regionally based teams bring deep knowledge of your local market and compliance landscape. Whether it’s a quick question or critical issue, expert support is always within reach — whenever you need it.',
              image: './images/modules/Workforce-Planning.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
            {
              title: 'Analytics and Reporting',
              description: 'Our HR platform adapts to your unique needs — whether you start with a single module or the full suite. Every feature is customisable to suit your processes, policies, and team structure. As your business evolves, our system scales with you, supporting every stage of growth and complexity.',
              image: './images/modules/Analytics-and-Reporting.jpg',
              order: 1,
              status: 1,
              lists: [
                'Fill roles faster and reduce costs',
                'Great candidate experiences',
                'Move the right talent forward'
              ]
            },
          ],
          get filteredItems() {
            return this.items
              .filter(item => item.status == 1)
              .sort((a, b) => b.order - a.order); // Sort by order
          }
        }
      }

      //   customer review slider

      document.addEventListener('alpine:init', () => {
        Alpine.data('slider', () => ({
          currentIndex: 0,
          images: [
            './images/Emma-Liston-Lipman-01.jpg',
            './images/Wendy_Baker-Brosnan.jpg',
            './images/ScottDalby-BG-1.jpg'
          ],
          slidesCount: 3, // Update this to match your number of slides

          init() {
            // Calculate slides count automatically based on children
            this.slidesCount = this.$refs.slider.children.length;
          },

          next() {
            if (this.currentIndex < this.slidesCount - 1) {
              this.currentIndex++;
            }
          },

          prev() {
            if (this.currentIndex > 0) {
              this.currentIndex--;
            }
          },

          goToSlide(index) {
            this.currentIndex = index;
          }
        }));
      })

      // testmonials cusrosel

      var swiper = new Swiper('.testmonials-swiper-container', {
        slidesPerView: 2,
        spaceBetween: 10,
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        breakpoints: {
          768: {
            slidesPerView: 3,
            spaceBetween: 20,
          },
          1024: {
            slidesPerView: 7,
            spaceBetween: 30,
          },
        }
      });

      var swiper = new Swiper('.review-swipper-container', {
        slidesPerView: 2,
        spaceBetween: 10,
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        breakpoints: {
          375: {
            slidesPerView: 1,
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 0,
          },
          1024: {
            slidesPerView: 4,
            spaceBetween: 0,
          },

          1536: {
            slidesPerView: 5,
            spaceBetween: 0,
          },
        }
      });
    </script>
  </body>

</html>
