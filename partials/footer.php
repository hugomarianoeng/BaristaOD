<?php
// Full-width footer matching your screenshot
?>
<footer class="mt-16 bg-[#16213A] text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
      <!-- Brand/mission -->
      <div>
        <div class="flex items-center gap-3">
          <img src="/assets/img/logo.png" alt="Bar Sitting logo" class="h-8 w-8 rounded" />
          <span class="font-semibold text-lg">Bar Sitting</span>
        </div>
        <p class="mt-4 text-sm text-white/70 max-w-xs">
          Connecting Galway’s coffee culture with flexible, skilled baristas. Making staffing
          simple for cafés and work flexible for baristas.
        </p>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="font-semibold mb-3">Quick Links</h4>
        <ul class="space-y-2 text-sm text-white/80">
          <li><a class="hover:text-brand-secondary" href="#how-it-works">How it Works</a></li>
          <li><a class="hover:text-brand-secondary" href="#for-cafes">For Cafés</a></li>
          <li><a class="hover:text-brand-secondary" href="#for-baristas">For Baristas</a></li>
          <li><a class="hover:text-brand-secondary" href="#about">About Us</a></li>
        </ul>
      </div>

      <!-- Support -->
      <div>
        <h4 class="font-semibold mb-3">Support</h4>
        <ul class="space-y-2 text-sm text-white/80">
          <li><a class="hover:text-brand-secondary" href="#help">Help Center</a></li>
          <li><a class="hover:text-brand-secondary" href="#contact">Contact Us</a></li>
          <li><a class="hover:text-brand-secondary" href="#terms">Terms of Service</a></li>
          <li><a class="hover:text-brand-secondary" href="#privacy">Privacy Policy</a></li>
        </ul>
      </div>
      </div>

      <!-- Get in Touch -->
      <div>
        <h4 class="font-semibold mb-3">Get in Touch</h4>
        <ul class="space-y-3 text-sm">
          <li class="flex items-center gap-3">
            <!-- mail -->
            <svg viewBox="0 0 24 24" class="h-5 w-5 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M4 6h16v12H4z"></path><path d="M22 6l-10 7L2 6"></path>
            </svg>
            <a class="text-white/80 hover:text-brand-secondary" href="mailto:hello@barsitting.ie">hello@barsitting.ie</a>
          </li>
          <li class="flex items-center gap-3">
            <!-- phone -->
            <svg viewBox="0 0 24 24" class="h-5 w-5 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2c-3.19-.35-6.18-1.86-8.57-4.25S5.43 10.37 5.08 7.18A2 2 0 0 1 7.05 5h3a2 2 0 0 1 2 1.72l.3 2a2 2 0 0 1-.57 1.65l-1.2 1.2a16 16 0 0 0 6.4 6.4l1.2-1.2a2 2 0 0 1 1.65-.57l2 .3A2 2 0 0 1 22 16.92z"></path>
            </svg>
            <a class="text-white/80 hover:text-brand-secondary" href="tel:+35391123456">+353 91 123 456</a>
          </li>
          <li class="flex items-center gap-3">
            <!-- location -->
            <svg viewBox="0 0 24 24" class="h-5 w-5 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M12 21s7-4.4 7-10a7 7 0 1 0-14 0c0 5.6 7 10 7 10z"></path>
              <circle cx="12" cy="11" r="2"></circle>
            </svg>
            <span class="text-white/80">Galway, Ireland</span>
          </li>
        </ul>
      </div>
    </div>

    <div class="mt-8 border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-xs text-white/60">© <?php echo date('Y'); ?> Bar Sitting. All rights reserved.</p>
      <p class="text-xs text-white/60 inline-flex items-center gap-2">
        Made with
        <span class="inline-flex h-5 w-5 items-center justify-center rounded bg-white/10">☕</span>
        in Galway
      </p>
    </div>
  </div>
</footer>