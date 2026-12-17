<x-layout>

    <main class="py-10">
        <section class="bg-white max-w-[600px] mx-auto p-6 border-2 mt-4">

            <h1 class="text-3xl font-bold">
                Faça Login
            </h1>

            <p>
                Insira os seus dados para acessar
            </p>


            <form action="/login" method="POST" class="flex flex-col gap-4 mt-4">
                @csrf


                <div class="flex flex-col gap-2">

                    <label for="email">
                        Email
                    </label>

                    <input type="text" name="email" placeholder="seu@email.com"
                        class="bg-white border-2 p-2 @error('email') border-red-500 @enderror">

                    <p>
                        @error('email')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                        @enderror
                    </p>
                </div>


                <div class="flex flex-col gap-2">
                    <label for="password">
                        Senha
                    </label>

                    <input type="password" name="password" placeholder="**********"
                        class="bg-white border-2 p-2 @error('password') border-red-500 @enderror">

                    <p>
                        @error('password')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                        @enderror
                    </p>
                </div>

                <button type="submit" class="bg-white border-2 p-2 mt-2">
                    Entrar
                </button>

                <p class="text-center">
                    Não tem uma conta?
                    <a href="{{ route('site.register') }}" class="underline hover:opacity-50 transition">
                        Registre-se
                    </a>
                </p>

            </form>

        </section>
    </main>


</x-layout>