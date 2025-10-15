<?php
// Top navigation + Tailwind CDN
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bar Sitting — Find Your Perfect Barista</title>
    <meta name="description" content="Bar Sitting connects Galway cafés and bars with qualified, flexible baristas. Need last-minute coverage or seeking flexible work? We’ve got the solution." />
    <link rel="icon" href="/assets/img/favicon.png" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                primary: '#7C1F39',   // deep burgundy for headlines/buttons
                secondary: '#F4C22B', // warm yellow accent
                text: '#3B3B3B',
                soft: '#FAF6EF'       // soft background wash
              }
            }
          }
        }
      }
    </script>
  </head>
  <body class="antialiased text-brand-text bg-white">
    <!-- Top Nav -->
    <header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-neutral-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <img src="/assets/img/logo.png" alt="Bar Sitting logo" class="h-8 w-8 rounded" />
          <span class="font-semibold text-lg">Bar Sitting</span>
        </div>
        <nav class="hidden md:flex items-center gap-8">
          <a href="#how-it-works" class="hover:text-brand-primary">How It Works</a>
          <a href="#for-cafes" class="hover:text-brand-primary">For Cafés</a>
          <a href="#for-baristas" class="hover:text-brand-primary">For Baristas</a>
          <a href="#about" class="hover:text-brand-primary">About</a>
        </nav>
        <div class="flex items-center gap-3">
          <a href="#" class="hidden sm:inline-flex text-sm px-3 py-2 rounded-md border border-neutral-200 hover:bg-neutral-50">Sign In</a>
          <a href="#get-started" class="inline-flex text-sm px-4 py-2 rounded-md bg-brand-secondary text-black font-medium hover:brightness-95">Get Started</a>
        </div>
      </div>
    </header>