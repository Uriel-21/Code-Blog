@extends('layouts.app')

@section('title', 'CodeBlog - Artículos de Programación')
@section('body-class', 'bg-neutral-800')

@section('content')

<section class="bg-stone-950 border-x border-b border-green-500">
        <div class="container mx-auto px-4 md:px-8 py-6 md:py-8 text-center">
            <h1 class="text-green-500 text-2xl md:text-3xl lg:text-4xl font-bold font-mono mb-2 md:mb-4">
                Articulos de programación
            </h1>
            <p class="text-green-500 text-base md:text-xl">
                // Aprende y mantente informado sobre el mundo de la programación y tecnología
            </p>
        </div>
    </section>

    <main class="container mx-auto px-4 md:px-6 lg:px-8 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 lg:gap-8">
            <!-- Article 1 -->
            <article class="bg-stone-950 border border-green-500 overflow-hidden flex flex-col">
                <!-- Se ajusta según el tamaño de pantalla -->
                <img src="{{ asset('img/LogoPHP.png') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="p-4 md:p-5 lg:p-6 flex-1 flex flex-col">
                    <h2 class="text-green-500 text-base sm:text-lg md:text-xl lg:text-2xl font-bold font-mono mb-3 md:mb-4">
                        Prepárate para una prueba Técnica de PHP
                    </h2>
                    <p class="text-stone-300 text-sm sm:text-base md:text-lg lg:text-xl font-mono leading-relaxed mb-4 md:mb-6 flex-1">
                        Las pruebas técnicas son el paso decisivo para conseguir ese trabajo que buscas. Descubre los temas más evaluados, las preguntas frecuentes y cómo resolver ejercicios de código bajo presión. Prepárate correctamente y aumenta tus posibilidades de éxito.
                    </p>
                    <button onclick="openModal(1)" class="w-full sm:w-auto sm:self-start px-6 bg-black border border-green-500 text-green-500 text-base md:text-lg lg:text-xl font-bold font-mono py-2.5 md:py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </div>
            </article>

            <article class="bg-stone-950 border border-green-500 overflow-hidden flex flex-col">
                <img src="{{ asset('img/Lenguajes.jpg') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="p-4 md:p-5 lg:p-6 flex-1 flex flex-col">
                    <h2 class="text-green-500 text-base sm:text-lg md:text-xl lg:text-2xl font-bold font-mono mb-3 md:mb-4">
                        Las Tecnologías Más Demandadas en 2025
                    </h2>
                    <p class="text-stone-300 text-sm sm:text-base md:text-lg lg:text-xl font-mono leading-relaxed mb-4 md:mb-6 flex-1">
                        El mercado tech cambia constantemente. Descubre qué lenguajes, frameworks y herramientas están buscando las empresas este año y en cuáles vale la pena invertir tu tiempo para impulsar tu carrera como desarrollador.
                    </p>
                    <button onclick="openModal(2)" class="w-full sm:w-auto sm:self-start px-6 bg-black border border-green-500 text-green-500 text-base md:text-lg lg:text-xl font-bold font-mono py-2.5 md:py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </div>
            </article>

            <article class="bg-stone-950 border border-green-500 overflow-hidden flex flex-col">
                <img src="{{ asset('img/SQLNOSQL.png') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="p-4 md:p-5 lg:p-6 flex-1 flex flex-col">
                    <h2 class="text-green-500 text-base sm:text-lg md:text-xl lg:text-2xl font-bold font-mono mb-3 md:mb-4">
                        SQL vs NoSQL: ¿Qué Base de Datos Usar?
                    </h2>
                    <p class="text-stone-300 text-sm sm:text-base md:text-lg lg:text-xl font-mono leading-relaxed mb-4 md:mb-6 flex-1">
                        Elegir la base de datos correcta puede hacer o romper tu proyecto. Descubre las diferencias clave entre SQL y NoSQL, cuándo usar cada una, y qué opciones como MySQL, PostgreSQL o MongoDB se adaptan mejor a tus necesidades.
                    </p>
                    <button onclick="openModal(3)" class="w-full sm:w-auto sm:self-start px-6 bg-black border border-green-500 text-green-500 text-base md:text-lg lg:text-xl font-bold font-mono py-2.5 md:py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </div>
            </article>

            <article class="bg-stone-950 border border-green-500 overflow-hidden flex flex-col">
                <img src="{{ asset('img/Desarrollo-Web.png') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="p-4 md:p-5 lg:p-6 flex-1 flex flex-col">
                    <h2 class="text-green-500 text-base sm:text-lg md:text-xl lg:text-2xl font-bold font-mono mb-3 md:mb-4">
                        Cómo Estructurar un Proyecto Web Profesional
                    </h2>
                    <p class="text-stone-300 text-sm sm:text-base md:text-lg lg:text-xl font-mono leading-relaxed mb-4 md:mb-6 flex-1">
                        Una buena estructura es la base de un código mantenible y escalable. Aprende a organizar tus carpetas, archivos y recursos como lo hacen los profesionales. Descubre patrones de arquitectura, mejores prácticas y cómo evitar el caos en proyectos grandes.
                    </p>
                    <button onclick="openModal(4)" class="w-full sm:w-auto sm:self-start px-6 bg-black border border-green-500 text-green-500 text-base md:text-lg lg:text-xl font-bold font-mono py-2.5 md:py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </div>
            </article>
        </div>
    </main>

    <div id="modal1" class="modal fixed inset-0 bg-black bg-opacity-75 items-center justify-center z-50 p-4">
        <div class="bg-stone-950 border-2 border-green-500 max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-stone-950 border-b border-green-500 p-4 flex justify-between items-center">
                <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono">Prepárate para una prueba Técnica de PHP</h2>
                <button onclick="closeModal(1)" class="text-green-500 text-3xl hover:text-green-400">&times;</button>
            </div>
            <div class="p-6">
                <img src="{{ asset('img/LogoPHP.png') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="text-stone-300 text-lg font-mono space-y-4">
                    <p>Las pruebas técnicas son el paso decisivo para conseguir ese trabajo que buscas. Descubre los temas más evaluados, las preguntas frecuentes y cómo resolver ejercicios de código bajo presión.</p>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Temas más evaluados:</h3>
                    <ul class="list-none space-y-2 ml-4">
                        <li><span class="text-green-500">></span> Programación Orientada a Objetos (POO)</li>
                        <li><span class="text-green-500">></span> Arrays y manejo de datos</li>
                        <li><span class="text-green-500">></span> Consultas SQL y bases de datos</li>
                        <li><span class="text-green-500">></span> APIs REST y JSON</li>
                        <li><span class="text-green-500">></span> Sesiones y autenticación</li>
                    </ul>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Consejos para el éxito:</h3>
                    <p>Practica algoritmos básicos, repasa patrones de diseño, y familiarízate con frameworks populares como Laravel. No olvides preparar preguntas para hacer al entrevistador.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="modal2" class="modal fixed inset-0 bg-black bg-opacity-75 items-center justify-center z-50 p-4">
        <div class="bg-stone-950 border-2 border-green-500 max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-stone-950 border-b border-green-500 p-4 flex justify-between items-center">
                <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono">Las Tecnologías Más Demandadas en 2025</h2>
                <button onclick="closeModal(2)" class="text-green-500 text-3xl hover:text-green-400">&times;</button>
            </div>
            <div class="p-6">

                <div class="text-stone-300 text-lg font-mono space-y-4">
                    <img src="{{ asset('img/Lenguajes.jpg') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                    <p>El mercado tech cambia constantemente. Descubre qué lenguajes, frameworks y herramientas están buscando las empresas este año y en cuáles vale la pena invertir tu tiempo.</p>
                    <h3 class="text-green-500 text-xl font-bold mt-6">> Lenguajes más demandados:</h3>
                    <ul class="list-none space-y-2 ml-4">
                        <li><span class="text-green-500">></span> Python (IA, Data Science, Backend)</li>
                        <li><span class="text-green-500">></span> JavaScript/TypeScript (Full Stack)</li>
                        <li><span class="text-green-500">></span> Go (Microservicios, Cloud)</li>
                        <li><span class="text-green-500">></span> Rust (Sistemas de alto rendimiento)</li>
                    </ul>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Frameworks imprescindibles:</h3>
                    <ul class="list-none space-y-2 ml-4">
                        <li><span class="text-green-500">></span> React/Next.js para frontend</li>
                        <li><span class="text-green-500">></span> Node.js/Express para backend</li>
                        <li><span class="text-green-500">></span> Django/FastAPI para Python</li>
                        <li><span class="text-green-500">></span> Laravel para PHP</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div id="modal3" class="modal fixed inset-0 bg-black bg-opacity-75 items-center justify-center z-50 p-4">
        <div class="bg-stone-950 border-2 border-green-500 max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-stone-950 border-b border-green-500 p-4 flex justify-between items-center">
                <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono">SQL vs NoSQL: ¿Qué Base de Datos Usar?</h2>
                <button onclick="closeModal(3)" class="text-green-500 text-3xl hover:text-green-400">&times;</button>
            </div>
            <div class="p-6">
                <img src="{{ asset('img/SQLNOSQL.png') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="text-stone-300 text-lg font-mono space-y-4">
                    <p>Elegir la base de datos correcta puede hacer o romper tu proyecto. Descubre las diferencias clave entre SQL y NoSQL, cuándo usar cada una, y qué opciones se adaptan mejor a tus necesidades.</p>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Bases de datos SQL:</h3>
                    <ul class="list-none space-y-2 ml-4">
                        <li><span class="text-green-500">></span> MySQL - La más popular</li>
                        <li><span class="text-green-500">></span> PostgreSQL - La más potente</li>
                        <li><span class="text-green-500">></span> SQLite - Perfecta para proyectos pequeños</li>
                    </ul>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Bases de datos NoSQL:</h3>
                    <ul class="list-none space-y-2 ml-4">
                        <li><span class="text-green-500">></span> MongoDB - Documentos flexibles</li>
                        <li><span class="text-green-500">></span> Redis - Cache y datos en memoria</li>
                        <li><span class="text-green-500">></span> Cassandra - Alto rendimiento distribuido</li>
                    </ul>

                    <p class="mt-6">Usa SQL para datos estructurados y relaciones complejas. Usa NoSQL para escalabilidad horizontal y esquemas flexibles.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="modal4" class="modal fixed inset-0 bg-black bg-opacity-75 items-center justify-center z-50 p-4">
        <div class="bg-stone-950 border-2 border-green-500 max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-stone-950 border-b border-green-500 p-4 flex justify-between items-center">
                <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono">Cómo Estructurar un Proyecto Web Profesional</h2>
                <button onclick="closeModal(4)" class="text-green-500 text-3xl hover:text-green-400">&times;</button>
            </div>
            <div class="p-6">
                <img src="{{ asset('img/Desarrollo-Web.png') }}" alt="Prueba Técnica PHP" class="w-full h-48 sm:h-56 md:h-64 lg:h-80 mb-6 border border-green-500 object-cover">
                <div class="text-stone-300 text-lg font-mono space-y-4">
                    <p>Una buena estructura es la base de un código mantenible y escalable. Aprende a organizar tus carpetas, archivos y recursos como lo hacen los profesionales.</p>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Estructura básica recomendada:</h3>
                    <pre class="bg-black border border-green-500 p-4 overflow-x-auto text-sm">
proyecto/
├── src/
│   ├── components/
│   ├── pages/
│   ├── services/
│   └── utils/
├── public/
│   ├── images/
│   └── assets/
├── tests/
└── docs/</pre>

                    <h3 class="text-green-500 text-xl font-bold mt-6">> Mejores prácticas:</h3>
                    <ul class="list-none space-y-2 ml-4">
                        <li><span class="text-green-500">></span> Separar lógica de presentación</li>
                        <li><span class="text-green-500">></span> Usar nombres descriptivos</li>
                        <li><span class="text-green-500">></span> Documentar decisiones importantes</li>
                        <li><span class="text-green-500">></span> Mantener configuración separada</li>
                        <li><span class="text-green-500">></span> Incluir tests desde el inicio</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @endsection

@push('scripts')
    <script>
        // ¡Ya no incluimos el script del menú! Ese ya está en el layout.
        // Solo incluimos el script de los modales.
        function openModal(number) {
            document.getElementById('modal' + number).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(number) {
            document.getElementById('modal' + number).classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    </script>
@endpush
