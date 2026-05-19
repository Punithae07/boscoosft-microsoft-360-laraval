@include('partials.header')

<main class="py-12">
  <div class="max-w-3xl mx-auto px-6">
    <h1 class="text-2xl font-bold mb-4">Edit Contact</h1>
    @if($errors->any())
      <div class="mb-4 text-red-600">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('admin.contacts.update', $contact) }}">
      @csrf @method('PUT')
      <label class="block mb-3">Name<input name="name" value="{{ old('name', $contact->name) }}" class="w-full border px-3 py-2 rounded" required></label>
      <label class="block mb-3">Email<input name="email" value="{{ old('email', $contact->email) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Phone<input name="phone" value="{{ old('phone', $contact->phone) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Source<input name="source" value="{{ old('source', $contact->source) }}" class="w-full border px-3 py-2 rounded"></label>
      <label class="block mb-3">Status
        <select name="status" class="w-full border px-3 py-2 rounded">
          @foreach(['new','contacted','qualified','converted','lost'] as $s)
            <option value="{{ $s }}" {{ $contact->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </label>
      <label class="block mb-3">Notes<textarea name="notes" class="w-full border px-3 py-2 rounded">{{ old('notes', $contact->notes) }}</textarea></label>
      <div class="flex gap-3">
        <button class="rounded bg-gradient-to-b from-[#6f4dcc] to-[#56329f] px-4 py-2 text-white">Save</button>
        <a href="{{ route('admin.contacts.index') }}" class="rounded border px-4 py-2">Cancel</a>
      </div>
    </form>
  </div>
</main>

@include('partials.footer')
