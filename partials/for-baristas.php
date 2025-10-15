<?php
// For Baristas section
?>
<section id="for-baristas" class="relative py-16 sm:py-20 bg-white">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-start">
    <!-- Left: profile summary card with gradient -->
    <div class="relative">
      <div class="rounded-2xl overflow-hidden shadow-[0_24px_60px_rgba(0,0,0,0.18)]">
        <div class="bg-gradient-to-br from-[#7C1F39] via-[#5d1730] to-[#1f2c44] p-6 sm:p-7">
          <div class="flex items-center gap-3 text-white/90">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="10" cy="7" r="4"></circle>
            </svg>
            <div>
              <div class="font-semibold">Your Profile</div>
              <div class="text-xs text-white/70">Active since Feb 2024</div>
            </div>
          </div>

          <!-- KPI rows -->
          <div class="mt-5 space-y-3">
            <div class="rounded-md bg-white/10 text-white/90 px-4 py-3 flex items-center justify-between">
              <span>This Week’s Earnings</span>
              <span class="font-semibold">€387.50</span>
            </div>
            <div class="rounded-md bg-white/10 text-white/90 px-4 py-3 flex items-center justify-between">
              <span>Shifts Completed</span>
              <span class="font-semibold">23</span>
            </div>
            <div class="rounded-md bg-white/10 text-white/90 px-4 py-3 flex items-center justify-between">
              <span>Average Rating</span>
              <span class="font-semibold inline-flex items-center gap-1">4.9
                <span class="text-yellow-300">★</span>
              </span>
            </div>
          </div>

          <!-- Upcoming shifts block -->
          <div class="mt-5 rounded-md bg-gradient-to-r from-[#6b3f2a]/80 to-[#213040]/80 text-white/90 px-4 py-4">
            <div class="font-semibold">Upcoming Shifts</div>
            <div class="mt-2 space-y-1 text-sm">
              <div>Tomorrow • 9am–1pm • Café Nero</div>
              <div>Friday • 2pm–6pm • Butler’s Chocolate</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Floating yellow badge -->
      <div class="absolute -bottom-5 right-10">
        <div class="rounded-lg bg-brand-secondary text-black shadow px-4 py-3 text-center">
          <div class="text-sm font-semibold leading-tight">New Booking!</div>
          <div class="text-xs opacity-80">Saturday 10am–2pm</div>
        </div>
      </div>
    </div>

    <!-- Right: copy + benefits -->
    <div>
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-neutral-200 bg-white shadow-sm text-sm text-brand-primary">
        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-brand-secondary/30">☕</span>
        <span>For Baristas</span>
      </div>

      <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold leading-tight">
        <span class="block text-brand-primary">Your Skills,</span>
        <span class="block text-brand-secondary">Your Schedule</span>
      </h2>

      <p class="mt-4 text-neutral-700 max-w-2xl">
        Join Galway's community of flexible baristas. Whether you're a student, between jobs,
        or looking for extra income, Bar Sitting helps you find work that fits your life.
      </p>

      <div class="mt-7 space-y-4">
        <!-- Benefit -->
        <div class="rounded-xl border border-neutral-100 bg-white p-5 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex gap-4">
          <div class="text-brand-primary shrink-0">
            <!-- calendar-check -->
            <svg viewBox="0 0 24 24" class="h-6 w-6 stroke-current stroke-[1.6]" fill="none">
              <rect x="3" y="5" width="18" height="16" rx="2"></rect>
              <path d="M16 3v4M8 3v4M3 11h18M8 16l2 2 4-4"></path>
            </svg>
          </div>
          <div>
            <div class="font-semibold text-brand-primary">Total Flexibility</div>
            <p class="text-sm text-neutral-700 mt-1">
              Work when you want, where you want. Set your availability and get matched with shifts that fit your schedule.
            </p>
          </div>
        </div>

        <div class="rounded-xl border border-neutral-100 bg-white p-5 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex gap-4">
          <div class="text-pink-700 shrink-0">
            <!-- wallet -->
            <svg viewBox="0 0 24 24" class="h-6 w-6 stroke-current stroke-[1.6]" fill="none">
              <path d="M3 7h16a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z"></path>
              <path d="M16 12h4"></path>
            </svg>
          </div>
          <div>
            <div class="font-semibold text-brand-primary">Competitive Pay</div>
            <p class="text-sm text-neutral-700 mt-1">
              Earn above minimum wage with transparent pricing. Get paid weekly via direct deposit.
            </p>
          </div>
        </div>

        <div class="rounded-xl border border-neutral-100 bg-white p-5 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex gap-4">
          <div class="text-rose-600 shrink-0">
            <!-- pin -->
            <svg viewBox="0 0 24 24" class="h-6 w-6 stroke-current stroke-[1.6]" fill="none">
              <path d="M12 21s7-4.4 7-10a7 7 0 1 0-14 0c0 5.6 7 10 7 10z"></path>
              <circle cx="12" cy="11" r="2"></circle>
            </svg>
          </div>
          <div>
            <div class="font-semibold text-brand-primary">Local Opportunities</div>
            <p class="text-sm text-neutral-700 mt-1">
              Work at Galway's best cafés and bars. Build relationships with local businesses in your area.
            </p>
          </div>
        </div>

        <div class="rounded-xl border border-neutral-100 bg-white p-5 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex gap-4">
          <div class="text-brand-primary shrink-0">
            <!-- trophy -->
            <svg viewBox="0 0 24 24" class="h-6 w-6 stroke-current stroke-[1.6]" fill="none">
              <path d="M8 21h8M12 17v4M5 4h14v3a5 5 0 0 1-5 5h-4a5 5 0 0 1-5-5V4z"></path>
              <path d="M5 6H3a3 3 0 0 0 3 3M19 6h2a3 3 0 0 1-3 3"></path>
            </svg>
          </div>
            <div>
              <div class="font-semibold text-brand-primary">Build Your Reputation</div>
              <p class="text-sm text-neutral-700 mt-1">
                Earn reviews and ratings that help you get more bookings. Top performers get priority placement.
              </p>
            </div>
        </div>
      </div>

      <!-- CTA -->
      <div class="mt-8">
        <a href="#signup" class="block w-full text-center px-6 py-4 rounded-md bg-brand-secondary text-black font-semibold hover:brightness-95">
          Join as Barista
        </a>
        <div class="mt-3 text-center text-xs text-neutral-600">
          Free to join • No upfront costs • Get paid weekly
        </div>
      </div>
    </div>
  </div>
</section>