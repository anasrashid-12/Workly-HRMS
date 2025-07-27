<div>
  @if ($plans->count())
    {{-- <section id="signup" class="signup">

      <div class="container">

        <header class="section-header">
          <h2>Sign Up</h2>
          <p>Create new Account in less than 20 seconds</p>
        </header>

        <form class="php-email-form" wire:submit="signup">
          <div class="row gy-4">
            <div class="col-md-6 offset-md-3">

              <div class="d-grid gap-3">
                <div class="form-group">
                  <input type="text" name="name" class="form-control" wire:model.live.debounce.500ms="name"
                    placeholder="Name">
                  @error('name')
                    <p class="text-danger helper-message">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group">
                  <input type="text" name="email" class="form-control" wire:model.live.debounce.500ms="email"
                    placeholder="Email">
                  @error('email')
                    <p class="text-danger helper-message">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group">
                  <input type="text" name="contactNumber" class="form-control"
                    wire:model.live.debounce.500ms="contactNumber" placeholder="Contact Number">
                  @error('contactNumber')
                    <p class="text-danger helper-message">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group">
                  <div class="input-group">
                    <span class="input-group-text">https://</span>
                    <input type="text" name="domain" class="form-control" wire:model.live.debounce.500ms="domain"
                      placeholder="Domain">
                    <span class="input-group-text">.{{ $tld }}</span>
                  </div>
                  @error('domain')
                    <p class="text-danger helper-message">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group">
                  <select class="form-select" wire:model.live="planId" aria-label="Select Plan">
                    <option selected>Select Plan</option>
                    @foreach ($plans as $plan)
                      <option value="{{ $plan->id }}">{{ $plan->name }}
                        {{ $plan->getPriceWithDuration($currency, $frequency) }} </option>
                    @endforeach
                  </select>
                  @error('planId')
                    <p class="text-danger helper-message">{{ $message }}</p>
                  @enderror
                </div>
                <div class="form-group">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="terms"
                      wire:model.live.debounce.500ms="terms" name="terms">
                    <label class="custom-control-label" for="terms">I agree to the <a
                        href="{{ route('site.terms') }}" target="_blank">terms </a> & <a
                        href="{{ route('site.privacy') }}" target="_blank">privacy
                        policy</a></label>
                    @error('terms')
                      <p class="text-danger helper-message">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="col-md-12 mt-4 text-center">

                @if ($response)
                  <div class="{{ $error ? 'text-danger' : 'text-success' }} helper-message mb-2">
                    {{ $response }}</div>
                @endif

                <button type="submit">Sign Up</button>
              </div>
            </div>

          </div>
        </form>

        @if ($this->showResendLink)
          <div class="mt-4">
            <div class="row gy-4">
              <div class="col-md-6 offset-md-3">
                <livewire:resend-activation />
              </div>
            </div>
          </div>
        @else
          <p class="mt-4 text-center" style="cursor: pointer;" wire:click="showResendOption">Didn't
            get
            activation
            token? Resend again!</p>
        @endif
      </div>

    </section><!-- End Signup Section --> --}}
  @endif


  @if ($plans->count())
    <section class="px-4 py-10 lg:py-20 bg-slate-50" id="get-started">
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
                  Sign UP
                </h2>
                <p class="text-md md:text-xl  font-normal mb-10">Create new Account in less than 20 seconds
                </p>

                <form wire:submit="signup">
                  <div class="mb-6">
                    <input type="text" placeholder="Your Name" wire:model.live.debounce.500ms="name"
                      class="w-full rounded-sm border border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6" />
                    @error('name')
                      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                  <div class="mb-6">
                    <input type="email" placeholder="Your Email" wire:model.live.debounce.500ms="email"
                      class="w-full rounded-sm border border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6" />
                    @error('email')
                      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                  <div class="mb-6">
                    <input type="text" placeholder="Your Phone" wire:model.live.debounce.500ms="contactNumber"
                      class="w-full rounded-sm border border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6" />
                    @error('contactNumber')
                      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                  <div class="mb-6">
                    <div class="relative flex w-full flex-wrap items-stretch">
                      <span
                        class="flex items-center whitespace-nowrap rounded-s border border-e-0 border-solid border-gray-300 px-[14px] py-3 text-center text-base text-gray-400 font-normal leading-[1.6] dark:border-white/10 dark:text-white">
                        https://
                      </span>
                      <input type="text"
                        class="relative max-w-[180px] sm:max-w-full m-0 block flex-auto border border-solid border-gray-300 px-[14px] py-3 text-base text-body-color outline-hidden focus:border-primary dark:border-dark-3 dark:bg-dark dark:text-dark-6"
                        aria-label="Amount (to the nearest dollar)" wire:model.live.debounce.500ms="domain" />
                      <span
                        class="flex items-center whitespace-nowrap rounded-e border border-gray-300 border-s-0 px-[14px] py-3 text-center text-base text-gray-400 font-normal leading-[1.6] dark:border-white/10 dark:text-white">
                        .{{ $tld }}
                      </span>
                    </div>
                    @error('domain')
                      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                  </div>

                  <div class="mb-6" x-data="{ selected: '' }">
                    <select wire:model.live="planId" :class="selected ? 'text-gray-900' : 'text-gray-400'"
                      aria-label="Select Plan"
                      class="border border-gray-300 placeholder-gray-400 rounded focus:ring-blue-500 focus:border-blue-500 block w-full px-[14px] py-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                      <option selected>Select Plan</option>
                      @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}">{{ $plan->name }}
                          {{ $plan->getPriceWithDuration($currency, $frequency) }} </option>
                      @endforeach
                    </select>
                    @error('planId')
                      <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                  </div>
                  <div class="mb-4">
                    <div class="flex items-start">
                      <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox"
                          class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                          wire:model.live.debounce.500ms="terms">
                      </div>
                      <div class="ml-2 text-sm">
                        <label for="terms" class="font-medium text-gray-700">
                          I agree to the
                          <a href="{{ route('site.terms') }}" target="_blank"
                            class="text-blue-600 hover:underline">terms</a>
                          &
                          <a href="{{ route('site.privacy') }}" target="_blank"
                            class="text-blue-600 hover:underline">privacy policy</a>
                        </label>
                        @error('terms')
                          <p class="text-red-600 mt-1 text-sm">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>
                  </div>
                  @if ($response)
                    <div class="{{ !$error ? 'text-green-400' : 'text-red-500' }} helper-message mb-2">
                      {{ $response }}</div>
                  @endif
                  <div>
                    <button type="submit"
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
    </section>
  @endif
</div>
