<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Iniciar sesión
    </title>


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >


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
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


    <style>

        body {

            font-family: 'Poppins', sans-serif;

        }

        /* Ocultar el botón nativo para mostrar contraseña del navegador */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        /* Evitar botones nativos adicionales en campos de contraseña */
        input[type="password"]::-webkit-credentials-auto-fill-button,
        input[type="password"]::-webkit-contacts-auto-fill-button {
            visibility: hidden;
            display: none !important;
            pointer-events: none;
            position: absolute;
            right: 0;
        }

    </style>

</head>



<body
    class="min-h-screen flex items-center justify-center p-4"
    style="
        background:
        radial-gradient(
            circle at top,
            #FDEFF5 0%,
            #FBD9E6 55%,
            #F6C2D9 100%
        );
    "
>



<div
    class="
        w-full
        max-w-sm
        bg-white
        rounded-[2rem]
        shadow-xl
        p-8
        md:p-10
    "
>


    <!-- TITULO -->


    <h1
        id="form-title"
        class="
            text-xl
            font-semibold
            text-gray-800
            text-center
            mb-1
        "
    >

        Inicia sesión en

        <span class="text-[#E85D9B]">
            tu cuenta
        </span>

    </h1>


    <p
        id="form-subtitle"
        class="
            text-xs
            text-gray-400
            text-center
            mb-8
        "
    >

        Bienvenida de nuevo, te extrañábamos

    </p>



    <!-- MENSAJE REGISTRO EXITOSO -->


    @if (session('success'))

    <div
        id="success-message"
        class="
            mb-5
            bg-green-50
            border
            border-green-200
            text-green-600
            text-xs
            rounded-xl
            p-4
            transition-all
            duration-500
        "
    >

        {{ session('success') }}

    </div>

