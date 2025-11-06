<header class="bg-stone-950 border border-green-500">
    <nav class="container mx-auto px-4 md:px-8 h-16 flex items-center justify-between">
        <div class="text-green-500 text-xl md:text-2xl font-bold font-mono">
            <a href="{{ url('/') }}">> CodeBlog</a>
        </div>

        <button id="menuBtn" class="md:hidden text-green-500 text-2xl">☰</button>

        <ul class="hidden md:flex space-x-6 lg:space-x-8 text-green-500 font-mono text-base lg:text-xl font-medium">
            <li><a href="{{ route ('blog.index') }}" class="hover:underline">Inicio</a></li>
            <li><a href="{{ route ('blog.articulos') }}" class="hover:underline">Articulos</a></li>
            <li><a href="{{ route ('blog.tutoriales') }}" class="hover:underline">Tutoriales</a></li>
            <li><a href="{{ route ('blog.contacto') }}" class="hover:underline">Contacto</a></li>
        </ul>
    </nav>

    <div id="mobileMenu" class="hidden md:hidden bg-stone-950 border-t border-green-500">
        <ul class="flex flex-col space-y-4 p-4 text-green-500 font-mono text-lg font-medium">
            <li><a href="{{ route ('blog.index') }}" class="hover:underline">Inicio</a></li>
            <li><a href="{{ route ('blog.articulos') }}" class="hover:underline">Articulos</a></li>
            <li><a href="{{ route ('blog.tutoriales') }}" class="hover:underline">Tutoriales</a></li>
            <li><a href="{{ route ('blog.contacto') }}" class="hover:underline">Contacto</a></li>
        </ul>
    </div>
</header>
