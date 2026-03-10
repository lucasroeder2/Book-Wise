<section class="min-h-[calc(100vh-12rem)] flex items-center justify-center px-4">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl border border-lime-500/30 bg-stone-900 shadow-2xl shadow-lime-950/20 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-lime-500 via-lime-400 to-emerald-300 p-10 text-stone-950">
            <div class="space-y-4">
                <span class="inline-flex rounded-full bg-stone-950/10 px-4 py-1 text-sm font-semibold uppercase tracking-[0.3em]">
                    Book Wise
                </span>
                <h1 class="max-w-md text-5xl font-black leading-tight">
                    Organize suas leituras em um so lugar.
                </h1>
                <p class="max-w-md text-base font-medium text-stone-950/80">
                    Entre para acompanhar livros, salvar favoritos e continuar de onde parou.
                </p>
            </div>

            <div class="grid gap-4 text-sm font-semibold">
                <div class="rounded-2xl bg-stone-950/10 p-4 backdrop-blur-sm">
                    Monte sua biblioteca pessoal e acompanhe cada avaliacao.
                </div>
                <div class="rounded-2xl bg-stone-950/10 p-4 backdrop-blur-sm">
                    Descubra titulos novos com base no que voce ja le.
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-10">
            <div class="mx-auto w-full max-w-md space-y-8">
                <div class="space-y-3">
                    <span class="inline-flex rounded-full border border-lime-500/40 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-lime-400">
                        Acesse sua conta
                    </span>
                    <div>
                        <h2 class="text-3xl font-bold text-stone-50">Login</h2>
                        <p class="mt-2 text-sm text-stone-400">
                            Informe seus dados para entrar no Book Wise.
                        </p>
                    </div>
                </div>

                <form method="POST" action="/login" class="space-y-5">
                    <div class="space-y-2">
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
                        <div class="flex items-center justify-between gap-4">
                            <label for="senha" class="block text-sm font-semibold text-stone-200">Senha</label>
                            <a href="/recuperar-senha" class="text-sm font-semibold text-lime-400 hover:text-lime-300 hover:underline">
                                Esqueci minha senha
                            </a>
                        </div>
                        <input
                            id="senha"
                            name="senha"
                            type="password"
                            placeholder="Digite sua senha"
                            class="w-full rounded-2xl border border-stone-700 bg-stone-950 px-4 py-3 text-stone-100 placeholder:text-stone-500 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-500/30"
                            required>
                    </div>

                    <label class="flex items-center gap-3 text-sm text-stone-400">
                        <input
                            name="lembrar"
                            type="checkbox"
                            class="h-4 w-4 rounded border-stone-600 bg-stone-950 text-lime-500 focus:ring-lime-500/30">
                        Manter conectado neste dispositivo
                    </label>

                    <button
                        type="submit"
                        class="w-full rounded-2xl bg-lime-500 px-4 py-3 text-base font-bold text-stone-950 transition-colors duration-300 hover:bg-lime-400">
                        Entrar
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
                    Continuar com Google
                </button>

                <p class="text-center text-sm text-stone-400">
                    Ainda nao tem conta?
                    <a href="/registrar" class="font-semibold text-lime-400 hover:text-lime-300 hover:underline">
                        Criar cadastro
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>

