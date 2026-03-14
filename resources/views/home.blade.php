<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>

<body>
    @auth
    <div class="flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white border border-gray-300 rounded-lg shadow p-6 text-center">
            <h1 class="text-2xl font-semibold text-gray-800 mb-6">
                Hi, {{ auth()->user()->name }}!
            </h1>
            <form action="/logout" method="POST">
                @csrf
                <button
                    type="submit"
                    class="w-20 bg-red-600 text-white py-2 rounded-md hover:bg-red-700 transition font-medium">
                    Logout
                </button>
            </form>
        </div>
    </div>
    <div class="w-full max-w-xl mx-auto bg-white border border-gray-300 rounded-lg shadow p-6 mt-6">
        <h2 class="text-xl font-semibold mb-4">Create New Post</h2>
        <form action="/add-post" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Title
                </label>
                <input
                    type="text"
                    name="title"
                    placeholder="Post title"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Body
                </label>
                <textarea
                    name="body"
                    rows="4"
                    placeholder="Write your post..."
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
                Add Post
            </button>
        </form>
    </div>
    <div>
        @foreach (auth()->user()->getPosts()->latest()->get() as $post)
        <div class="w-full max-w-xl mx-auto bg-white border border-gray-300 rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">{{ $post->title }} by {{ $post->getUser->name }}</h2>
            <p class="text-gray-700 mb-4">{{ $post->body }}</p>
            <form action="/delete-post/{{ $post->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="w-20 bg-red-600 text-white py-2 rounded-md hover:bg-red-700 transition font-medium">
                    Delete
                </button>
            </form>
        </div>
        @endforeach
    </div>

    @else
    <div class="flex items-center justify-center bg-gray-100 py-6">
        <div class="w-full max-w-md bg-white border border-gray-300 rounded-lg shadow p-6">
            <h1 class="text-2xl font-semibold text-center mb-6">Register</h1>
            <form action="/register" method="POST" class="space-y-4">
                @csrf
                <input
                    type="text"
                    name="name"
                    placeholder="Name"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
                    Register
                </button>
            </form>
        </div>
        <div class="w-full max-w-md bg-white border border-gray-300 rounded-lg shadow p-6 ml-10">
            <h1 class="text-2xl font-semibold text-center mb-6">Log in</h1>
            <form action="/login" method="POST" class="space-y-4">
                @csrf
                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
                    Submit
                </button>
            </form>
        </div>
    </div>
    @endauth
</body>

</html>