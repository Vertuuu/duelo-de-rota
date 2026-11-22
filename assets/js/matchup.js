// Seleção de matchup (matchup.php): retrato ao escolher, filtro por rota e validação.
(function () {
    var form = document.querySelector('.form-matchup');
    if (!form) return;

    var selects = form.querySelectorAll('select');
    var erro = form.querySelector('.form-matchup__erro');

    function atualizarRetrato(select) {
        var img = form.querySelector('[data-retrato-de="' + select.name + '"]');
        img.src = select.value
            ? select.dataset.ddragon + '/champion/' + encodeURIComponent(select.value) + '.png'
            : img.dataset.vazio;
    }

    function filtrarPorRota() {
        var rota = form.querySelector('input[name="rota"]:checked').value;
        selects.forEach(function (select) {
            Array.prototype.forEach.call(select.options, function (opcao) {
                if (!opcao.value) return;
                var serve = !rota || opcao.dataset.rotas.split(' ').indexOf(rota) !== -1;
                opcao.hidden = !serve;
                opcao.disabled = !serve;
            });
            if (select.selectedOptions[0] && select.selectedOptions[0].disabled) {
                select.value = '';
                atualizarRetrato(select);
            }
        });
    }

    selects.forEach(function (select) {
        select.addEventListener('change', function () {
            atualizarRetrato(select);
            erro.hidden = true;
        });
    });

    form.querySelectorAll('input[name="rota"]').forEach(function (radio) {
        radio.addEventListener('change', filtrarPorRota);
    });

    form.addEventListener('submit', function (e) {
        if (selects[0].value && selects[0].value === selects[1].value) {
            e.preventDefault();
            erro.hidden = false;
        }
    });

    filtrarPorRota();
})();
