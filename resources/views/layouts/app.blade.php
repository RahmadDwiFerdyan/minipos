<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mini POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>

  <body class="bg-gray-100">
    <div class="flex overflow-hidden h-screen">
      {{-- SIDEBAR --}}
      @include("layouts.sidebar")

      {{-- MAIN CONTENT --}}
      <div class="flex flex-col flex-1">
        {{-- HEADER --}}
        @include("layouts.header")

        {{-- PAGE CONTENT --}}
        <main class="flex-1 overflow-y-auto p-6">
          @if (session("success"))
            <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
              {{ session("success") }}
            </div>
          @endif

          @if (session("error"))
            <div class="p-3 mb-4 text-red-700 bg-red-100 rounded">
              {{ session("error") }}
            </div>
          @endif

          @if (session("warning"))
            <div class="p-3 mb-4 text-yellow-700 bg-yellow-100 rounded">
              {{ session("warning") }}
            </div>
          @endif

          @yield("content")
        </main>
      </div>
    </div>
  </body>
</html>
