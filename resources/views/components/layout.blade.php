
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'BookShelf' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen flex-col">

    <nav class="bg-gray-900 text-white px-8 py-4">
        <div class="container mx-auto flex flex-wrap gap-3 justify-between items-center">

            <h1 class="text-2xl font-bold"><a href="/">BookShelf</a></h1>

            <div class="flex gap-6">
                <x-navlink href="/books" :active="request()->is('books', 'books/*')">Books</x-navlink>
                <x-navlink href="/authors" :active="request()->is('authors', 'authors/*')">Authors</x-navlink>
                <x-navlink href="/genres" :active="request()->is('genres', 'genres/*')">Genres</x-navlink>
            </div>

        </div>
    </nav>
<main class="container mx-auto flex-1 p-8">
    {{ $slot }}
</main>
  




<footer class="bg-gray-900 text-white py-8 mt-10">

    <div class="container mx-auto px-8 flex flex-wrap gap-3 justify-between items-center">

        <div>
            <h2 class="text-xl font-bold">BookShelf</h2>
            <p class="text-gray-400 text-sm mt-2">
                BookShelf is your go-to platform for discovering and exploring a wide range of books across various genres. Whether you're a casual reader or a literary enthusiast, we provide you with the tools to find your next great read.
            </p>
        </div>

      
    </div>

    <div class="text-center text-gray-400 text-sm mt-6 border-t border-gray-700 pt-4">
        &copy; 2026 BookShelf. All rights reserved.
    </div>

</footer>

</body>
</html>
