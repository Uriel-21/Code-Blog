@extends('layouts.app')

@section('title', 'CodeBlog - Contáctanos')

@section('body-class', 'bg-neutral-800')

@section('content')

 <section class="bg-stone-950 border-x border-b border-green-500">
        <div class="container mx-auto px-4 md:px-8 py-6 md:py-8 text-center">
            <h1 class="text-green-500 text-2xl md:text-3xl lg:text-4xl font-bold font-mono mb-2 md:mb-4">
                Contáctanos
            </h1>
            <p class="text-green-500 text-base md:text-xl">
                // Tienes ¿Preguntas o sugerencias? hazlo llegar por medio del siguiente formulario
            </p>
        </div>
    </section>

    <main class="container mx-auto px-4 md:px-8 py-6 md:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">

            <div class="lg:col-span-2">
                <div class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h2 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-6">
                        Envíanos un mensaje
                    </h2>

                    <form id="contactForm" class="space-y-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">

                            <div>
                                <label for="nombre" class="block text-stone-300 text-lg md:text-xl font-bold font-mono mb-3">
                                    Nombre completo
                                </label>
                                <input
                                    type="text"
                                    id="nombre"
                                    name="nombre"
                                    required
                                    class="w-full bg-black border border-green-500 text-green-500 font-mono px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    placeholder="Tu nombre"
                                >
                            </div>


                            <div>
                                <label for="email" class="block text-stone-300 text-lg md:text-xl font-bold font-mono mb-3">
                                    Correo electrónico
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    required
                                    class="w-full bg-black border border-green-500 text-green-500 font-mono px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500"
                                    placeholder="tu@email.com"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="asunto" class="block text-stone-300 text-lg md:text-xl font-bold font-mono mb-3">
                                Asunto
                            </label>
                            <input
                                type="text"
                                id="asunto"
                                name="asunto"
                                required
                                class="w-full bg-black border border-green-500 text-green-500 font-mono px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="¿De qué trata tu mensaje?"
                            >
                        </div>

                        <div>
                            <label for="mensaje" class="block text-stone-300 text-lg md:text-xl font-bold font-mono mb-3">
                                Mensaje:
                            </label>
                            <textarea
                                id="mensaje"
                                name="mensaje"
                                rows="6"
                                required
                                class="w-full bg-black border border-green-500 text-green-500 font-mono px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 resize-none"
                                placeholder="Escribe tu mensaje aquí..."
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-black border border-green-500 text-green-500 text-lg md:text-xl font-bold font-mono py-3 hover:bg-green-500 hover:text-stone-950 transition-colors"
                        >
                            Enviar mensaje
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-stone-950 border border-green-500 p-4 md:p-6">
                    <h3 class="text-green-500 text-xl md:text-2xl font-bold font-mono mb-8">
                        Información de contacto
                    </h3>

                    <div class="space-y-6 text-lg md:text-xl font-medium font-mono">

                        <div>
                            <span class="text-green-500 block mb-2">Dirección ></span>
                            <span class="text-stone-300">Calle Perrona #10, Ciudad Gótica</span>
                        </div>

                        <div>
                            <span class="text-green-500 block mb-2">Teléfono ></span>
                            <span class="text-stone-300">4747474747</span>
                        </div>

                        <div>
                            <span class="text-green-500 block mb-2">Correo ></span>
                            <span class="text-stone-300">codeblog@gmail.com</span>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
