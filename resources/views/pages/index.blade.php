<?php

use function Laravel\Folio\name;

name('site.index');

?>

<x-site.layout>
  <main>

    <x-site.hero />
    <section class="px-4 lg:px-0 py-20 bg-white" id="features">
      <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-12 justify-center">
        <!-- Card 1 -->
        <div class="flex flex-col items-start gap-4 p-6 md:border-r md:border-[#DEE2F1]">
          <img src="./images/ELMO_Icon_ConfidentialProfessionalSupport_RGB.webp" alt="Flexible"
            class="w-28 h-28 object-cover" />
          <h3 class="text-[1.5rem] font-bold uppercase text-gray-900">
            Flexible, scalable, and built around you
          </h3>
          <p class="text-gray-600 text-md font-medium leading-relaxed">
            Our HR platform adapts to your unique needs — whether you start
            with a single module or the full suite. Every feature is
            customisable to suit your processes, policies, and team structure.
            As your business evolves, our system scales with you, supporting
            every stage of growth and complexity.
          </p>
        </div>

        <!-- Card 2 -->
        <div class="flex flex-col items-start gap-4 p-6 lg:border-r lg:border-[#DEE2F1]">
          <img src="./images/ELMO_Icon_EmployeeFlightRisk_COLOUR.webp" alt="Hire to Retire"
            class="w-28 h-28 object-cover" />
          <h3 class="text-[1.5rem] font-bold uppercase text-gray-900">
            Customizable HR solutions for every stage of the employee journey
          </h3>
          <p class="text-gray-600 text-md font-medium leading-relaxed">
            From hire to retire, our platform flexes to fit your unique
            workflows, policies, and structure. Whether you're scaling fast or
            fine-tuning processes, every module is designed to adapt to your
            business needs across the entire employee lifecycle.
          </p>
        </div>

        <!-- Card 3 -->
        <div class="flex flex-col items-start gap-4 p-6">
          <img src="./images/ELMO_Icon_FlexibleCourses_COLOUR.webp" alt="Support" class="w-28 h-28 object-cover" />
          <h3 class="text-[1.5rem] font-bold uppercase text-gray-900">
            Responsive, local support when it matters most
          </h3>
          <p class="text-gray-600 text-md font-medium leading-relaxed">
            Our regionally based teams bring deep knowledge of your local
            market and compliance landscape. Whether it’s a quick question or
            critical issue, expert support is always within reach —
            whenever you need it.
          </p>
        </div>
      </div>
    </section>

    <section class="px-4 py-10 lg:py-20 bg-slate-50" id="modules" x-data="modules()">
      <div class="max-w-7xl mx-auto">
        <div>
          <!-- item two -->
          <template x-for="(module, index) in filteredItems" :key="index">
            <div class="flex flex-col lg:flex-row lg:justify-center lg:items-center mb-20 lg:mb-30">
              <div
                class="basis-[50%] lg:basis-[50%] lg:max-w-[50%] w-full rounded-tl-md rounded-tr-md lg:rounded-tl-none lg:rounded-tr-md lg:rounded-br-md overflow-hidden"
                :class="index % 2 == 0 ? 'lg:order-last' : ''">
                <img :src="module.image" :alt="module.title"
                  class="w-full h-full object-cover transform transition-transform duration-300 hover:scale-105" />
              </div>
              <div
                class="basis-[50%] lg:max-w-[50%] flex flex-col justify-center lg:basis-[50%] py-8 px-4 md:px-10 w-full h-auto rounded-bl-md rounded-br-md lg:rounded-br-none lg:rounded-tl-md lg:rounded-bl-md"
                :class="index % 2 == 0 ? 'lg:order-first' : ''">
                <div>
                  <h2 class="font-extrabold break-words uppercase text-black py-2 text-[1.3rem] md:text-[2rem]"
                    x-html="module.title"></h2>
                  <p class="text-md md:text-xl text-gray-700 pb-10 font-medium" x-html="module.description"></p>
                  <div class="pb-5">
                    <ul class="list-disc px-7 text-lg" x-show="module.lists.length > 0">
                      <template x-for="(item, i) in module.lists" :key="i">
                        <li x-text="item"></li>
                      </template>
                    </ul>
                  </div>
                  <div>
                    <a href="#"
                      class="py-2 px-5 mt-5 text-lg font-medium rounded-md text-white uppercase bg-green-400 hover:bg-green-600 transform transition-transform duration-300 inline-block">Find
                      out more</a>
                  </div>
                </div>
              </div>
            </div>
          </template>
        </div>
      </div>
    </section>

    <section class="px-4 py-20 bg-[#1f0a2c]" id="cta">
      <div class="max-w-7xl mx-auto flex items-center flex-col lg:flex-row">
        <div class="md:px-5 basis-[50%] lg:basis-[60%]">
          <div>
            <h2 class="text-[1.5rem] md:text-[2rem] lg:text-[2.5rem] mb-5 text-white font-extrabold uppercase">
              See what Frappeos can do for your business
            </h2>
            <p class="text-md md:text-xl text-white font-normal mb-10">
              We empower HR to fearlessly lead compnay decision making with
              technology, analytics & data
            </p>
            <a href="#get-started"
              class="py-4 px-8 inline-block text-black text-lg uppercase bg-white rounded-md hover:bg-blue-600 hover:border hover:border-white hover:text-white">get
              Started</a>
          </div>
        </div>
        <div class="w-full mt-10 lg:mt-0 basis-[50%] lg:basis-[40%] overflow-hidden">
          <div class="flex justify-center items-center">
            <img src="./images/registration-banner.png" alt="logo-animation" class="rounded" />
          </div>
        </div>
      </div>
    </section>

    {{-- <section class="px-4 py-10 lg:py-20 bg-slate-50" id="get-started">
      <div class="max-w-7xl mx-auto">
        <div class="bg-white border-1 border-slate-300 shadow-sm rounded rounded-ss-[150px] overflow-hidden">
          <div class="flex flex-col lg:flex-row lg:justify-center lg:items-center">
            <div class="basis-[50%] w-full">
              <img src="./images/reg-form-img.png" alt="service image" class="w-full h-full object-cover" />
            </div>
            <div
              class="basis-[50%] flex flex-col justify-center py-8 px-4 md:px-10 w-full h-auto rounded-bl-md rounded-br-md lg:rounded-br-none lg:rounded-tl-md lg:rounded-bl-md">
              <div>
                <h2 class="font-extrabold uppercase text-black py-2 text-[1.3rem] md:text-[2rem]">
                  Getting Started
                </h2>
                <form>
                  <div class="mb-6">
                    <input type="text" placeholder="Your Name"
                      class="w-full rounded-sm border border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6" />
                  </div>
                  <div class="mb-6">
                    <input type="email" placeholder="Your Email"
                      class="w-full rounded-sm border border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6" />
                  </div>
                  <div class="mb-6">
                    <input type="text" placeholder="Your Phone"
                      class="w-full rounded-sm border border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6" />
                  </div>
                  <div class="relative mb-6 flex w-full flex-wrap items-stretch">
                    <span
                      class="flex items-center whitespace-nowrap rounded-s border border-e-0 border-solid border-gray-300 px-[14px] py-3 text-center text-base text-gray-400 font-normal leading-[1.6] dark:border-white/10 dark:text-white">
                      https://
                    </span>
                    <input type="text"
                      class="relative max-w-[140px] md:max-w-full m-0 block flex-auto border border-solid border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6"
                      aria-label="Amount (to the nearest dollar)" />
                    <span
                      class="flex items-center whitespace-nowrap rounded-e border border-gray-300 border-s-0 px-[14px] py-3 text-center text-base text-gray-400 font-normal leading-[1.6] dark:border-white/10 dark:text-white">.frappeos.com</span>
                  </div>

                  <div class="mb-6" x-data="{ selected: '' }">
                    <select x-model="selected" :class="selected ? 'text-gray-900' : 'text-gray-400'"
                      aria-label="Select Plan"
                      class="border border-gray-300 placeholder-gray-400 rounded focus:ring-blue-500 focus:border-blue-500 block w-full px-[14px] py-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                      <option selected>Select Plan</option>
                      <option value="US">United States</option>
                      <option value="CA">Canada</option>
                      <option value="FR">France</option>
                      <option value="DE">Germany</option>
                    </select>
                  </div>
                  <div>
                    <button type="button"
                      class="w-full rounded-sm border bg-blue-600 text-white border-primary bg-primary p-3 transition hover:bg-primary/90">
                      Submit
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section> --}}

    @livewire('signup')

  </main>


</x-site.layout>
