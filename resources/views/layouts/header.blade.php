<header class="bg-white shadow px-6 py-4 flex justify-between items-center">

    <div>
        {{-- <h2 class="text-xl font-bold text-gray-800">
            Dashboard
        </h2> --}}

        {{-- <p class="text-sm text-gray-500">
            Welcome back, {{ auth()->user()->name }}
        </p> --}}
    </div>

    <div class="flex items-center gap-3">

        <div class="text-right">
            <p class="font-semibold text-gray-800">
                {{ auth()->user()->name }}
            </p>

            <p class="text-sm text-gray-500">
                Administrator
            </p>
        </div>

        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

    </div>

</header>