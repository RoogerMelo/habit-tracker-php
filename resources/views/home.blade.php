<x-layout>

    <main class="py-10">

    <h1 class="text-3xl font-bold underline text-red-600">
        Hello world!
    </h1>

    @auth
        <p>
            Bem vindo, {{ auth()->user()->name }}!
        </p>
    @endauth

    </main>

    
</x-layout>