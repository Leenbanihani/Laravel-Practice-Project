
<x-layout>
    <x-slot:title>
        Welcome | BookShelf
    </x-slot:title>

    <!-- Hero Section -->
    <section class="bg-blue-50 rounded-2xl px-8 py-16 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
            Welcome to <span class="text-blue-600">BookShelf</span>
        </h1>

        <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-8">
            Discover your next favorite book, explore different genres,
            and find amazing stories from talented authors.
        </p>

        <a href="/books"
           class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg
                  font-semibold hover:bg-blue-700 transition">
            Explore Books
        </a>
    </section>

    <!-- Features Section -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">

        <a href="/books" class="block hover:shadow-lg focus:ring-2 bg-white shadow-md rounded-xl p-6 text-center">
            <div class="text-4xl mb-4">📚</div>
            <h2 class="text-xl font-bold mb-3">Explore Books</h2>
            <p class="text-gray-600">
                Browse our collection and discover books worth reading.
            </p>
        </a>

        <a href="/genres" class="block hover:shadow-lg focus:ring-2 bg-white shadow-md rounded-xl p-6 text-center">
            <div class="text-4xl mb-4">🏷️</div>
            <h2 class="text-xl font-bold mb-3">Discover Genres</h2>
            <p class="text-gray-600">
                Find books based on your favorite genres and interests.
            </p>
        </a>

        <a href="/authors" class="block hover:shadow-lg focus:ring-2 bg-white shadow-md rounded-xl p-6 text-center">
            <div class="text-4xl mb-4">✍️</div>
            <h2 class="text-xl font-bold mb-3">Meet Authors</h2>
            <p class="text-gray-600">
                Learn more about the authors behind your favorite books.
            </p>
        </a>

    </section>

    <!-- Call to Action -->
    <section class="text-center mt-14">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            Ready to find your next read?
        </h2>

        <a href="/books"
           class="text-blue-600 font-semibold hover:underline">
            Browse All Books →
        </a>
    </section>
</x-layout>
