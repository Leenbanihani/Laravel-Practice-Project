<x-layout>
    <x-slot:title>
        Genres | BookShelf
    </x-slot:title>

    <h1 class="text-3xl font-bold">Explore Genres</h1>

    @foreach ($genres as $genre)
        <div>
            <a href="/genres/{{ $genre->id }}">
                {{ $genre->name }}
            </a>
        </div>
    @endforeach
</x-layout>