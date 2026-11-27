// Seleção de matchup em formato de draft (matchup.php).
// Um lado fica "ativo" por vez: o clique na grade escolhe para ele e passa a vez para o outro lado.
(function () {
    var form = document.querySelector('.draft__form');
    if (!form) return;

    var lados = {};
    form.querySelectorAll('.draft-lado').forEach(function (painel) {
        lados[painel.dataset.lado] = {
            painel: painel,
            campo: painel.querySelector('input[type="hidden"]'),
            botao: painel.querySelector('.draft-lado__botao'),
            nome: painel.querySelector('[data-nome]'),
            titulo: painel.querySelector('[data-titulo]'),
            rotulo: painel.dataset.lado === 'campeao' ? 'seu campeão' : 'o oponente'
        };
    });
    var outro = { campeao: 'oponente', oponente: 'campeao' };

    var opcoes = form.querySelectorAll('.draft__opcao[data-id]');
    var itens = form.querySelectorAll('.draft__grade li[data-rotas]');
    var busca = form.querySelector('[data-busca]');
    var status = form.querySelector('[data-status]');
    var vazio = form.querySelector('[data-vazio]');
    var erro = form.querySelector('[data-erro]');
    var ativo = 'campeao';

    function opcaoPorId(id) {
        return form.querySelector('.draft__opcao[data-id="' + id + '"]');
    }

    function ativar(nome) {
        ativo = nome;
        Object.keys(lados).forEach(function (n) {
            lados[n].painel.classList.toggle('draft-lado--ativo', n === nome);
            lados[n].botao.setAttribute('aria-pressed', n === nome ? 'true' : 'false');
        });
        status.textContent = lados[nome].rotulo;
        atualizarGrade();
    }

    function escolher(nome, opcao) {
        var lado = lados[nome];
        lado.campo.value = opcao.dataset.id;
        lado.nome.textContent = opcao.dataset.nome;
        lado.titulo.textContent = opcao.dataset.titulo;
        lado.painel.style.setProperty('--splash', 'url("' + opcao.dataset.splash + '")');
        lado.painel.classList.add('draft-lado--escolhido');
        // Reinicia a animação de entrada da arte.
        lado.painel.classList.remove('draft-lado--entrou');
        void lado.painel.offsetWidth;
        lado.painel.classList.add('draft-lado--entrou');
        erro.classList.remove('form-matchup__erro--visivel');

        // Passa a vez para o outro lado se ele ainda não escolheu.
        ativar(lados[outro[nome]].campo.value ? nome : outro[nome]);
    }

    // Marca na grade quem já foi escolhido por cada lado; o campeão de um lado fica bloqueado para o outro.
    function atualizarGrade() {
        var idAtivo = lados[ativo].campo.value;
        var idOutro = lados[outro[ativo]].campo.value;
        opcoes.forEach(function (opcao) {
            var id = opcao.dataset.id;
            opcao.classList.toggle('draft__opcao--azul', id === lados.campeao.campo.value);
            opcao.classList.toggle('draft__opcao--vermelho', id === lados.oponente.campo.value);
            opcao.disabled = id === idOutro;
            opcao.setAttribute('aria-pressed', id === idAtivo ? 'true' : 'false');
            opcao.setAttribute('aria-label', 'Escolher ' + opcao.dataset.nome + ' como ' + lados[ativo].rotulo
                + (id === idOutro ? ' (já escolhido pelo outro lado)' : ''));
        });
    }

    function filtrar() {
        var rota = form.querySelector('input[name="rota"]:checked').value;
        var termo = busca.value.trim().toLowerCase();
        var visiveis = 0;
        itens.forEach(function (item) {
            var serve = (!rota || item.dataset.rotas.split(' ').indexOf(rota) !== -1)
                && (!termo || item.dataset.buscaNome.indexOf(termo) !== -1);
            item.hidden = !serve;
            if (serve) visiveis++;
        });
        vazio.hidden = visiveis > 0;
    }

    opcoes.forEach(function (opcao) {
        opcao.addEventListener('click', function () { escolher(ativo, opcao); });
    });

    form.querySelector('[data-aleatorio]').addEventListener('click', function () {
        var livres = Array.prototype.filter.call(opcoes, function (opcao) {
            return !opcao.disabled && !opcao.closest('li').hidden;
        });
        if (livres.length) escolher(ativo, livres[Math.floor(Math.random() * livres.length)]);
    });

    Object.keys(lados).forEach(function (nome) {
        lados[nome].botao.addEventListener('click', function () { ativar(nome); });
    });

    form.querySelectorAll('input[name="rota"]').forEach(function (radio) {
        radio.addEventListener('change', filtrar);
    });
    busca.addEventListener('input', filtrar);
    // Enter na busca escolhe o primeiro resultado, em vez de enviar o formulário.
    busca.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        var primeira = Array.prototype.find.call(opcoes, function (opcao) {
            return !opcao.disabled && !opcao.closest('li').hidden;
        });
        if (primeira) escolher(ativo, primeira);
    });

    form.addEventListener('submit', function (e) {
        if (!lados.campeao.campo.value || !lados.oponente.campo.value) {
            e.preventDefault();
            erro.classList.add('form-matchup__erro--visivel');
            ativar(lados.campeao.campo.value ? 'oponente' : 'campeao');
        }
    });

    // Quem chega com os dois escolhidos começa editando o próprio campeão.
    ativar(lados.campeao.campo.value && !lados.oponente.campo.value ? 'oponente' : 'campeao');
    filtrar();
})();
