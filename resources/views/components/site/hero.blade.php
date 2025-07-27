<section x-data="heroCarousel()" class="bg-blue-600 px-4 py-10 md:py-20" x-init="init()"
  @keydown.window.arrow-right="next()" @keydown.window.arrow-left="prev()">
  <div class="relative overflow-hidden select-none" x-ref="slider" @mousedown="startDrag($event)"
    @mousemove="onDrag($event)" @mouseup="endDrag()" @mouseleave="endDrag()" @touchstart="startDrag($event.touches[0])"
    @touchmove="onDrag($event.touches[0])" @touchend="endDrag()">
    <div class="flex transition-transform duration-500 relative ease-in-out"
      :style="`transform: translateX(-${currentIndex * 100}%);`">
      <!-- slider item -->
      <template x-for="(slide, index) in slides" :key="index">
        <div class="py-5 lg:py-10 w-full flex-shrink-0 relative">
          <div class="max-w-7xl mx-auto">
            <div class="max-w-[700px]">
              <h1 x-text="slide.title"
                class="text-white uppercase text-[1.5rem] md:text-[2.75rem] lg:text-[3.75rem] font-[900] leading-tight pr-10">
              </h1>
              <p x-text="slide.description" class="text-white text-[1.1rem] md:text-[1.25rem] font-medium py-6"></p>
              <div class="py-5 flex gap-5 items-center">
                <template x-for="btn in slide.buttons">
                  <a :href="btn.href" :class="btn.class" x-text="btn.text"
                    class="uppercase rounded-md py-2 px-4 md:py-3 md:px-6 font-medium text-md md:text-lg"></a>
                </template>
              </div>
            </div>
          </div>
          <img :src="slide.image" alt="" class="hidden lg:block hero-image" />
        </div>
      </template>
    </div>
  </div>

  <!-- Slider Dots -->
  <!-- <div
          class="max-w-7xl mx-auto flex gap-5 items-center justify-center lg:justify-start cursor-pointer"
        >
          <template x-for="(s, i) in slides" :key="i">
            <div class="flex flex-col gap-1 justify-center items-center">
              <span
                @click="goTo(i)"
                :class="currentIndex === i ? 'text-white' : ' text-gray-400'"
                class="text-md text-center font-normal relative cusrosal-indecator"
                >Hr Solutions</span
              >
            </div>
          </template>
        </div> -->
</section>
