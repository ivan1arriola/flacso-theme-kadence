(function () {
    'use strict';

    var input = document.querySelector('[data-convenios-search]');
    if (!input) return;

    function all(selector) {
        return Array.prototype.slice.call(document.querySelectorAll(selector));
    }

    var cards = all('.flacso-convenio-card');
    var groups = all('.flacso-convenios-group');
    var letters = all('.flacso-convenios-az button[data-l]');
    var counter = document.querySelector('[data-convenios-count]');
    var clear = document.querySelector('[data-convenios-clear]');
    var empty = document.querySelector('[data-convenios-empty]');
    var emptyQuery = document.querySelector('[data-convenios-query]');
    var nav = document.querySelector('.flacso-convenios-az');
    var toggle = document.querySelector('[data-convenios-az-toggle]');
    var toggleText = document.querySelector('[data-convenios-az-toggle-text]');
    var heading = document.getElementById('convenios-listado');
    var selected = '';

    function fold(value) {
        return String(value).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    }

    // Marca la coincidencia sobre el texto original, aunque la búsqueda ignore tildes.
    function highlight(title, query) {
        var text = title.textContent;
        var flat = '';
        var origin = [];
        for (var i = 0; i < text.length; i += 1) {
            var chars = fold(text.charAt(i));
            for (var j = 0; j < chars.length; j += 1) origin.push(i);
            flat += chars;
        }
        var at = query ? flat.indexOf(query) : -1;
        title.textContent = text;
        if (at === -1) return;
        var start = origin[at];
        var end = origin[at + query.length - 1] + 1;
        var mark = document.createElement('mark');
        mark.textContent = text.slice(start, end);
        title.textContent = text.slice(0, start);
        title.appendChild(mark);
        title.appendChild(document.createTextNode(text.slice(end)));
    }

    function update() {
        var query = fold(input.value).trim();
        var matches = cards.filter(function (card) {
            return fold(card.getAttribute('data-search')).indexOf(query) !== -1;
        });
        var available = {};
        matches.forEach(function (card) { available[card.getAttribute('data-letter')] = true; });
        var dropped = '';
        if (selected && !available[selected]) {
            dropped = selected;
            selected = '';
        }

        var visible = 0;
        cards.forEach(function (card) {
            var show = matches.indexOf(card) !== -1 && (!selected || card.getAttribute('data-letter') === selected);
            card.hidden = !show;
            if (show) visible += 1;
            highlight(card.querySelector('h4'), query);
        });
        groups.forEach(function (group) {
            group.hidden = !group.querySelector('.flacso-convenio-card:not([hidden])');
        });
        letters.forEach(function (button) {
            var letter = button.getAttribute('data-l');
            button.disabled = !available[letter];
            button.setAttribute('aria-pressed', String(letter === selected));
        });

        var status = '';
        if (query || selected || dropped) {
            status = visible === 1 ? '1 institución' : visible + ' instituciones';
            if (selected) status += ' con ' + selected;
            if (dropped) status += ' · se quitó el filtro ' + dropped;
        }
        counter.textContent = status;
        clear.hidden = !(input.value || selected);
        empty.hidden = visible !== 0;
        emptyQuery.textContent = input.value;
        toggleText.textContent = selected
            ? toggleText.getAttribute('data-selected') + ' ' + selected
            : toggleText.getAttribute('data-default');

        var params = new URLSearchParams(window.location.search);
        if (selected) params.set('letra', selected.toLowerCase()); else params.delete('letra');
        if (input.value) params.set('q', input.value); else params.delete('q');
        var search = params.toString();
        window.history.replaceState(window.history.state, '', window.location.pathname + (search ? '?' + search : '') + window.location.hash);
    }

    function reset() {
        input.value = '';
        selected = '';
        update();
        input.focus();
    }

    function setOpen(open) {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
    }

    toggle.addEventListener('click', function () {
        setOpen(!nav.classList.contains('is-open'));
    });

    letters.forEach(function (button) {
        button.addEventListener('click', function () {
            var letter = button.getAttribute('data-l');
            var mobile = window.getComputedStyle(toggle).display !== 'none';
            selected = letter === selected ? '' : letter;
            update();
            if (mobile) setOpen(false);
            (mobile ? toggle : button).focus({ preventScroll: true });
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            heading.scrollIntoView({ block: 'start', behavior: reduce ? 'auto' : 'smooth' });
        });
    });

    input.addEventListener('input', update);
    clear.addEventListener('click', reset);
    document.querySelector('[data-convenios-reset]').addEventListener('click', reset);

    var initial = new URLSearchParams(window.location.search);
    input.value = initial.get('q') || '';
    var initialLetter = (initial.get('letra') || '').toUpperCase();
    // Una letra sin instituciones (o inválida) se ignora sin aviso; update() la quita de la URL.
    selected = cards.some(function (card) { return card.getAttribute('data-letter') === initialLetter; }) ? initialLetter : '';
    update();
}());
