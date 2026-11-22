// Scripts usados em todas as páginas.

// Menu no celular
(function () {
    var botao = document.querySelector('.topo__menu-botao');
    var menu = document.getElementById('menu-principal');
    if (!botao || !menu) return;

    botao.addEventListener('click', function () {
        var aberto = botao.getAttribute('aria-expanded') === 'true';
        botao.setAttribute('aria-expanded', String(!aberto));
        menu.classList.toggle('menu--aberto', !aberto);
    });
})();

// Filtro do catálogo de campeões (campeoes.php)
(function () {
    var form = document.querySelector('[data-filtro-campeoes]');
    if (!form) return;

    var cards = document.querySelectorAll('.card-campeao');
    var contagem = form.querySelector('.filtros__contagem');
    var vazio = document.querySelector('.vazio-filtro');

    function filtrar() {
        var rota = form.rota.value;
        var classe = form.classe.value;
        var nome = form.nome.value.trim().toLowerCase();
        var visiveis = 0;

        cards.forEach(function (card) {
            var ok = (!rota || card.dataset.rotas.split(' ').indexOf(rota) !== -1)
                && (!classe || card.dataset.classes.split(' ').indexOf(classe) !== -1)
                && (!nome || card.textContent.toLowerCase().indexOf(nome) !== -1);
            card.hidden = !ok;
            if (ok) visiveis++;
        });

        contagem.textContent = visiveis + (visiveis === 1 ? ' campeão' : ' campeões');
        vazio.hidden = visiveis > 0;
    }

    form.addEventListener('input', filtrar);
    form.addEventListener('submit', function (e) { e.preventDefault(); });
    filtrar();
})();
