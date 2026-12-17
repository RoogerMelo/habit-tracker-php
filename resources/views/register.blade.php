<x-layout>

    <main class="py-10">
        <section class="bg-white max-w-[600px] mx-auto p-10 border-2 mt-4">

            <h1 class="text-3xl font-bold">
                Registre-se
            </h1>

            <p>
Preencha as informações para se cadastrar no Habit tracker!
            </p>


            <form action="{{ route('auth.register') }}" method="POST" class="flex flex-col gap-4 mt-4">
                @csrf

                
                <div class="flex flex-col gap-2">

                    <label for="name">
                        Nome
                    </label>

                    <input 
                        type="text" 
                        name="name" placeholder="Seu Nome"
                        class="bg-white border-2 p-2 @error('name') border-red-500 @enderror"
                    >

                    <p>
                        @error('name')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                        @enderror
                    </p>
                </div>



                <div class="flex flex-col gap-2">

                    <label for="email">
                        Email
                    </label>

                    <input 
                        type="text" 
                        name="email" 
                        placeholder="seu@email.com"
                        class="bg-white border-2 p-2 @error('email') border-red-500 @enderror"
                    >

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

                    <input 
                        type="password" 
                        name="password" 
                        placeholder="**********"
                        class="bg-white border-2 p-2 @error('password') border-red-500 @enderror"
                        >
                </div>


                <div class="flex flex-col gap-2">
                    <label for="password_confirmation">
                        Repita sua senha
                    </label>

                    <input 
                        type="password" 
                        name="password_confirmation" 
                        placeholder="**********"
                        class="bg-white border-2 p-2 @error('password') border-red-500 @enderror"
                        >

                    <p>
                        @error('password')
                        <span class="text-red-500 text-sm">
                            {{ $message }}
                        </span>
                        @enderror
                    </p>
                </div>

                
                <button type="submit" class="bg-white border-2 p-2 mt-2">
                    Registrar
                </button>

            </form>

            <p class="text-center mt-4">
                    Já tem uma conta?
                    <a href="{{ route('site.login') }}" class="underline hover:opacity-50 transition">
                        Faça Login 
                    </a>
            </p>
                

        </section>
    </main>


</x-layout>