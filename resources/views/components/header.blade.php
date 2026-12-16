<header class="bg-white border-b-2 flex items-center justify-between p-4">
    

    {{-- LOGO --}}

    <div>
         logo
    </div>


    {{-- GITHUB --}}

    <div >
         github

     @auth
     <form action="{{ route('auth.logout') }}" method="POST" class="inline">
          @csrf
          <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-lg">
               Logout
          </button>
     </form>
     @endauth

     @guest
     <a href="{{ route('site.login') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg">
          Login
     </a>
     @endguest

    </div>
     

</header>