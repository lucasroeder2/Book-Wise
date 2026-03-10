<section class="space-y-8">
    <a href="/index" class="inline-flex items-center gap-2 text-sm font-semibold text-lime-400 transition-colors duration-300 hover:text-lime-300 hover:underline">
        Voltar para a biblioteca
    </a>

    <div class="grid gap-6 overflow-hidden rounded-3xl border border-lime-500/30 bg-stone-900 shadow-2xl shadow-lime-950/20 lg:grid-cols-[0.8fr_1.2fr]">
        <div class="flex items-center justify-center bg-gradient-to-br from-lime-500 via-lime-400 to-emerald-300 p-8 sm:p-10">
            <div class="flex h-[26rem] w-full max-w-xs flex-col justify-between rounded-[2rem] bg-stone-950 p-8 text-stone-50 shadow-2xl shadow-stone-950/40">
                <div class="space-y-3">
                    <span class="inline-flex rounded-full border border-lime-500/30 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">
                        Book Wise
                    </span>
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-stone-500">Edicao em destaque</p>
                </div>

                <div class="space-y-4">
                    <h1 class="text-3xl font-black leading-tight"><?= $livro['titulo'] ?></h1>
                    <p class="text-sm italic text-stone-400"><?= $livro['autor'] ?></p>
                </div>

                <div class="rounded-2xl border border-stone-800 bg-stone-900 p-4">
                    <p class="text-xs uppercase tracking-[0.3em] text-stone-500">Avaliacao</p>
                    <p class="mt-2 text-2xl font-bold text-lime-400"><?= $livro['avaliacao'] ?>/5</p>
                    <p class="mt-1 text-sm text-stone-400"><?= $livro['num_avaliacoes'] ?> avaliacoes</p>
                </div>
            </div>
        </div>

        <div class="space-y-8 p-6 sm:p-10">
            <div class="space-y-4">
                <span class="inline-flex rounded-full border border-lime-500/40 px-4 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">
                    Detalhes do livro
                </span>
                <div class="space-y-3">
                    <h2 class="text-4xl font-black leading-tight text-stone-50"><?= $livro['titulo'] ?></h2>
                    <p class="text-base text-stone-400">
                        Uma pagina pensada para destacar a obra, facilitar a descoberta e reforcar a identidade visual do Book Wise.
                    </p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-stone-800 bg-stone-950/60 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Autor</p>
                    <p class="mt-3 text-lg font-semibold text-stone-100"><?= $livro['autor'] ?></p>
                </div>
                <div class="rounded-2xl border border-stone-800 bg-stone-950/60 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Nota media</p>
                    <p class="mt-3 text-lg font-semibold text-lime-400"><?= $livro['avaliacao'] ?>/5</p>
                </div>
                <div class="rounded-2xl border border-stone-800 bg-stone-950/60 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">Leitores</p>
                    <p class="mt-3 text-lg font-semibold text-stone-100"><?= $livro['num_avaliacoes'] ?> avaliacoes</p>
                </div>
            </div>

            <div class="rounded-3xl border border-lime-500/20 bg-stone-950/70 p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-lime-400">Sinopse</p>
                <p class="mt-4 text-base leading-7 text-stone-300">
                    <?= $livro['descricao'] ?>
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="button" class="rounded-2xl bg-lime-500 px-6 py-3 font-bold text-stone-950 transition-colors duration-300 hover:bg-lime-400">
                    Quero ler
                </button>
                <button type="button" class="rounded-2xl border border-stone-700 px-6 py-3 font-semibold text-stone-200 transition-colors duration-300 hover:border-lime-500 hover:text-lime-300">
                    Adicionar aos favoritos
                </button>
            </div>
        </div>
    </div>
</section>
