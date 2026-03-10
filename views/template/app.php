<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Book Wise</title>
</head>

<body class="bg-stone-950 text-stone-200">
    <header class="bg-stone-900">
        <nav class="mx-auto max-w-screen-lg flex justify-between py-4">
            <div class="text-xl font-bold tracking-wide">Book Wise</div>
            <ul class="flex gap-4 space-x-4 font-bold">
                <li><a href="/index" class="text-lime-500 hover:underline">Home</a></li>
                <li><a href="/meus-livros" class="text-lime-500 hover:underline">Meus Livros</a></li>
            </ul>
            <ul class="flex gap-4 space-x-4 font-bold">
                <li><a href="/login" class="text-lime-500 hover:underline">Login</a></li>
                <li><a href="/registrar" class="text-lime-500 hover:underline">Registrar</a></li>
            </ul>
        </nav>
    </header>

    <main class="mx-auto max-w-screen-lg py-8 space-y-8">
        <?php require "views/{$view}.view.php"; ?>
    </main>
</body>

</html>