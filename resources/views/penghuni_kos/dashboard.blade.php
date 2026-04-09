<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penghuni Kos</title>
    @include('layouts.header')
    @vite('resources/css/app.css') 
</head>
<body class="bg-gray-100 min-h-screen">
    @include('layouts.sidebar')
    <!-- Main content -->
    <div class="p-2 mt-2 sm:ml-64 pt-10">
        <div class="container mx-auto py-8 px-4">
            <h1 class="text-xl font-bold text-gray-700 mb-6 text-center">Welcome, Silvira!</h1>
        </div>
        <div id="notifikasi-container">
            <h3>Notifikasi</h3>
            <ul id="notifikasi-list"></ul>
        </div>
    </div>
    <script>
        fetch('/notifikasi')
            .then(response => response.json())
            .then(data => {
                let list = document.getElementById('notifikasi-list');
                data.forEach(notif => {
                    let li = document.createElement('li');
                    li.innerHTML = `<a href="${notif.data.url}">${notif.data.message}</a>`;
                    list.appendChild(li);
                });
            });
    </script>
</body>
</html>
