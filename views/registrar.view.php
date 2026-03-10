<section class="min-h-[calc(100vh-12rem)] flex items-center justify-center px-4">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-lime-500/30 bg-stone-900 shadow-2xl shadow-lime-950/20 lg:grid-cols-[0.95fr_1.05fr]">
        <div class="hidden lg:flex flex-col justify-between bg-stone-950 p-10">
            <div class="space-y-4">
                <span class="inline-flex w-fit rounded-full border border-lime-500/30 px-4 py-1 text-sm font-semibold uppercase tracking-[0.3em] text-lime-400">
                    Novo leitor
                </span>
                <h1 class="max-w-md text-5xl font-black leading-tight text-stone-50">
                    Crie sua conta e comece sua biblioteca digital.
                </h1>
                <p class="max-w-md text-base text-stone-400">
                    Registre seus livros, acompanhe progresso e monte uma colecao personalizada com suas proximas leituras.
                </p>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5">
                    <p class="text-sm font-semibold text-stone-200">Perfil organizado</p>
                    <p class="mt-2 text-sm text-stone-400">Salve favoritos, historico de leitura e avaliacoes em um unico lugar.</p>
                </div>
                <div class="rounded-2xl border border-stone-800 bg-gradient-to-br from-lime-500/15 to-transparent p-5">
                    <p class="text-sm font-semibold text-lime-300">Descobertas sob medida</p>
                    <p class="mt-2 text-sm text-stone-400">Receba recomendacoes e acompanhe livros que realmente combinam com voce.</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-stone-900 via-stone-900 to-stone-950 p-6 sm:p-10">
            <div class="mx-auto w-full max-w-lg space-y-8">
                <div class="space-y-3">
                    <span class="inline-flex rounded-full border border-lime-500/40 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">
                        Criar conta
                    </span>
                    <div>
                        <h2 class="text-3xl font-bold text-stone-50">Registrar</h2>
                        <p class="mt-2 text-sm text-stone-400">
                            Preencha seus dados para entrar no universo do Book Wise.
                        </p>
                    </div>
                </div>

                <form method="POST" action="/registrar" class="space-y-5">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="space-y-2 sm:col-span-2">
                            <label for="nome" class="block text-sm font-semibold text-stone-200">Nome completo</label>
                            <input
                                id="nome"
                                name="nome"
                                type="text"
                                placeholder="Seu nome"
                                class="w-full rounded-2xl border border-stone-700 bg-stone-950 px-4 py-3 text-stone-100 placeholder:text-stone-500 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30"
                                required>
                        </div>

                        <div class="space-y-2 sm:col-span-2">
                            <label for="email" class="block text-sm font-semibold text-stone-200">E-mail</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                placeholder="voce@email.com"
                                class="w-full rounded-2xl border border-stone-700 bg-stone-950 px-4 py-3 text-stone-100 placeholder:text-stone-500 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30"
                                required>
                        </div>

                        <div class="space-y-2">
                            <label for="senha" class="block text-sm font-semibold text-stone-200">Senha</label>
                            <input
                                id="senha"
                                name="senha"
                                type="password"
                                placeholder="Minimo de 8 caracteres"
                                class="w-full rounded-2xl border border-stone-700 bg-stone-950 px-4 py-3 text-stone-100 placeholder:text-stone-500 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30"
                                required>
                        </div>

                        <div class="space-y-2">
                            <label for="confirmar_senha" class="block text-sm font-semibold text-stone-200">Confirmar senha</label>
                            <input
                                id="confirmar_senha"
                                name="confirmar_senha"
                                type="password"
                                placeholder="Repita a senha"
                                class="w-full rounded-2xl border border-stone-700 bg-stone-950 px-4 py-3 text-stone-100 placeholder:text-stone-500 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30"
                                required>
                        </div>
                    </div>

                    <label class="flex items-start gap-3 rounded-2xl border border-stone-800 bg-stone-950/60 p-4 text-sm text-stone-400">
                        <input
                            name="aceite"
                            type="checkbox"
                            class="mt-1 h-4 w-4 rounded border-stone-600 bg-stone-950 text-lime-500 focus:ring-lime-500/30"
                            required>
                        <span>
                            Concordo com os termos de uso e com a politica de privacidade da plataforma.
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="w-full rounded-2xl bg-lime-500 px-4 py-3 text-base font-bold text-stone-950 transition-colors duration-300 hover:bg-lime-400">
                        Criar conta
                    </button>
                </form>

                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-stone-800"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-stone-900 px-3 text-xs font-semibold uppercase tracking-[0.3em] text-stone-500">
                            ou
                        </span>
                    </div>
                </div>

                <button
                    type="button"
                    class="flex w-full items-center justify-center gap-3 rounded-2xl border border-stone-700 px-4 py-3 font-semibold text-stone-200 transition-colors duration-300 hover:border-lime-500 hover:text-lime-300">
                    Registrar com Google
                </button>

                <p class="text-center text-sm text-stone-400">
                    Ja possui conta?
                    <a href="/login" class="font-semibold text-lime-400 hover:text-lime-300 hover:underline">
                        Fazer login
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>
