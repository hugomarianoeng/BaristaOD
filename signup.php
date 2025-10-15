<?php
// signup.php — Create Account page
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bar Sitting — Create Account</title>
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

          <h1 class="mt-4 text-2xl font-semibold text-neutral-900">Create Account</h1>
          <p class="mt-1 text-sm text-neutral-600">Join Bar Sitting to start hiring or finding shifts.</p>

          <form class="mt-6 space-y-4" action="/signup.php" method="post">
            <!-- name -->
            <label class="block text-left text-sm font-medium text-neutral-700">Full Name</label>
            <input type="text" name="name" required placeholder="Your full name"
                   class="w-full rounded-md border border-neutral-200 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand.secondary/70" />

            <!-- email -->
            <label class="block text-left text-sm font-medium text-neutral-700">Email</label>
            <input type="email" name="email" required placeholder="you@email.com"
                   class="w-full rounded-md border border-neutral-200 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand.secondary/70" />

            <!-- password -->
            <label class="block text-left text-sm font-medium text-neutral-700">Password</label>
            <input type="password" name="password" required placeholder="Create a password"
                   class="w-full rounded-md border border-neutral-200 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand.secondary/70" />

            <!-- role -->
            <label class="block text-left text-sm font-medium text-neutral-700">I am signing up as</label>
            <select name="role" class="w-full rounded-md border border-neutral-200 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand.secondary/70">
              <option value="cafe">Café/Bar Owner</option>
              <option value="barista">Barista</option>
            </select>

            <button type="submit"
                    class="w-full mt-2 inline-flex justify-center rounded-md bg-brand.primary text-white font-semibold py-2.5 hover:brightness-110">
              Create Account
            </button>
          </form>

          <p class="mt-5 text-sm text-neutral-600">
            Already have an account?
            <a href="/login.php" class="text-brand.primary font-medium hover:underline">Sign in</a>
          </p>
        </div>
      </div>
    </div>
  </main>
</body>
</html>