@endif


    <!-- ERRORES -->


    @if ($errors->any())

        <div
            class="
                mb-5
                bg-red-50
                border
                border-red-200
                text-red-600
                text-xs
                rounded-xl
                p-4
            "
        >

            @foreach ($errors->all() as $error)

                <p>
                    {{ $error }}
                </p>

            @endforeach

        </div>

    @endif




    <!-- FORMULARIO -->


    <form
        id="auth-form"
        method="POST"
        action="{{ route('login') }}"
        class="space-y-4"
        autocomplete="off"
    >

        @csrf



        <!--
            GUARDA SI ESTAMOS EN LOGIN O REGISTRO
        -->


        <input
            type="hidden"
            name="auth_mode"
            id="auth_mode"
            value="{{ old('auth_mode', 'login') }}"
        >




        <!-- NOMBRE -->


        <div
            id="name-field-container"
            class="hidden"
        >

            <input

                type="text"

                name="name"

                id="name"

                value="{{ old('name') }}"

                placeholder="Nombre completo"

                class="
                    w-full
                    px-5
                    py-3
                    rounded-full
                    bg-[#FCF0F6]
                    border
                    border-transparent
                    focus:border-[#E85D9B]
                    focus:outline-none
                    text-sm
                    text-gray-700
                    placeholder:text-gray-400
                    transition
                "

            >

        </div>




        <!-- EMAIL -->


        <div>

            <input

                type="email"

                name="email"

                id="email"

                value=""

                autocomplete="off"

                placeholder="Correo electrónico"

                required

                autofocus

                class="
                    w-full
                    px-5
                    py-3
                    rounded-full
                    bg-[#FCF0F6]
                    border
                    border-transparent
                    focus:border-[#E85D9B]
                    focus:outline-none
                    text-sm
                    text-gray-700
                    placeholder:text-gray-400
                    transition
                "

            >

        </div>




        <!-- CONTRASEÑA -->


        <div class="relative">

            <input

                type="password"

                name="password"

                id="password"

                autocomplete="new-password"

                placeholder="Contraseña"

                required

                class="
                    w-full
                    px-5
                    py-3
                    pr-12
                    rounded-full
                    bg-[#FCF0F6]
                    border
                    border-transparent
                    focus:border-[#E85D9B]
                    focus:outline-none
                    text-sm
                    text-gray-700
                    placeholder:text-gray-400
                    transition
                "

            >

            <button
                type="button"
                onclick="togglePassword('password', 'password-eye')"
                class="
                    absolute
                    right-5
                    top-1/2
                    -translate-y-1/2
                    text-gray-400
                    hover:text-[#E85D9B]
                    transition
                    cursor-pointer
                "
                aria-label="Mostrar u ocultar contraseña"
            >
                <i
                    id="password-eye"
                    class="fa-solid fa-eye"
                ></i>
            </button>

        </div>




        <!-- REQUISITOS CONTRASEÑA -->


        <div
            id="password-requirements"
            class="
                hidden
                px-3
                text-[11px]
                text-gray-400
                leading-relaxed
            "
        >

            <p class="font-medium mb-1">

                La contraseña debe contener:

            </p>


            <p>
                • Mínimo 8 caracteres
            </p>

            <p>
                • Una letra mayúscula
            </p>

            <p>
                • Una letra minúscula
            </p>

            <p>
                • Un número
            </p>

            <p>
                • Un carácter especial
            </p>

        </div>




        <!-- CONFIRMAR CONTRASEÑA -->


        <div
            id="password-confirm-container"
            class="hidden"
        >

            <div class="relative">

                <input

                    type="password"

                    name="password_confirmation"

                    id="password_confirmation"

                    autocomplete="new-password"

                    placeholder="Confirmar contraseña"

                    class="
                        w-full
                        px-5
                        py-3
                        pr-12
                        rounded-full
                        bg-[#FCF0F6]
                        border
                        border-transparent
                        focus:border-[#E85D9B]
                        focus:outline-none
                        text-sm
                        text-gray-700
                        placeholder:text-gray-400
                        transition
                    "

                >

                <button
                    type="button"
                    onclick="togglePassword('password_confirmation', 'confirmation-eye')"
                    class="
                        absolute
                        right-5
                        top-1/2
                        -translate-y-1/2
                        text-gray-400
                        hover:text-[#E85D9B]
                        transition
                        cursor-pointer
                    "
                    aria-label="Mostrar u ocultar confirmación de contraseña"
                >
                    <i
                        id="confirmation-eye"
                        class="fa-solid fa-eye"
                    ></i>
                </button>

            </div>

        </div>




        <!-- OLVIDE CONTRASEÑA -->


        <div
            id="forgot-wrapper"
            class="text-right"
        >

            <a

                href="#"

                id="forgot-link"

                class="
                    text-xs
                    text-[#E85D9B]
                    hover:underline
                    font-medium
                "

            >

                ¿Olvidaste tu contraseña?

            </a>

        </div>




        <!-- BOTON -->


        <button

            type="submit"

            id="submit-btn"

            class="
                w-full
                bg-[#E85D9B]
                hover:bg-[#D94C89]
                text-white
                font-semibold
                py-3
                rounded-full
                text-sm
                shadow-md
                shadow-pink-200
                transition-all
                duration-300
            "

        >

            Iniciar sesión

        </button>


    </form>




    <!-- AVISO PRIVACIDAD -->


    <p
        class="
            text-[10px]
            text-gray-400
            text-center
            mt-4
            leading-relaxed
        "
    >

        Al utilizar esta aplicación aceptas el tratamiento de tus datos conforme a nuestro

        <a

            href="{{ route('privacidad') }}"

            target="_blank"

            class="
                text-[#E85D9B]
                font-semibold
                hover:underline
            "

        >

            Aviso de privacidad

        </a>.

    </p>




    <!-- DIVISOR -->


    <div
        class="
            flex
            items-center
            gap-3
            my-6
        "
    >

        <span
            class="
                flex-1
                h-px
                bg-gray-100
            "
        ></span>


        <span
            class="
                text-[11px]
                text-gray-400
            "
        >

            o continúa con

        </span>


        <span
            class="
                flex-1
                h-px
                bg-gray-100
            "
        ></span>

    </div>




    <!-- GOOGLE -->


    <a

        href="{{ route('auth.google') }}"

        class="
            w-full
            py-3
            px-4
            border
            border-gray-200
            rounded-full
            flex
            items-center
            justify-center
            gap-3
            text-xs
            text-gray-700
            font-medium
            hover:bg-gray-50
            transition-colors
        "

    >


        <svg
            class="w-4 h-4"
            viewBox="0 0 24 24"
        >

            <path
                fill="#4285F4"
                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
            />

            <path
                fill="#34A853"
                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
            />

            <path
                fill="#FBBC05"
                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
            />

            <path
                fill="#EA4335"
                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
            />

        </svg>


        <span>

            Continuar con Google

        </span>

    </a>




    <!-- CAMBIAR LOGIN / REGISTRO -->


    <p
        id="toggle-text"
        class="
            text-center
            text-xs
            text-gray-500
            mt-8
        "
    >

        ¿No tienes cuenta?

        <a

            href="#"

            onclick="switchTab('signin'); return false;"

            class="
                text-[#E85D9B]
                font-semibold
                hover:underline
            "

        >

            Regístrate

        </a>

    </p>


</div>




<script>



    // =========================================================
    // MOSTRAR / OCULTAR CONTRASEÑA
    // =========================================================

    function togglePassword(inputId, iconId)
    {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (!input || !icon) {
            return;
        }

        if (input.type === 'password')
        {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
        else
        {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }


    function switchTab(tab)
    {


        const formTitle =
            document.getElementById('form-title');


        const formSubtitle =
            document.getElementById('form-subtitle');


        const submitBtn =
            document.getElementById('submit-btn');


        const forgotWrapper =
            document.getElementById('forgot-wrapper');


        const authForm =
            document.getElementById('auth-form');


        const nameFieldContainer =
            document.getElementById('name-field-container');


        const nameInput =
            document.getElementById('name');


        const passwordConfirmContainer =
            document.getElementById('password-confirm-container');


        const passwordConfirmInput =
            document.getElementById('password_confirmation');


        const passwordRequirements =
            document.getElementById('password-requirements');


        const toggleText =
            document.getElementById('toggle-text');


        const authMode =
            document.getElementById('auth_mode');




        /*
        =========================
        LOGIN
        =========================
        */


        if (tab === 'login')
        {


            authMode.value = 'login';



            nameFieldContainer
                .classList
                .add('hidden');


            nameInput.required = false;



            passwordConfirmContainer
                .classList
                .add('hidden');


            passwordConfirmInput.required = false;



            passwordRequirements
                .classList
                .add('hidden');



            formTitle.innerHTML =
                'Inicia sesión en <span class="text-[#E85D9B]">tu cuenta</span>';



            formSubtitle.innerText =
                'Bienvenida de nuevo, te extrañábamos';



            submitBtn.innerText =
                'Iniciar sesión';



            forgotWrapper.style.display =
                'block';



            authForm.action =
                "{{ route('login') }}";



            toggleText.innerHTML =

                '¿No tienes cuenta? ' +

                '<a href="#" ' +

                'onclick="switchTab(\'signin\'); return false;" ' +

                'class="text-[#E85D9B] font-semibold hover:underline">' +

                'Regístrate' +

                '</a>';

        }




        /*
        =========================
        REGISTRO
        =========================
        */


        else if (tab === 'signin')
        {


            authMode.value = 'register';



            nameFieldContainer
                .classList
                .remove('hidden');


            nameInput.required = true;



            passwordConfirmContainer
                .classList
                .remove('hidden');


            passwordConfirmInput.required = true;



            passwordRequirements
                .classList
                .remove('hidden');



            formTitle.innerHTML =
                'Crea tu <span class="text-[#E85D9B]">cuenta</span>';



            formSubtitle.innerText =
                'Regístrate para comenzar';



            submitBtn.innerText =
                'Registrarme';



            forgotWrapper.style.display =
                'none';



            authForm.action =
                "{{ route('register') }}";



            toggleText.innerHTML =

                '¿Ya tienes cuenta? ' +

                '<a href="#" ' +

                'onclick="switchTab(\'login\'); return false;" ' +

                'class="text-[#E85D9B] font-semibold hover:underline">' +

                'Inicia sesión' +

                '</a>';

        }

    }




    /*
    ============================
    AL CARGAR LA PAGINA
    ============================
    */


    document.addEventListener(
        'DOMContentLoaded',
        function ()
        {


            const authMode =
                document.getElementById('auth_mode');



            if (authMode.value === 'register')
            {

                switchTab('signin');

            }

            else
            {

                switchTab('login');

            }


        }
    );

    setTimeout(function () {

    const successMessage =
        document.getElementById('success-message');

    if (successMessage) {

        successMessage.style.opacity = '0';

        setTimeout(function () {
            successMessage.style.display = 'none';
        }, 500);

    }

}, 2000);



    // =========================================================
    // LIMPIAR CAMPOS AL MOSTRAR EL LOGIN
    // =========================================================

    window.addEventListener('pageshow', function ()
    {
        const email =
            document.getElementById('email');

        const password =
            document.getElementById('password');

        const passwordConfirmation =
            document.getElementById('password_confirmation');

        const passwordEye =
            document.getElementById('password-eye');

        const confirmationEye =
            document.getElementById('confirmation-eye');


        if (email)
        {
            email.value = '';
        }


        if (password)
        {
            password.value = '';
            password.type = 'password';
        }


        if (passwordConfirmation)
        {
            passwordConfirmation.value = '';
            passwordConfirmation.type = 'password';
        }


        if (passwordEye)
        {
            passwordEye.classList.remove('fa-eye-slash');
            passwordEye.classList.add('fa-eye');
        }


        if (confirmationEye)
        {
            confirmationEye.classList.remove('fa-eye-slash');
            confirmationEye.classList.add('fa-eye');
        }
    });


</script>



</body>

</html>