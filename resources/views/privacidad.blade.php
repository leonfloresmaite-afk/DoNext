<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aviso de Privacidad</title>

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
    </style>

</head>

<body class="min-h-screen bg-[#FCE7F1]">

    {{-- ===================== ENCABEZADO ===================== --}}
   <header class="bg-gradient-to-r from-[#F7C9DE] to-[#F3B4CE] shadow-sm">

    <div class="w-full px-6 py-8 text-center">

        <p class="text-xs tracking-[0.18em] uppercase text-[#a8557e] font-semibold mb-2">
            Información y protección de datos
        </p>

        <h1 class="font-script italic text-4xl text-[#7a1f56]">
            Aviso de Privacidad
        </h1>

        <p class="text-sm text-[#a8557e] mt-2">
            Última actualización: 18 de agosto de 2026
        </p>

    </div>

</header>


    {{-- ===================== CONTENIDO ===================== --}}
    <main class="max-w-4xl mx-auto px-6 py-10">

        <div class="bg-white rounded-[2rem] shadow-sm p-7 md:p-10 space-y-8">


            {{-- Introducción --}}
            <section>

                <p class="text-gray-600 leading-relaxed">
                    La presente aplicación de recordatorios académicos tiene como
                    finalidad proporcionar a los usuarios una herramienta para
                    organizar sus materias, tareas, notas y fechas de entrega.
                </p>

            </section>



            {{-- Datos recopilados --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        1
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Datos personales recopilados
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed mb-3">
                    Para proporcionar las funciones de la aplicación se podrán
                    recopilar los siguientes datos:
                </p>

                <ul class="space-y-2 text-gray-600 text-sm pl-5">

                    <li>• Nombre del usuario.</li>

                    <li>• Dirección de correo electrónico.</li>

                    <li>• Contraseña de acceso.</li>

                    <li>• Rol asignado dentro de la aplicación.</li>

                    <li>
                        • Información relacionada con las tareas y recordatorios
                        creados por el usuario.
                    </li>

                    <li>
                        • Materia, título, descripción y fecha de entrega de los
                        recordatorios.
                    </li>

                </ul>

            </section>



            {{-- Finalidades --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        2
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Finalidad de los datos
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    Los datos proporcionados serán utilizados para registrar e
                    identificar al usuario, permitir el inicio de sesión,
                    administrar su cuenta, mostrar sus recordatorios y proporcionar
                    las funciones necesarias para el funcionamiento de la
                    aplicación.
                </p>

            </section>



            {{-- Contraseñas --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        3
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Seguridad de la información
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    Se procurará implementar medidas razonables para proteger la
                    información almacenada contra accesos no autorizados,
                    alteraciones, pérdida o uso indebido.
                </p>

                <p class="text-gray-600 leading-relaxed mt-3">
                    Las contraseñas de los usuarios se almacenan utilizando los
                    mecanismos de protección y hash proporcionados por Laravel,
                    evitando su almacenamiento como texto visible.
                </p>

            </section>



            {{-- Compartición --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        4
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Uso y transferencia de información
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    Los datos personales no tienen como finalidad ser vendidos,
                    comercializados o utilizados con fines publicitarios.
                </p>

                <p class="text-gray-600 leading-relaxed mt-3">
                    La información será utilizada únicamente para las funciones
                    relacionadas con la operación de la aplicación, salvo los
                    casos en los que exista una obligación legal aplicable.
                </p>

            </section>



            {{-- Conservación --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        5
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Conservación de los datos
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    Los datos podrán mantenerse almacenados durante el tiempo
                    necesario para proporcionar los servicios de la aplicación o
                    mientras la cuenta del usuario permanezca activa.
                </p>

            </section>



            {{-- Derechos --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        6
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Derechos del usuario
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    El usuario podrá solicitar el acceso, rectificación,
                    cancelación u oposición respecto de sus datos personales,
                    conforme a los mecanismos habilitados para la aplicación y a
                    las disposiciones legales aplicables.
                </p>

            </section>



            {{-- Eliminación --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        7
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Eliminación de información
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    Los usuarios podrán eliminar sus recordatorios mediante las
                    herramientas disponibles dentro de la aplicación.
                </p>

                <p class="text-gray-600 leading-relaxed mt-3">
                    En caso de habilitarse la eliminación de cuentas, el usuario
                    podrá solicitar la eliminación de la información asociada a
                    su cuenta, salvo aquella que deba conservarse por una
                    obligación legal.
                </p>

            </section>



            {{-- Cambios --}}
            <section>

                <div class="flex items-center gap-3 mb-3">

                    <div
                        class="w-10 h-10 rounded-full bg-[#FCE7F1]
                               flex items-center justify-center
                               text-[#8a145b] font-bold"
                    >
                        8
                    </div>

                    <h2 class="font-script italic text-2xl text-[#7a1f56]">
                        Cambios al aviso de privacidad
                    </h2>

                </div>

                <p class="text-gray-600 leading-relaxed">
                    Este aviso podrá actualizarse cuando se incorporen nuevas
                    funciones a la aplicación o cuando cambie la forma en que se
                    recopilan o utilizan los datos personales.
                </p>

                <p class="text-gray-600 leading-relaxed mt-3">
                    Las modificaciones serán publicadas mediante esta misma
                    sección.
                </p>

            </section>



            {{-- Contacto --}}
            <section
                class="bg-[#FCF0F6] rounded-3xl p-6
                       border border-[#F3B4CE]"
            >

                <h2 class="font-script italic text-2xl text-[#7a1f56] mb-3">
                    Contacto
                </h2>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Para dudas, aclaraciones o solicitudes relacionadas con el
                    tratamiento de datos personales, el usuario podrá ponerse en
                    contacto con el responsable de la aplicación a través de los
                    medios de contacto que se establezcan para el proyecto.
                </p>

            </section>



            {{-- Botones --}}
            <div
                class="pt-5 border-t border-[#FCE7F1]
                       flex flex-col sm:flex-row
                       justify-center gap-3"
            >

                @auth

                    <a
                        href="{{ route('tareas.index') }}"
                        class="px-6 py-3 rounded-full
                               bg-gradient-to-r
                               from-[#c15b8f] to-[#7a1f56]
                               text-white font-semibold text-sm
                               text-center shadow-md
                               hover:opacity-90 transition"
                    >
                        ← Volver a mis recordatorios
                    </a>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="px-6 py-3 rounded-full
                               bg-gradient-to-r
                               from-[#c15b8f] to-[#7a1f56]
                               text-white font-semibold text-sm
                               text-center shadow-md
                               hover:opacity-90 transition"
                    >
                        ← Volver al inicio de sesión
                    </a>

                @endauth

            </div>

        </div>

    </main>

</body>

</html>