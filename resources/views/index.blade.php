@extends('layouts.app')

@section('title', 'CodeBlog - Blog de Programación')

@section('content')


    <section class="bg-stone-950 border-x border-b border-green-500">
        <div class="container mx-auto px-4 md:px-8 py-6 md:py-8 text-center">
            <h1 class="text-green-500 text-2xl md:text-3xl lg:text-4xl font-bold font-mono mb-2 md:mb-4">
                Blog de programación
            </h1>
            <p class="text-green-500 text-base md:text-xl">
                // Aprendiendo a programar línea por línea
            </p>
        </div>
    </section>

    <main class="container mx-auto px-4 md:px-8 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <article class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-4">
                        ¿Cómo empezar en HTML?
                    </h2>
                    <p class="text-stone-300 text-base md:text-xl font-mono leading-relaxed mb-6">
                        ¿Quieres crear sitios web pero no sabes por dónde empezar? HTML es tu primer paso y es más fácil de lo que crees. Descubre qué es HTML, por qué es esencial para cualquier desarrollador web, y cómo puedes escribir tu primera línea de código hoy mismo. No necesitas experiencia previa, solo ganas de aprender.
                    </p>
                    <button class="w-full sm:w-48 bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </article>

                <article class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-4">
                        ¿Cualés son los mejores frameroks para CSS?
                    </h2>
                    <p class="text-stone-300 text-base md:text-xl font-mono leading-relaxed mb-6">
                        ¿Cansado de escribir CSS desde cero para cada proyecto? Los frameworks CSS te permiten diseñar interfaces profesionales en minutos. Descubre cuáles son los más populares en 2025, sus ventajas y desventajas, y cuál deberías elegir según tu tipo de proyecto. Desde Tailwind hasta Bootstrap, te mostramos las opciones que están dominando el desarrollo web moderno.
                    </p>
                    <button class="w-full sm:w-48 bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </article>

                <article class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-4">
                        Aprende Laravel desde cero
                    </h2>
                    <p class="text-stone-300 text-base md:text-xl font-mono leading-relaxed mb-6">
                        Laravel es el framework PHP más popular del mundo, y por buenas razones. Si quieres construir aplicaciones web robustas y escalables, Laravel es tu mejor aliado. Descubre qué hace tan especial a este framework, qué necesitas saber antes de empezar, y cómo dar tus primeros pasos en el desarrollo backend profesional. Tu camino hacia aplicaciones web completas comienza aquí.
                    </p>
                    <button class="w-full sm:w-48 bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors">
                        Ver más  ▽
                    </button>
                </article>
            </div>

            <div class="space-y-6">

                <aside class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6">
                        Categorías
                    </h3>
                    <ul class="text-stone-300 text-lg md:text-xl font-medium font-mono space-y-3">
                        <li><span class="text-green-500">> </span>HTML</li>
                        <li><span class="text-green-500">> </span>CSS</li>
                        <li><span class="text-green-500">> </span>JS</li>
                        <li><span class="text-green-500">> </span>PHP</li>
                        <li><span class="text-green-500">> </span>PYTHON</li>
                        <li><span class="text-green-500">> </span>C#</li>
                        <li><span class="text-green-500">> </span>JAVA</li>
                    </ul>
                </aside>

                <aside class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6">
                        Articulos populares
                    </h3>
                    <ul class="text-stone-300 text-lg md:text-xl font-medium font-mono space-y-3">
                        <li><span class="text-green-500">> </span>Cómo usar el flexbox</li>
                        <li><span class="text-green-500">> </span>Introducción a Grid</li>
                        <li><span class="text-green-500">> </span>Comandos básicos de GIT</li>
                        <li><span class="text-green-500">> </span>Debugging en PHP</li>
                        <li><span class="text-green-500">> </span>Terminal de Linux</li>
                    </ul>
                </aside>

                <aside class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6">
                        Recursos gratis
                    </h3>
                    <ul class="text-stone-300 text-lg md:text-xl font-medium font-mono space-y-3">
                        <li><span class="text-green-500">> </span>Iconos</li>
                        <li><span class="text-green-500">> </span>Imágenes</li>
                        <li><span class="text-green-500">> </span>Plantillas</li>
                        <li><span class="text-green-500">> </span>Libros</li>
                    </ul>
                </aside>
            </div>
        </div>
    </main>

@endsection
