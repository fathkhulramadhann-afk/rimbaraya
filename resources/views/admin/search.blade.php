<form method="GET" action="{{ url()->current() }}" class="flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="{{ $ph ?? 'Cari...' }}" class="border rounded-lg px-3 py-2 text-sm">
    <button class="bg-gray-800 text-white px-4 rounded-lg text-sm">Cari</button>
    @if(request('q'))<a href="{{ url()->current() }}" class="px-2 py-2 text-sm text-gray-500">Reset</a>@endif
</form>
