<?php
// login.php — Sign In page
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bar Sitting — Sign In</title>
  <link rel="icon" href="/assets/img/favicon.png" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { primary: '#7C1F39', secondary: '#F4C22B', text: '#3B3B3B', soft: '#FAF6EF' }
          }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand.soft/60 via-white to-white text-brand-text antialiased">
  <div class="max-w-7xl mx-auto px-4 pt-6">
    <a href="/index.php" class="inline-flex items-center gap-2 text-sm text-neutral-600 hover:text-brand.primary">
      <!-- back arrow -->
      <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
      Back to Home
    </a>
  </div>

  <main class="px-4">
    <div class="max-w-md mx-auto mt-8">
      <div class="rounded-xl border border-neutral-200 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.08)]">
        <div class="px-6 py-6 text-center">
          <div class="flex items-center justify-center gap-2">
            <img src="/assets/img/logo.png" alt="Bar Sitting" class="h-8 w-8 rounded">
            <span class="text-xl font-semibold text-brand.primary">Bar Sitting</span>
          </div>

          <h1 class="mt-4 text-2xl font-semibold text-neutral-900">Sign In</h1>
          <p class="mt-1 text-sm text-neutral-600">Enter your account to continue</p>

          <form class="mt-6 space-y-4" action="/login.php" method="post">
            <!-- email -->
            <label class="block text-left text-sm font-medium text-neutral-700">Email</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                  <path d="M4 6h16v12H4z"></path><path d="M22 6l-10 7L2 6"></path>
                </svg>
              </span>
              <input type="email" name="email" required placeholder="you@email.com"
                     class="w-full rounded-md border border-neutral-200 pl-10 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand.secondary/70" />
            </div>

            <!-- password -->
            <label class="block text-left text-sm font-medium text-neutral-700 mt-2">Password</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                  <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
              </span>
              <input type="password" name="password" required placeholder="Your password"
                     class="w-full rounded-md border border-neutral-200 pl-10 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand.secondary/70" />
            </div>

            <button type="submit"
                    class="w-full mt-4 inline-flex justify-center rounded-md bg-brand.primary text-white font-semibold py-2.5 hover:brightness-110">
              Sign In
            </button>
          </form>

          <p class="mt-5 text-sm text-neutral-600">
            Don’t have an account?
            <a href="/signup.php" class="text-brand.primary font-medium hover:underline">Create one</a>
          </p>
        </div>
      </div>
    </div>
  </main>
</body>
</html>