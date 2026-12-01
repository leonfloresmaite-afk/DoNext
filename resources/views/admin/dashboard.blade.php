<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Panel de Administración
    </title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Nunito:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>

        body {
            font-family: 'Nunito', sans-serif;
        }

        .font-script {
            font-family: 'Cormorant Garamond', serif;
        }

    </style>

</head>


<body class="bg-[#FCE7F1]">


<div
    x-data="{ tab: '{{ request('tab', 'usuarios') }}' }"
    class="flex min-h-screen"
>


    {{-- ===================== SIDEBAR ===================== --}}

    <aside
        class="
            w-64
            bg-gradient-to-b
            from-[#F7C9DE]
            to-[#F3B4CE]
            flex-shrink-0
            flex
            flex-col
            py-8
            px-5
        "
    >


        <div class="mb-10 px-2">

            <p
                class="
                    font-script
                    italic
                    text-2xl
                    text-[#7a1f56]
                    leading-tight
                "
            >
                Panel de
            </p>

            <p
                class="
                    font-script
                    italic
                    text-2xl
                    text-[#7a1f56]
                    leading-tight
                    -mt-1
                "
            >
                Administración
            </p>

        </div>



        {{-- MENÚ --}}

        <nav class="flex flex-col gap-2">


            <button
                @click="tab = 'usuarios'"
                :class="
                    tab === 'usuarios'
                    ? 'bg-white text-[#7a1f56] shadow-sm'
                    : 'text-[#7a1f56]/70 hover:bg-white/40'
                "
                class="
                    flex
                    items-center
                    gap-3
                    px-4
                    py-3
                    rounded-2xl
                    font-semibold
                    text-sm
                    transition
                    text-left
                "
            >

                <span class="text-base">
                    👤
                </span>

                Usuarios

            </button>



            <button
                @click="tab = 'materias'"
                :class="
                    tab === 'materias'
                    ? 'bg-white text-[#7a1f56] shadow-sm'
                    : 'text-[#7a1f56]/70 hover:bg-white/40'
                "
                class="
                    flex
                    items-center
                    gap-3
                    px-4
                    py-3
                    rounded-2xl
                    font-semibold
                    text-sm
                    transition
                    text-left
                "
            >

                <span class="text-base">
                    📚
                </span>

                Materias

            </button>


        </nav>



        {{-- PARTE INFERIOR SIDEBAR --}}

        <div class="mt-auto px-2 pt-8">


            {{-- INFORMACIÓN ADMINISTRADOR --}}

            <div
                class="
                    flex
                    items-center
                    gap-3
                    bg-white/50
                    rounded-2xl
                    p-3
                    mb-3
                "
            >


                <div
                    class="
                        w-9
                        h-9
                        rounded-full
                        bg-[#7a1f56]
                        flex
                        items-center
                        justify-center
                        text-white
                        text-sm
                        font-bold
                        flex-shrink-0
                    "
                >

                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}

                </div>



                <div class="min-w-0">

                    <p
                        class="
                            text-xs
                            font-semibold
                            text-[#7a1f56]
                            truncate
                        "
                    >
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>


                    <p
                        class="
                            text-[10px]
                            text-[#a8557e]
                            truncate
                        "
                    >
                        Administrador
                    </p>

                </div>


            </div>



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

            {{-- CERRAR SESIÓN --}}

            <a
                href="{{ route('logout') }}"
                class="
                    flex
                    items-center
                    justify-center
                    gap-2
                    w-full
                    px-4
                    py-3
                    bg-[#7a1f56]
                    text-white
                    rounded-2xl
                    text-sm
                    font-semibold
                    hover:bg-[#651846]
                    transition
                    shadow-sm
                "
            >

                <span>
                    ↪
                </span>

                Cerrar sesión

            </a>


        </div>


    </aside>




    {{-- ===================== CONTENIDO ===================== --}}

    <main class="flex-1 p-8 md:p-10">


        <div class="max-w-5xl mx-auto">



            {{-- ENCABEZADO --}}

            <div
                class="
                    bg-gradient-to-r
                    from-[#F9D3E4]
                    to-[#F6BFD9]
                    rounded-3xl
                    px-8
                    py-6
                    mb-6
                    flex
                    items-center
                    justify-between
                "
            >


                <div>

                    <p
                        class="
                            text-xs
                            tracking-[0.15em]
                            text-[#a8557e]
                            uppercase
                            font-semibold
                            mb-1
                        "
                    >

                        {{ ucfirst(now()->locale('es')->isoFormat('dddd, D [de] MMMM')) }}

                    </p>



                    <h1
                        class="
                            font-script
                            italic
                            text-3xl
                            text-[#7a1f56]
                        "
                    >

                        Hola de nuevo,

                        <span class="not-italic font-bold">

                            {{ explode(' ', auth()->user()->name ?? 'Admin')[0] }}

                        </span>

                        ✨

                    </h1>

                </div>



                <div
                    class="
                        w-12
                        h-12
                        rounded-full
                        bg-white/60
                        flex
                        items-center
                        justify-center
                        text-2xl
                        flex-shrink-0
                    "
                >

                    🌸

                </div>


            </div>





            {{-- ====================================================== --}}
            {{-- ===================== USUARIOS ======================== --}}
            {{-- ====================================================== --}}


            <div
                x-show="tab === 'usuarios'"
                class="
                    bg-white
                    rounded-3xl
                    shadow-sm
                    p-7
                "
            >



                {{-- MENSAJE USUARIO ELIMINADO --}}

                @if(session('exito_usuario'))

                    <div
                        x-data="{ visible: true }"
                        x-init="setTimeout(() => visible = false, 2000)"
                        x-show="visible"
                        x-transition.opacity.duration.500ms
                        class="
                            mb-5
                            bg-green-50
                            border
                            border-green-200
                            text-green-600
                            px-5
                            py-3
                            rounded-2xl
                            text-sm
                            font-medium
                        "
                    >

                        ✓ {{ session('exito_usuario') }}

                    </div>

                @endif



                {{-- MENSAJE ERROR --}}

                @if(session('error'))

                    <div
                        x-data="{ visible: true }"
                        x-init="setTimeout(() => visible = false, 2500)"
                        x-show="visible"
                        x-transition.opacity.duration.500ms
                        class="
                            mb-5
                            bg-red-50
                            border
                            border-red-200
                            text-red-500
                            px-5
                            py-3
                            rounded-2xl
                            text-sm
                            font-medium
                        "
                    >

                        {{ session('error') }}

                    </div>

                @endif




                {{-- TÍTULO TABLA --}}

                <div
                    class="
                        flex
                        items-center
                        justify-between
                        mb-6
                    "
                >

                    <h2
                        class="
                            font-script
                            italic
                            text-2xl
                            text-[#7a1f56]
                        "
                    >

                        Usuarios registrados

                    </h2>



                    <span
                        class="
                            text-xs
                            font-semibold
                            text-[#a8557e]
                            bg-[#FCE7F1]
                            px-3
                            py-1.5
                            rounded-full
                        "
                    >

                        {{ count($usuarios) }} en total

                    </span>


                </div>




                {{-- TABLA --}}

                <div class="overflow-x-auto">


                    <table class="w-full text-left">


                        <thead>

                            <tr
                                class="
                                    border-b
                                    border-[#F3D9E7]
                                    text-[#a8557e]
                                    text-[11px]
                                    uppercase
                                    tracking-wide
                                "
                            >

                                <th class="py-3 px-3 font-semibold">
                                    Nombre
                                </th>

                                <th class="py-3 px-3 font-semibold">
                                    Correo
                                </th>

                                <th class="py-3 px-3 font-semibold">
                                    Rol
                                </th>

                                <th class="py-3 px-3 font-semibold">
                                    Registrado
                                </th>

                                <th class="py-3 px-3 font-semibold text-center">
                                    Acciones
                                </th>

                            </tr>

                        </thead>



                        <tbody>


                        @forelse($usuarios as $usuario)


                            <tr
                                class="
                                    border-b
                                    border-[#FBEFF5]
                                    hover:bg-[#FCF5F9]
                                    transition
                                "
                            >


                                {{-- NOMBRE --}}

                                <td
                                    class="
                                        py-3.5
                                        px-3
                                        font-semibold
                                        text-gray-700
                                    "
                                >

                                    {{ $usuario->name }}

                                </td>



                                {{-- CORREO --}}

                                <td
                                    class="
                                        py-3.5
                                        px-3
                                        text-gray-500
                                    "
                                >

                                    {{ $usuario->email }}

                                </td>



                                {{-- ROL --}}

                                <td class="py-3.5 px-3">


                                    <span
                                        class="
                                            px-3
                                            py-1
                                            rounded-full
                                            text-xs
                                            font-semibold

                                            {{
                                                $usuario->rol === 'admin'

                                                ? 'bg-[#7a1f56] text-white'

                                                : 'bg-[#FBDDEA] text-[#a8557e]'
                                            }}
                                        "
                                    >

                                        {{ ucfirst($usuario->rol) }}

                                    </span>


                                </td>



                                {{-- FECHA --}}

                                <td
                                    class="
                                        py-3.5
                                        px-3
                                        text-gray-400
                                        text-sm
                                    "
                                >

                                    {{ $usuario->created_at->format('d/m/Y') }}

                                </td>




                                {{-- ACCIONES --}}

                                <td
                                    class="
                                        py-3.5
                                        px-3
                                        text-center
                                    "
                                >


                                    @if($usuario->rol !== 'admin')


                                        <div
                                            x-data="{ eliminarUsuario: false }"
                                            class="inline-block"
                                        >



                                            {{-- BOTÓN ELIMINAR --}}

                                            <button
                                                type="button"
                                                @click="eliminarUsuario = true"
                                                class="
                                                    px-3
                                                    py-1.5
                                                    rounded-full
                                                    bg-[#FCE7F1]
                                                    text-[#c15b8f]
                                                    text-xs
                                                    font-semibold
                                                    hover:bg-[#F8D6E6]
                                                    hover:text-[#7a1f56]
                                                    transition
                                                "
                                            >

                                                🗑️ Eliminar

                                            </button>




                                            {{-- MODAL --}}

                                            <div
                                                x-show="eliminarUsuario"
                                                x-transition.opacity
                                                class="
                                                    fixed
                                                    inset-0
                                                    bg-black/30
                                                    flex
                                                    items-center
                                                    justify-center
                                                    z-50
                                                    px-4
                                                "
                                                style="display: none;"
                                                @click.self="eliminarUsuario = false"
                                            >



                                                <div
                                                    x-show="eliminarUsuario"
                                                    x-transition
                                                    class="
                                                        bg-white
                                                        rounded-3xl
                                                        shadow-xl
                                                        p-7
                                                        w-full
                                                        max-w-sm
                                                        text-center
                                                    "
                                                >



                                                    {{-- ICONO --}}

                                                    <div
                                                        class="
                                                            w-14
                                                            h-14
                                                            mx-auto
                                                            mb-4
                                                            rounded-full
                                                            bg-[#FCE7F1]
                                                            flex
                                                            items-center
                                                            justify-center
                                                            text-2xl
                                                        "
                                                    >

                                                        🗑️

                                                    </div>




                                                    {{-- TITULO --}}

                                                    <h3
                                                        class="
                                                            font-script
                                                            italic
                                                            text-2xl
                                                            text-[#7a1f56]
                                                            mb-2
                                                        "
                                                    >

                                                        ¿Eliminar usuario?

                                                    </h3>




                                                    <p
                                                        class="
                                                            text-sm
                                                            text-gray-500
                                                            mb-3
                                                        "
                                                    >

                                                        Estás a punto de eliminar a

                                                    </p>




                                                    <p
                                                        class="
                                                            font-semibold
                                                            text-[#7a1f56]
                                                        "
                                                    >

                                                        {{ $usuario->name }}

                                                    </p>




                                                    <p
                                                        class="
                                                            text-xs
                                                            text-gray-400
                                                            mt-1
                                                        "
                                                    >

                                                        {{ $usuario->email }}

                                                    </p>




                                                    <p
                                                        class="
                                                            text-xs
                                                            text-red-400
                                                            mt-4
                                                            mb-6
                                                        "
                                                    >

                                                        Esta acción no se puede deshacer.

                                                    </p>




                                                    {{-- BOTONES --}}

                                                    <div class="flex gap-3">



                                                        {{-- CANCELAR --}}

                                                        <button
                                                            type="button"
                                                            @click="eliminarUsuario = false"
                                                            class="
                                                                flex-1
                                                                py-2.5
                                                                rounded-full
                                                                bg-[#FCE7F1]
                                                                text-[#a8557e]
                                                                font-semibold
                                                                text-sm
                                                                hover:bg-[#F8D6E6]
                                                                transition
                                                            "
                                                        >

                                                            Cancelar

                                                        </button>




                                                        {{-- CONFIRMAR --}}

                                                        <form
                                                            action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                                            method="POST"
                                                            class="flex-1"
                                                        >

                                                            @csrf

                                                            @method('DELETE')


                                                            <button
                                                                type="submit"
                                                                class="
                                                                    w-full
                                                                    py-2.5
                                                                    rounded-full
                                                                    bg-[#7a1f56]
                                                                    text-white
                                                                    font-semibold
                                                                    text-sm
                                                                    hover:bg-[#651846]
                                                                    transition
                                                                "
                                                            >

                                                                Sí, eliminar

                                                            </button>


                                                        </form>


                                                    </div>


                                                </div>


                                            </div>


                                        </div>


                                    @else


                                        <span
                                            class="
                                                text-[10px]
                                                text-gray-400
                                                font-semibold
                                            "
                                        >

                                            Protegido

                                        </span>


                                    @endif


                                </td>


                            </tr>



                        @empty


                            <tr>

                                <td
                                    colspan="5"
                                    class="
                                        py-10
                                        text-center
                                        text-gray-400
                                    "
                                >

                                    Aún no hay usuarios registrados.

                                </td>

                            </tr>


                        @endforelse


                        </tbody>


                    </table>


                </div>


            </div>






            {{-- ====================================================== --}}
            {{-- ===================== MATERIAS ======================== --}}
            {{-- ====================================================== --}}


            <div
                x-show="tab === 'materias'"
                class="grid md:grid-cols-3 gap-6"
            >



                {{-- MENSAJE DE ÉXITO --}}

                @if(session('exito'))

                    <div
                        x-data="{ visible: true }"
                        x-init="setTimeout(() => visible = false, 2000)"
                        x-show="visible"
                        x-transition.opacity.duration.500ms
                        class="
                            md:col-span-3
                            bg-white
                            border
                            border-[#F3B4CE]
                            text-[#7a1f56]
                            px-5
                            py-3
                            rounded-2xl
                            text-sm
                            font-medium
                            shadow-sm
                        "
                    >

                        ✓ {{ session('exito') }}

                    </div>

                @endif




                {{-- FORMULARIO AGREGAR MATERIA --}}

                <div
                    class="
                        bg-white
                        rounded-3xl
                        shadow-sm
                        p-7
                        h-fit
                    "
                >


                    <h2
                        class="
                            font-script
                            italic
                            text-2xl
                            text-[#7a1f56]
                            mb-5
                        "
                    >

                        Agregar materia

                    </h2>



                    <form
                        action="{{ route('materias.store') }}"
                        method="POST"
                        class="space-y-4"
                    >

                        @csrf



                        {{-- NOMBRE --}}

                        <div>

                            <label
                                class="
                                    text-xs
                                    font-semibold
                                    text-[#a8557e]
                                    mb-1.5
                                    block
                                    uppercase
                                    tracking-wide
                                "
                            >

                                Nombre

                            </label>


                            <input
                                type="text"
                                name="nombre"
                                required
                                class="
                                    w-full
                                    px-4
                                    py-3
                                    rounded-2xl
                                    bg-[#FCF0F6]
                                    border-0
                                    focus:ring-2
                                    focus:ring-[#a83279]
                                    text-gray-700
                                    placeholder:text-gray-400
                                "
                            >

                        </div>




                        {{-- COLOR --}}

                        <div>

                            <label
                                class="
                                    text-xs
                                    font-semibold
                                    text-[#a8557e]
                                    mb-1.5
                                    block
                                    uppercase
                                    tracking-wide
                                "
                            >

                                Color

                            </label>


                            <div class="flex items-center gap-3">


                                <input
                                    type="color"
                                    name="color"
                                    value="#a83279"
                                    class="
                                        w-12
                                        h-12
                                        rounded-2xl
                                        border-0
                                        cursor-pointer
                                    "
                                >


                                <span class="text-xs text-gray-400">

                                    Para identificarla luego

                                </span>


                            </div>

                        </div>




                        {{-- BOTÓN AGREGAR --}}

                        <button
                            type="submit"
                            class="
                                w-full
                                bg-gradient-to-r
                                from-[#c15b8f]
                                to-[#7a1f56]
                                text-white
                                font-semibold
                                py-3
                                rounded-full
                                hover:opacity-90
                                transition
                                shadow-md
                                text-sm
                            "
                        >

                            + Agregar materia

                        </button>


                    </form>


                </div>






                {{-- LISTA DE MATERIAS --}}

                <div
                    class="
                        md:col-span-2
                        bg-white
                        rounded-3xl
                        shadow-sm
                        p-7
                    "
                >


                    <h2
                        class="
                            font-script
                            italic
                            text-2xl
                            text-[#7a1f56]
                            mb-5
                        "
                    >

                        Materias registradas

                    </h2>



                    <div class="grid sm:grid-cols-2 gap-3">



                    @forelse($materias as $materia)


                        <div
                            class="
                                flex
                                items-center
                                justify-between
                                px-4
                                py-3.5
                                rounded-2xl
                                bg-[#FCF5F9]
                                border
                                border-[#F6E1EC]
                            "
                        >



                            {{-- INFORMACIÓN --}}

                            <div
                                class="
                                    flex
                                    items-center
                                    gap-3
                                    min-w-0
                                "
                            >


                                <span
                                    class="
                                        w-4
                                        h-4
                                        rounded-full
                                        flex-shrink-0
                                    "
                                    style="
                                        background-color:
                                        {{ $materia->color ?? '#a83279' }}
                                    "
                                >
                                </span>



                                <div class="min-w-0">


                                    <p
                                        class="
                                            font-semibold
                                            text-gray-700
                                            truncate
                                        "
                                    >

                                        {{ $materia->nombre }}

                                    </p>



                                    <p class="text-xs text-gray-400">

                                        {{ $materia->tareas_count }} tareas

                                    </p>


                                </div>


                            </div>





                            {{-- ELIMINAR MATERIA --}}

                            <div
                                x-data="{ eliminar: false }"
                                class="flex-shrink-0"
                            >



                                {{-- BOTÓN --}}

                                <button
                                    type="button"
                                    @click="eliminar = true"
                                    class="
                                        text-[#c15b8f]
                                        hover:text-[#7a1f56]
                                        text-xs
                                        font-semibold
                                        transition
                                    "
                                >

                                    Eliminar

                                </button>




                                {{-- FONDO MODAL --}}

                                <div
                                    x-show="eliminar"
                                    x-transition.opacity
                                    class="
                                        fixed
                                        inset-0
                                        bg-black/30
                                        flex
                                        items-center
                                        justify-center
                                        z-50
                                        px-4
                                    "
                                    style="display: none;"
                                    @click.self="eliminar = false"
                                >



                                    {{-- VENTANA --}}

                                    <div
                                        x-show="eliminar"
                                        x-transition
                                        class="
                                            bg-white
                                            rounded-3xl
                                            shadow-xl
                                            p-7
                                            w-full
                                            max-w-sm
                                            text-center
                                        "
                                    >



                                        {{-- ICONO --}}

                                        <div
                                            class="
                                                w-14
                                                h-14
                                                mx-auto
                                                mb-4
                                                rounded-full
                                                bg-[#FCE7F1]
                                                flex
                                                items-center
                                                justify-center
                                                text-2xl
                                            "
                                        >

                                            🗑️

                                        </div>



                                        <h3
                                            class="
                                                font-script
                                                italic
                                                text-2xl
                                                text-[#7a1f56]
                                                mb-2
                                            "
                                        >

                                            ¿Eliminar materia?

                                        </h3>



                                        <p
                                            class="
                                                text-sm
                                                text-gray-500
                                                mb-6
                                            "
                                        >

                                            Estás a punto de eliminar

                                            <strong class="text-[#7a1f56]">

                                                {{ $materia->nombre }}

                                            </strong>.

                                            Esta acción no se puede deshacer.

                                        </p>




                                        <div class="flex gap-3">



                                            {{-- CANCELAR --}}

                                            <button
                                                type="button"
                                                @click="eliminar = false"
                                                class="
                                                    flex-1
                                                    py-2.5
                                                    rounded-full
                                                    bg-[#FCE7F1]
                                                    text-[#a8557e]
                                                    font-semibold
                                                    text-sm
                                                    hover:bg-[#F8D6E6]
                                                    transition
                                                "
                                            >

                                                Cancelar

                                            </button>




                                            {{-- CONFIRMAR --}}

                                            <form
                                                action="{{ route('materias.destroy', $materia->id) }}"
                                                method="POST"
                                                class="flex-1"
                                            >

                                                @csrf

                                                @method('DELETE')


                                                <button
                                                    type="submit"
                                                    class="
                                                        w-full
                                                        py-2.5
                                                        rounded-full
                                                        bg-[#7a1f56]
                                                        text-white
                                                        font-semibold
                                                        text-sm
                                                        hover:bg-[#651846]
                                                        transition
                                                    "
                                                >

                                                    Sí, eliminar

                                                </button>


                                            </form>


                                        </div>


                                    </div>


                                </div>


                            </div>


                        </div>



                    @empty


                        <p
                            class="
                                text-gray-400
                                text-sm
                                col-span-2
                                text-center
                                py-10
                            "
                        >

                            Todavía no has agregado materias.

                        </p>


                    @endforelse


                    </div>


                </div>


            </div>


        </div>


    </main>


</div>


</body>

</html>