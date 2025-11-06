@extends('layouts.app')

@section('title', 'CodeBlog - Tutoriales de Programación')

@section('body-class', 'bg-neutral-800')

@section('content')

    <section class="bg-stone-950 border-x border-b border-green-500">
        <div class="container mx-auto px-4 md:px-8 py-6 md:py-8 text-center">
            <h1 class="text-green-500 text-2xl md:text-3xl lg:text-4xl font-bold font-mono mb-2 md:mb-4">
                Tutoriales de programación
            </h1>
            <p class="text-green-500 text-base md:text-xl">
                // Aprende a programar desde cero paso a paso
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-4 md:px-8 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <article class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-4">
                        HTML: Tu primera página web
                    </h2>
                    <div class="text-stone-300 text-base md:text-xl font-mono leading-relaxed mb-6">
                        <p>Aprende a crear tu primera página web con HTML, desde la estructura básica hasta formularios y tablas.</p>
                        <p class="mt-2">Etiquestas básicas</p>
                        <p>Formularios y tablas</p>
                        <p>Estructura semántica.</p>
                    </div>
                    <button class="w-full sm:w-56 bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Comenzar Tutorial
                    </button>
                </article>

                <article class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-4">
                        CSS: Diseño profesional
                    </h2>
                    <div class="text-stone-300 text-base md:text-xl font-mono leading-relaxed mb-6">
                        <p>Domina Flexbox y Grid para crear diseños responsivos y modernos.</p>
                        <p class="mt-2">Flexbox para layouts</p>
                        <p>CSS Grid para estructuras complejas</p>
                        <p>Animaciones y transiciones</p>
                    </div>
                    <button class="w-full sm:w-56 bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Comenzar Tutorial
                    </button>
                </article>

                <article class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-4">
                        PHP desde Cero: Guía para Principiantes
                    </h2>
                    <div class="text-stone-300 text-base md:text-xl font-mono leading-relaxed mb-6">
                        <p>Sintaxis básica y variables</p>
                        <p>Conexión a bases de datos MySQL</p>
                        <p>Formularios y validación de datos</p>
                        <p>Sesiones y autenticación de usuarios</p>
                        <p>Proyectos prácticos desde el inicio</p>
                    </div>
                    <button class="w-full sm:w-56 bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Comenzar Tutorial
                    </button>
                </article>
            </div>

            <div class="space-y-6">

                <aside class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6 text-center">
                        Niveles de dificultad
                    </h3>
                    <ul class="text-stone-300 text-lg md:text-xl font-medium font-mono space-y-3">
                        <li><span class="text-green-500">> </span>Principiante</li>
                        <li><span class="text-green-500">> </span>Intermedio</li>
                        <li><span class="text-green-500">> </span>Avanzado</li>
                    </ul>
                </aside>

                <aside class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6">
                        Lenguajes
                    </h3>
                    <ul class="text-stone-300 text-lg md:text-xl font-medium font-mono space-y-3">
                        <li><span class="text-green-500">> </span>JS</li>
                        <li><span class="text-green-500">> </span>PHP</li>
                        <li><span class="text-green-500">> </span>PYTHON</li>
                        <li><span class="text-green-500">> </span>JAVA</li>
                    </ul>
                </aside>

                <aside class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6">
                        Proximos tutoriales
                    </h3>
                    <ul class="text-stone-300 text-lg md:text-xl font-medium font-mono space-y-3">
                        <li><span class="text-green-500">> </span>Base de datos con SQL</li>
                        <li><span class="text-green-500">> </span>Laravel</li>
                        <li><span class="text-green-500">> </span>C# desde cero</li>
                    </ul>
                </aside>
            </div>
        </div>
    </main>

@endsection
