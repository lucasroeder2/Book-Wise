<section class="space-y-10">
    <div class="grid gap-6 overflow-hidden rounded-3xl border border-lime-500/30 bg-stone-900 shadow-2xl shadow-lime-950/20 lg:grid-cols-[1.15fr_0.85fr]">
        <div class="space-y-6 bg-gradient-to-br from-stone-950 via-stone-900 to-stone-900 p-6 sm:p-10">
            <span class="inline-flex rounded-full border border-lime-500/40 px-4 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">
                Biblioteca digital
            </span>

            <div class="space-y-4">
                <h1 class="max-w-2xl text-4xl font-black leading-tight text-stone-50 sm:text-5xl">
                    Descubra, organize e acompanhe suas proximas leituras no Book Wise.
                </h1>
                <p class="max-w-2xl text-sm leading-6 text-stone-400 sm:text-base">
                    Explore historias marcantes, monte sua colecao pessoal e encontre livros que combinam com o seu ritmo de leitura.
                </p>
            </div>

            <form class="flex flex-col gap-3 sm:flex-row">
                <input
                    name="pesquisar"
                    type="text"
                    placeholder="Pesquisar livros, autores ou generos..."
                    class="w-full rounded-2xl border border-stone-700 bg-stone-950 px-4 py-3 text-stone-200 placeholder:text-stone-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30 focus:border-lime-500">

                <button
                    type="submit"
                    class="rounded-2xl bg-lime-500 px-6 py-3 font-bold text-stone-950 transition-colors duration-300 hover:bg-lime-400">
                    Pesquisar
                </button>
            </form>
        </div>

        <div class="grid gap-4 bg-gradient-to-br from-lime-500 via-lime-400 to-emerald-300 p-6 text-stone-950 sm:p-10">
            <div class="rounded-2xl bg-stone-950/10 p-5 backdrop-blur-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.2em]">Leituras em alta</p>
                <p class="mt-3 text-3xl font-black"><?= count($livros) ?> titulos</p>
                <p class="mt-2 text-sm font-medium text-stone-950/75">
                    Uma selecao inicial para inspirar sua proxima escolha.
                </p>
            </div>

            <div class="rounded-2xl bg-stone-950/10 p-5 backdrop-blur-sm">
                <p class="text-sm font-semibold">Curadoria pensada para leitores</p>
                <p class="mt-2 text-sm text-stone-950/75">
                    Acompanhe avaliacoes, encontre autores e navegue por uma experiencia mais organizada.
                </p>
            </div>
        </div>
    </div>

    <section class="space-y-4">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-lime-400">Catalogo</p>
                <h2 class="text-2xl font-bold text-stone-50">Livros para explorar</h2>
            </div>
            <p class="text-sm text-stone-500"><?= count($livros) ?> resultados disponiveis</p>
        </div>

        <div class="grid gap-5 grid-cols-1 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($livros as $livro): ?>
                <article class="group rounded-3xl border border-lime-500/20 bg-stone-900 p-5 transition-colors duration-300 hover:border-lime-500/50">
                    <div class="flex gap-4">
                        <div class="flex h-28 w-24 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-lime-500/20 to-emerald-400/10 text-xs font-bold uppercase tracking-[0.2em] text-lime-300">
                            Capa
                        </div>

                        <div class="min-w-0 space-y-3">
                            <div>
                                <a href="/livro.php?id=<?= $livro['id'] ?>" class="line-clamp-2 text-lg font-semibold text-stone-100 transition-colors duration-300 group-hover:text-lime-300 hover:underline">
                                    <?= $livro['titulo'] ?>
                                </a>
                                <p class="mt-1 text-sm italic text-stone-400"><?= $livro['autor'] ?></p>
                            </div>

                            <div class="inline-flex rounded-full border border-stone-700 px-3 py-1 text-xs font-semibold text-stone-300">
                                Nota <?= $livro['avaliacao'] ?> - <?= $livro['num_avaliacoes'] ?> avaliacoes
                            </div>
                        </div>
                    </div>

                    <p class="mt-4 text-sm leading-6 text-stone-400">
                        <?= $livro['descricao'] ?>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</section>
