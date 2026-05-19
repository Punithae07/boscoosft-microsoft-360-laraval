@include('partials.header')

<main class="py-24">
  <div class="max-w-3xl mx-auto px-6">
    <div class="rounded-3xl bg-white p-10 shadow-lg">
      <h1 class="text-3xl font-bold mb-4">Admin Login</h1>
      @if($errors->any())
        <div class="mb-4 rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700">
          {{ $errors->first() }}
        </div>
      @endif
      <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Email</span>
          <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none" />
        </label>
        <label class="block">
          <span class="text-sm font-semibold text-slate-700">Password</span>
          <input type="password" name="password" required class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none" />
        </label>
        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-violet-700 to-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/20 transition hover:opacity-95">Sign in</button>
      </form>
    </div>
  </div>
</main>

@include('partials.footer')
