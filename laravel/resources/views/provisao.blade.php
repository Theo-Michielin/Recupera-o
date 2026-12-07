<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/provisao.css')
    <title>Provisão</title>
</head>
<body>
    <div class="containermaior">
        <div class="linha linha--verde"></div>
        <div class="linha" style="background-color: white;"></div>
    </div>
    <div class="Tabela_teste">
        <div class="topo">
            <h1>Provisões</h1>
            <button class="botao_formulario" type="button" id="formulario" aria-label="Adicionar provisão">+</button>
        </div>

        <div class="colunas">
            <section class="coluna">
                <h2>Entradas</h2>
                @forelse ($entradas as $provisao)
                    <article class="provisao-item">
                        <strong>{{ $provisao->nome }}</strong>
                        <span>{{ $provisao->descricao }}</span>
                        <span>R$ {{ number_format($provisao->valor, 2, ',', '.') }}</span>
                        <small>Vencimento: {{ \Illuminate\Support\Carbon::parse($provisao->vencimento)->format('d/m/Y') }} · {{ $provisao->frequencia }}</small>
                    </article>
                @empty
                    <p class="vazio">Nenhuma entrada cadastrada.</p>
                @endforelse
            </section>

            <section class="coluna">
                <h2>Saídas</h2>
                @forelse ($saidas as $provisao)
                    <article class="provisao-item">
                        <strong>{{ $provisao->nome }}</strong>
                        <span>{{ $provisao->descricao }}</span>
                        <span>R$ {{ number_format($provisao->valor, 2, ',', '.') }}</span>
                        <small>Vencimento: {{ \Illuminate\Support\Carbon::parse($provisao->vencimento)->format('d/m/Y') }} · {{ $provisao->frequencia }}</small>
                    </article>
                @empty
                    <p class="vazio">Nenhuma saída cadastrada.</p>
                @endforelse
            </section>
        </div>
    </div>
    <div class="janela" id="janelaFormulario" @if (!$errors->any()) hidden @endif>
        <section class="janela__caixa" role="dialog" aria-modal="true" aria-labelledby="tituloFormulario">
            <button class="fecharFormulario" id="fecharFormulario" type="button" aria-label="Fechar formulário">×</button>
            <h2 id="tituloFormulario">Nova provisão</h2>
            <form action="{{ route('provisao.salvar') }}" method="POST">
                @csrf
                <label>Nome
                    <input type="text" name="nome" value="{{ old('nome') }}" maxlength="255" required>
                    @error('nome') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Descrição
                    <input type="text" name="descricao" value="{{ old('descricao') }}" maxlength="255" required>
                    @error('descricao') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Tipo
                    <select name="modo" required>
                        <option value="">Selecione</option>
                        <option value="entrada" @selected(old('modo') === 'entrada')>Entrada</option>
                        <option value="gasto" @selected(old('modo') === 'gasto')>Gasto</option>
                    </select>
                    @error('modo') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Valor (R$)
                    <input type="number" name="valor" value="{{ old('valor') }}" min="0.01" max="99999999.99" step="0.01" required>
                    @error('valor') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Vencimento
                    <input type="date" name="vencimento" value="{{ old('vencimento') }}" required>
                    @error('vencimento') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Frequência
                    <select name="frequencia" required>
                        <option value="">Selecione</option>
                        <option value="unica" @selected(old('frequencia') === 'unica')>Única</option>
                        <option value="mensal" @selected(old('frequencia') === 'mensal')>Mensal</option>
                        <option value="anual" @selected(old('frequencia') === 'anual')>Anual</option>
                    </select>
                    @error('frequencia') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Data de início
                    <input type="date" name="datainicio" value="{{ old('datainicio') }}" required>
                    @error('datainicio') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <label>Data de fim
                    <input type="date" name="datafim" value="{{ old('datafim') }}" required>
                    @error('datafim') <small class="erro">{{ $message }}</small> @enderror
                </label>
                <button class="salvarFormulario" type="submit">Cadastrar provisão</button>
            </form>
        </section>
    </div>
<script>
    const janela = document.getElementById('janelaFormulario');

    document.getElementById('formulario').addEventListener('click', function() {
        janela.hidden = false;
    });

    document.getElementById('fecharFormulario').addEventListener('click', function() {
        janela.hidden = true;
    });

    janela.addEventListener('click', function(evento) {
        if (evento.target === janela) {
            janela.hidden = true;
        }
    });

    document.addEventListener('keydown', function(evento) {
        if (evento.key === 'Escape') {
            janela.hidden = true;
        }
    });
</script>
</body>
</html>