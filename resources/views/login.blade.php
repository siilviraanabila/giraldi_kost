<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.16/dist/tailwind.min.css" rel="stylesheet">
</head>

<body style="background-color: #FFFFFF;">

<!-- LOGIN CONTAINER -->
<div class="flex flex-col items-center justify-center px-6 mx-auto py-10 md:h-screen dark:bg-gray-900 mb-20">

    <div class="relative py-3 w-full sm:max-w-lg sm:mx-auto">
        <div class="absolute inset-0 mx-auto bg-gradient-to-r from-blue-300 to-blue-600 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl"></div>
        
        <div class="relative z-10 bg-white sm:rounded-3xl shadow-xl dark:bg-gray-800 p-6 sm:p-8">
            <h2 class="text-2xl text-center font-bold text-gray-900 dark:text-white">
                Login
            </h2>

            <form class="mt-8 space-y-6" action="" method="POST">
                @csrf

                @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                    <input type="text" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="johndoe@mail.com" required>
                </div>

                <div>
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                </div>

                <div class="flex justify-center">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Login</button>
                </div>

                <p class="text-center text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="whitespace-nowrap font-semibold text-gray-900 hover:underline">Sign up</a>
                </p>

            </form>
        </div>
    </div>

</div> <!-- END LOGIN CONTAINER -->


<!-- FOOTER (Full Width & Tidak Center) -->
<footer class="bg-gray-800 text-white py-8 w-full">
    <div class="container mx-auto text-center px-4">

        <p class="mb-3">
            Phone: 021 - 7994372 | Address: Jl. TMP Kalibata No.17, Jakarta Selatan, 12750, DKI Jakarta, Indonesia
        </p>

        <div class="flex justify-center space-x-6 mb-4">
            <a href="#" class="hover:text-blue-400">Facebook</a>
            <a href="#" class="hover:text-blue-400">Instagram</a>
        </div>

        <p class="text-sm">
            Copyright © 2025 Kementerian Transmigrasi Republik Indonesia
        </p>

    </div>
</footer>

</body>
</html>
