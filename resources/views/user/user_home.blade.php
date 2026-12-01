<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis Recordatorios</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Nunito:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }

        .font-script {
            font-family: 'Cormorant Garamond', serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-[#FCE7F1]">

<div
    x-data="{
        materiaActiva: {{ $materias->first()->id ?? 'null' }},
        modalAbierto: false,
        modoEliminar: false
    }"
    class="flex min-h-screen"
>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside
        class="w-64 bg-gradient-to-b from-[#F7C9DE] to-[#F3B4CE]
               flex-shrink-0 flex flex-col py-8 px-5"
    >

        {{-- Título --}}
        <div class="mb-10 px-2">

            <p class="font-script italic text-2xl text-[#7a1f56] leading-tight">
                Mis
            </p>

            <p class="font-script italic text-2xl text-[#7a1f56] leading-tight -mt-1">
                Recordatorios
            </p>

            <p
                class="text-[11px] tracking-[0.15em]
                       text-[#a8557e] uppercase mt-2 font-semibold"
            >
                Tareas por materia
            </p>

        </div>


        {{-- ===================== MATERIAS ===================== --}}
        <nav class="flex flex-col gap-2 overflow-y-auto">

            @forelse($materias as $materia)

                <button
                    @click="materiaActiva = {{ $materia->id }}"
                    :class="materiaActiva === {{ $materia->id }}
                        ? 'bg-white text-[#7a1f56] shadow-sm'
                        : 'text-[#7a1f56]/70 hover:bg-white/40'"
                    class="flex items-center gap-3 px-4 py-3 rounded-2xl
                           font-semibold text-sm transition text-left"
                >

                    <span
                        class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                        style="background-color: {{ $materia->color ?? '#a83279' }}"
                    ></span>

                    <span class="truncate">
                        {{ $materia->nombre }}
                    </span>

                    @php
                        $count = $tareas
                            ->get($materia->id, collect())
                            ->where('completada', false)
                            ->count();
                    @endphp

                    @if($count > 0)

                        <span
                            class="ml-auto text-[10px]
                                   bg-[#7a1f56]/10 text-[#7a1f56]
                                   rounded-full px-2 py-0.5 font-bold"
                        >
                            {{ $count }}
                        </span>

                    @endif

                </button>

            @empty

                <p class="text-xs text-[#7a1f56]/70 px-4 py-3">
                    Aún no hay materias. Pídele al administrador que agregue algunas.
                </p>

            @endforelse

        </nav>


        {{-- ===================== USUARIO ===================== --}}
        <div class="mt-auto px-2 pt-8 space-y-3">

            <div class="flex items-center gap-3 bg-white/60 rounded-2xl p-3">

                <div
                    class="w-10 h-10 rounded-full bg-[#8a145b]
                           flex items-center justify-center
                           text-white text-sm font-bold flex-shrink-0"
                >
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>

                <div class="min-w-0">

                    <p class="text-sm font-semibold text-[#8a145b] truncate">
                        {{ auth()->user()->name ?? 'Usuario' }}
                    </p>

                    <p class="text-[11px] text-[#b64f83] truncate">
                        {{ auth()->user()->rol === 'admin' ? 'Administrador' : 'Estudiante' }}
                    </p>

                </div>

            </div>



            {{-- Aviso de privacidad --}}
            <a
                href="{{ route('privacidad') }}"
                class="w-full flex items-center justify-center gap-2
                       text-[#8a145b] text-xs font-semibold
                       py-2 rounded-xl
                       hover:bg-white/40 transition"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    class="w-4 h-4"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 17h.01M12 13v-3m8 2a8 8 0 11-16 0 8 8 0 0116 0z"
                    />
                </svg>

                Aviso de privacidad
            </a>


            @if (auth()->user()->google_id === null)
                <a href="{{ route('auth.google') }}"
                   class="block py-2 text-center text-xs font-semibold text-[#7a1f56] hover:underline">
                    Vincular Google
                </a>
            @else
                <p class="py-2 text-center text-xs text-[#7a1f56]">Google vinculado</p>
            @endif
            @error('google')
                <p role="alert" class="text-xs text-[#8a145b]">{{ $message }}</p>
            @enderror

            {{-- Botón cerrar sesión --}}
            <button
                type="button"
                onclick="abrirLogoutModal()"
                class="w-full bg-[#8a145b] hover:bg-[#74104c]
                       text-white font-semibold py-3 rounded-2xl
                       shadow-md transition
                       flex items-center justify-center gap-2 text-sm"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.2"
                    class="w-5 h-5"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 8l4 4m0 0-4 4m4-4H9m3-7H6a2 2 0 00-2 2v10a2 2 0 002 2h6"
                    />
                </svg>

                Cerrar sesión

            </button>

        </div>

    </aside>



    {{-- ===================== CONTENIDO ===================== --}}
    <main class="flex-1 p-8 md:p-10">

        <div class="max-w-5xl mx-auto">

            {{-- Encabezado --}}
            <div
                class="bg-gradient-to-r from-[#F9D3E4] to-[#F6BFD9]
                       rounded-3xl px-8 py-6 mb-6
                       flex items-center justify-between"
            >

                <div>

                    <p
                        class="text-xs tracking-[0.15em]
                               text-[#a8557e] uppercase font-semibold mb-1"
                    >
                        {{ ucfirst(now()->locale('es')->isoFormat('dddd, D [de] MMMM')) }}
                    </p>

                    <h1 class="font-script italic text-3xl text-[#7a1f56]">

                        Hola,

                        <span class="not-italic font-bold">
                            {{ explode(' ', auth()->user()->name ?? 'Usuario')[0] }}
                        </span>

                        ✨

                    </h1>

                </div>


                <button
                    @click="modalAbierto = true"
                    class="bg-white text-[#7a1f56] font-semibold text-sm
                           px-5 py-3 rounded-full shadow-sm
                           hover:opacity-90 transition
                           flex items-center gap-2"
                >

                    <span class="text-lg leading-none">+</span>

                    Nueva tarea

                </button>

            </div>


            {{-- ===================== MENSAJE DE ÉXITO ===================== --}}
            @if(session('exito'))

                <div
                    id="mensajeExito"
                    class="mb-6 bg-white border border-[#F3B4CE]
                           text-[#7a1f56] px-5 py-3
                           rounded-2xl text-sm font-medium shadow-sm
                           transition-all duration-500"
                >
                    ✓ {{ session('exito') }}
                </div>

            @endif



            {{-- ===================== TAREAS POR MATERIA ===================== --}}
            @forelse($materias as $materia)

                <div
                    x-show="materiaActiva === {{ $materia->id }}"
                    x-cloak
                >

                    <div class="flex items-center gap-2 mb-5">

                        <span
                            class="w-3 h-3 rounded-full"
                            style="background-color: {{ $materia->color ?? '#a83279' }}"
                        ></span>

                        <h2 class="font-script italic text-2xl text-[#7a1f56]">
                            {{ $materia->nombre }}
                        </h2>

                    </div>


                    @php
                        $tareasMateria = $tareas->get($materia->id, collect());
                    @endphp


                    @if($tareasMateria->isEmpty())

                        <div
                            class="bg-white rounded-3xl shadow-sm
                                   p-10 text-center text-gray-400"
                        >
                            No tienes recordatorios en {{ $materia->nombre }} todavía.
                        </div>

                    @else

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">

                            @foreach($tareasMateria as $tarea)

                                <div
                                    class="bg-white rounded-3xl shadow-sm
                                           p-5 flex flex-col gap-3 relative
                                           {{ $tarea->completada ? 'opacity-60' : '' }}"
                                >

                                    <div class="flex items-start justify-between gap-2">

                                        <div class="flex items-start gap-3 min-w-0">

                                            {{-- Marcar como completada --}}
                                            <form
                                                action="{{ route('tareas.update', $tarea->id) }}"
                                                method="POST"
                                                class="mt-1"
                                            >

                                                @csrf
                                                @method('PUT')

                                                <button
                                                    type="submit"
                                                    title="{{ $tarea->completada ? 'Marcar como pendiente' : 'Marcar como completada' }}"
                                                    class="w-5 h-5 rounded-full border-2
                                                           flex items-center justify-center
                                                           flex-shrink-0 transition
                                                           {{ $tarea->completada
                                                                ? 'bg-[#7a1f56] border-[#7a1f56]'
                                                                : 'border-[#c15b8f]' }}"
                                                >

                                                    @if($tarea->completada)

                                                        <span class="text-white text-[10px] leading-none">
                                                            ✓
                                                        </span>

                                                    @endif

                                                </button>

                                            </form>


                                            <p
                                                class="font-semibold text-gray-700 leading-snug
                                                       {{ $tarea->completada ? 'line-through' : '' }}"
                                            >
                                                {{ $tarea->titulo }}
                                            </p>

                                        </div>


                                        {{-- Eliminar --}}
                                        <form
                                            x-show="modoEliminar"
                                            x-transition
                                            x-cloak
                                            action="{{ route('tareas.destroy', $tarea->id) }}"
                                            method="POST"
                                            id="deleteForm-{{ $tarea->id }}"
                                            class="flex-shrink-0"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="button"
                                                onclick="abrirDeleteModal('deleteForm-{{ $tarea->id }}')"
                                                title="Eliminar recordatorio"
                                                class="w-8 h-8 rounded-full
                                                       bg-[#FCE7F1] text-[#a83279]
                                                       hover:bg-[#a83279] hover:text-white
                                                       transition
                                                       flex items-center justify-center"
                                            >

                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    class="w-4 h-4"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M6 7h12m-10 0 .7 12h6.6L16 7M9 7V4h6v3M10 11v5m4-5v5"
                                                    />
                                                </svg>

                                            </button>

                                        </form>

                                    </div>


                                    {{-- Descripción --}}
                                    @if($tarea->descripcion)

                                        <p class="text-sm text-gray-500 pl-8">
                                            {{ $tarea->descripcion }}
                                        </p>

                                    @endif


                                    {{-- Fecha --}}
                                    <span
                                        class="text-[11px] font-semibold
                                               text-[#a8557e] bg-[#FCE7F1]
                                               rounded-full px-3 py-1
                                               w-fit ml-8"
                                    >
                                        Entrega:
                                        {{ \Carbon\Carbon::parse($tarea->fecha_entrega)->format('d/m/Y') }}
                                    </span>

                                </div>

                            @endforeach

                        </div>

                    @endif

                </div>

            @empty

                <div
                    class="bg-white rounded-3xl shadow-sm
                           p-10 text-center text-gray-400"
                >
                    Todavía no hay materias registradas por el administrador.
                </div>

            @endforelse

        </div>

    </main>



    {{-- ===================== BOTE DE BASURA FLOTANTE ===================== --}}
    <div
        class="fixed bottom-7 right-7 z-40
               flex flex-col items-end gap-3"
    >

        <div
            x-show="modoEliminar"
            x-transition
            x-cloak
            class="bg-white text-[#7a1f56]
                   text-xs font-semibold
                   px-4 py-2 rounded-full shadow-md"
        >
            Selecciona una nota para eliminar
        </div>


        <button
            type="button"
            @click="modoEliminar = !modoEliminar"
            :class="modoEliminar
                ? 'bg-[#7a1f56] text-white scale-110'
                : 'bg-white text-[#a83279] hover:bg-[#FCE7F1]'"
            class="w-16 h-16 rounded-full
                   shadow-lg border border-[#F3B4CE]
                   flex items-center justify-center
                   transition-all duration-200"
            title="Eliminar recordatorios"
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                class="w-7 h-7"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 7h12m-10 0 .7 12h6.6L16 7M9 7V4h6v3M10 11v5m4-5v5"
                />
            </svg>

        </button>

    </div>



    {{-- ===================== MODAL NUEVA TAREA ===================== --}}
    <div
        x-show="modalAbierto"
        x-cloak
        class="fixed inset-0 bg-[#4a1338]/40
               flex items-center justify-center
               p-4 z-50"
        style="display: none;"
    >

        <div
            @click.outside="modalAbierto = false"
            class="bg-white rounded-3xl shadow-xl
                   p-7 w-full max-w-md"
        >

            <h2 class="font-script italic text-2xl text-[#7a1f56] mb-5">
                Nueva tarea
            </h2>


            <form
                action="{{ route('tareas.store') }}"
                method="POST"
                class="space-y-4"
            >

                @csrf


                {{-- Materia --}}
                <div>

                    <label
                        class="text-xs font-semibold text-[#a8557e]
                               mb-1.5 block uppercase tracking-wide"
                    >
                        Materia
                    </label>

                    <select
                        name="materia_id"
                        x-model="materiaActiva"
                        required
                        class="w-full px-4 py-3
                               rounded-2xl bg-[#FCF0F6]
                               border-0 focus:ring-2
                               focus:ring-[#a83279]
                               text-gray-700"
                    >

                        @foreach($materias as $materia)

                            <option value="{{ $materia->id }}">
                                {{ $materia->nombre }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Título --}}
                <div>

                    <label
                        class="text-xs font-semibold text-[#a8557e]
                               mb-1.5 block uppercase tracking-wide"
                    >
                        Título
                    </label>

                    <input
                        type="text"
                        name="titulo"
                        required
                        value="{{ old('titulo') }}"
                        placeholder="Ej. Entregar ensayo"
                        class="w-full px-4 py-3
                               rounded-2xl bg-[#FCF0F6]
                               border-0 focus:ring-2
                               focus:ring-[#a83279]
                               text-gray-700
                               placeholder:text-gray-400"
                    >

                </div>


                {{-- Descripción --}}
                <div>

                    <label
                        class="text-xs font-semibold text-[#a8557e]
                               mb-1.5 block uppercase tracking-wide"
                    >
                        Nota (opcional)
                    </label>

                    <textarea
                        name="descripcion"
                        rows="3"
                        placeholder="Detalles extra..."
                        class="w-full px-4 py-3
                               rounded-2xl bg-[#FCF0F6]
                               border-0 focus:ring-2
                               focus:ring-[#a83279]
                               text-gray-700
                               placeholder:text-gray-400
                               resize-none"
                    >{{ old('descripcion') }}</textarea>

                </div>


                {{-- Fecha --}}
                <div>

                    <label
                        class="text-xs font-semibold text-[#a8557e]
                               mb-1.5 block uppercase tracking-wide"
                    >
                        Fecha de entrega
                    </label>

                    <input
                        type="date"
                        name="fecha_entrega"
                        id="fecha_entrega"
                        required
                        min="{{ now()->format('Y-m-d') }}"
                        value="{{ old('fecha_entrega') }}"
                        class="w-full px-4 py-3
                               rounded-2xl bg-[#FCF0F6]
                               border-0 focus:ring-2
                               focus:ring-[#a83279]
                               text-gray-700 cursor-pointer"
                    >

                    <p class="text-[11px] text-gray-400 mt-1">
                        Selecciona la fecha de entrega de tu tarea.
                    </p>

                </div>


                {{-- Errores --}}
                @if($errors->any())

                    <div
                        class="bg-[#FFF0F5] border border-[#F3B4CE]
                               rounded-2xl px-4 py-3"
                    >

                        @foreach($errors->all() as $error)

                            <p class="text-xs text-[#a83279]">
                                • {{ $error }}
                            </p>

                        @endforeach

                    </div>

                @endif


                <div class="flex gap-3 pt-2">

                    <button
                        type="button"
                        @click="modalAbierto = false"
                        class="flex-1 border border-[#F3B4CE]
                               text-[#7a1f56] font-semibold
                               py-3 rounded-full text-sm
                               hover:bg-[#FCE7F1] transition"
                    >
                        Cancelar
                    </button>


                    <button
                        type="submit"
                        class="flex-1 bg-gradient-to-r
                               from-[#c15b8f] to-[#7a1f56]
                               text-white font-semibold
                               py-3 rounded-full
                               hover:opacity-90 transition
                               shadow-md text-sm"
                    >
                        Guardar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



{{-- ===================== MODAL ELIMINAR TAREA ===================== --}}
<div
    id="deleteModal"
    class="hidden fixed inset-0 z-[110]
           flex items-center justify-center
           bg-[#4a1338]/40 backdrop-blur-sm p-4"
>

    <div
        class="bg-white w-full max-w-sm
               rounded-[2rem] shadow-2xl
               p-8 text-center"
        onclick="event.stopPropagation()"
    >

        <div
            class="w-16 h-16 mx-auto mb-5
                   rounded-full bg-[#FCE7F1]
                   flex items-center justify-center"
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                class="w-8 h-8 text-[#a83279]"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 7h12m-10 0 .7 12h6.6L16 7M9 7V4h6v3M10 11v5m4-5v5"
                />
            </svg>

        </div>


        <h2 class="font-script italic text-3xl text-[#7a1f56] mb-2">
            ¿Eliminar recordatorio?
        </h2>


        <p class="text-sm text-gray-500 mb-7">
            Esta acción eliminará la nota de forma permanente.
        </p>


        <div class="flex gap-3">

            <button
                type="button"
                onclick="cerrarDeleteModal()"
                class="flex-1 py-3 rounded-full
                       border border-[#F3B4CE]
                       text-[#7a1f56] font-semibold text-sm
                       hover:bg-[#FCE7F1] transition"
            >
                Cancelar
            </button>


            <button
                type="button"
                onclick="confirmarEliminar()"
                class="flex-1 py-3 rounded-full
                       bg-gradient-to-r
                       from-[#c15b8f] to-[#7a1f56]
                       text-white font-semibold text-sm
                       shadow-md hover:opacity-90 transition"
            >
                Sí, eliminar
            </button>

        </div>

    </div>

</div>



{{-- ===================== MODAL CERRAR SESIÓN ===================== --}}
<div
    id="logoutModal"
    class="hidden fixed inset-0 z-[100]
           flex items-center justify-center
           bg-[#4a1338]/40 backdrop-blur-sm p-4"
>

    <div
        class="bg-white w-full max-w-sm
               rounded-[2rem] shadow-2xl
               p-8 text-center"
        onclick="event.stopPropagation()"
    >

        <div
            class="w-16 h-16 mx-auto mb-5
                   rounded-full bg-[#FCE7F1]
                   flex items-center justify-center"
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                class="w-8 h-8 text-[#8a145b]"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 8l4 4m0 0-4 4m4-4H9m3-7H6a2 2 0 00-2 2v10a2 2 0 002 2h6"
                />
            </svg>

        </div>


        <h2 class="font-script italic text-3xl text-[#7a1f56] mb-2">
            ¿Cerrar sesión?
        </h2>


        <p class="text-sm text-gray-500 mb-7">
            ¿Estás seguro de que quieres salir de tu cuenta?
        </p>


        <div class="flex gap-3">

            <button
                type="button"
                onclick="cerrarLogoutModal()"
                class="flex-1 py-3 rounded-full
                       border border-[#F3B4CE]
                       text-[#7a1f56] font-semibold text-sm
                       hover:bg-[#FCE7F1] transition"
            >
                Cancelar
            </button>


            <a
                href="{{ route('logout') }}"
                class="flex-1 py-3 rounded-full
                       bg-gradient-to-r
                       from-[#c15b8f] to-[#7a1f56]
                       text-white font-semibold text-sm
                       shadow-md hover:opacity-90 transition"
            >
                Sí, salir
            </a>

        </div>

    </div>

</div>



<script>

    // =========================================================
    // MENSAJE DE ÉXITO - DESAPARECE EN 2 SEGUNDOS
    // =========================================================

    document.addEventListener('DOMContentLoaded', function () {

        const mensaje = document.getElementById('mensajeExito');

        if (mensaje) {

            setTimeout(function () {

                mensaje.style.opacity = '0';
                mensaje.style.transform = 'translateY(-10px)';

                setTimeout(function () {
                    mensaje.remove();
                }, 500);

            }, 2000);

        }

    });



    // =========================================================
    // MODAL CERRAR SESIÓN
    // =========================================================

    function abrirLogoutModal() {

        document
            .getElementById('logoutModal')
            .classList.remove('hidden');

    }


    function cerrarLogoutModal() {

        document
            .getElementById('logoutModal')
            .classList.add('hidden');

    }



    // =========================================================
    // MODAL ELIMINAR TAREA
    // =========================================================

    let formularioEliminar = null;


    function abrirDeleteModal(formId) {

        formularioEliminar = document.getElementById(formId);

        document
            .getElementById('deleteModal')
            .classList.remove('hidden');

    }


    function cerrarDeleteModal() {

        document
            .getElementById('deleteModal')
            .classList.add('hidden');

        formularioEliminar = null;

    }


    function confirmarEliminar() {

        if (formularioEliminar) {
            formularioEliminar.submit();
        }

    }



    // =========================================================
    // CERRAR MODALES AL HACER CLIC FUERA
    // =========================================================

    document
        .getElementById('logoutModal')
        .addEventListener('click', function () {

            cerrarLogoutModal();

        });


    document
        .getElementById('deleteModal')
        .addEventListener('click', function () {

            cerrarDeleteModal();

        });



    // =========================================================
    // CERRAR MODALES CON ESCAPE
    // =========================================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            cerrarLogoutModal();
            cerrarDeleteModal();

        }

    });

</script>

</body>

</html>