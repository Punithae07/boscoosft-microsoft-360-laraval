@include('partials.header')

<main class="py-24">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
      <div>
        <h1 class="text-4xl font-bold text-slate-950 mb-4">Contact Boscosoft</h1>
        <p class="text-lg leading-8 text-slate-700 mb-8">Reach out for Microsoft Dynamics 365 CRM consulting, implementation, customization, or support. Submit your details and one of our team members will contact you shortly.</p>

        <div class="space-y-6 rounded-3xl bg-white p-8 shadow-lg">
          <div>
            <h2 class="text-xl font-semibold text-slate-900">Office</h2>
            <p class="text-slate-600">Boscosoft Technologies</p>
            <p class="text-slate-600">Email: <a href="mailto:info@boscosoft.com" class="text-violet-700">info@boscosoft.com</a></p>
            <p class="text-slate-600">Phone: <a href="tel:+1234567890" class="text-violet-700">+1 234 567 890</a></p>
          </div>
          <div>
            <h2 class="text-xl font-semibold text-slate-900">Working hours</h2>
            <p class="text-slate-600">Monday - Friday: 9:00 AM - 6:00 PM</p>
          </div>
        </div>
      </div>

      <div class="rounded-3xl bg-white p-8 shadow-lg">
        <h2 class="text-3xl font-bold mb-4">Send us a message</h2>
        @if(session('success'))
          <div class="mb-6 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
          <div class="mb-6 rounded-xl bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('contact.submit') }}" class="space-y-5">
          @csrf
          <label class="block">
            <span class="text-sm font-semibold text-slate-700">Name</span>
            <input type="text" name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none" />
          </label>
          <label class="block">
            <span class="text-sm font-semibold text-slate-700">Email</span>
            <input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none" />
          </label>
          <label class="block">
            <span class="text-sm font-semibold text-slate-700">Phone</span>
            <input type="text" name="phone" value="{{ old('phone') }}" class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none" />
          </label>
          <label class="block">
            <span class="text-sm font-semibold text-slate-700">Company or Source</span>
            <input type="text" name="source" value="{{ old('source') }}" class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none" />
          </label>
          <label class="block">
            <span class="text-sm font-semibold text-slate-700">Message</span>
            <textarea name="notes" rows="5" class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900 focus:border-violet-500 focus:outline-none">{{ old('notes') }}</textarea>
          </label>
          <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-violet-700 to-sky-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/20 transition hover:opacity-95">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</main>

@include('partials.footer')
