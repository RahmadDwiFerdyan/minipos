<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="flex min-h-screen bg-gray-100 items-center justify-center">
    <div class="w-full max-w-md p-8 bg-white shadow-md rounded">
      <h1 class="mb-6 text-2xl font-bold text-center">Login Admin</h1>
      @if (session("error"))
        <div class="p-3 mb-4 text-red-700 bg-red-100 rounded">
          {{ session("error") }}
        </div>
      @endif

      <form action="{{ route("login.process") }}" method="POST">
        @csrf
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Email</label>
          <input
            type="email"
            name="email"
            class="w-full px-3 py-2 border rounded"
            required
          />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Password</label>
          <input
            type="password"
            name="password"
            class="w-full px-3 py-2 border rounded"
            required
          />
        </div>
        <button
          type="submit"
          class="w-full py-2 text-white bg-blue-600 rounded hover:bg-blue-700"
        >
          Login
        </button>
      </form>
    </div>
  </body>
</html>
