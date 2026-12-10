(() => {
    function medirCarta(carta) {
        if (!carta.dataset.fcOfferId) return;

        const datos = {
            content_name: carta.dataset.fcOfferTitle,
            content_category: 'oferta_academica',
            content_ids: [carta.dataset.fcOfferCode || 'oferta-' + carta.dataset.fcOfferId],
            offer_code: carta.dataset.fcOfferCode || '',
            offer_type: 'oferta',
            flacso_offer_type: window.location.pathname.split('/')[2] || '',
        };
        try {
            window.flacsoMetaTrack?.('ViewContent', { ...datos, flacso_stage: 'carta_informacion' });
        } catch (error) {
            // Un fallo de medición no debe afectar las acciones de la carta.
        }
        if (typeof window.flacsoMetaTrackCustom !== 'function') return;

        function registrar(nombre, extra = {}) {
            try {
                window.flacsoMetaTrackCustom(nombre, { ...datos, flacso_stage: 'carta_seccion_visible', ...extra });
            } catch (error) {
                // Las acciones de la carta también funcionan sin medición.
            }
        }

        function observar(seccion, eventos) {
            if (!seccion || eventos.size === 0) return;
            if (!('IntersectionObserver' in window)) {
                eventos.forEach((evento) => registrar(evento));
                return;
            }
            const observador = new IntersectionObserver((entradas) => {
                if (!entradas.some((entrada) => entrada.isIntersecting)) return;
                observador.disconnect();
                eventos.forEach((evento) => registrar(evento));
            }, { threshold: 0.35 });
            observador.observe(seccion);
        }

        observar(carta.querySelector('.fc-pricing-section'), new Set(['PreciosSectionView']));
        const eventosDocumentos = new Set();
        const eventosPorDocumento = { calendario: 'CalendarioAcademico', malla: 'MallaCurricular' };
        for (const enlace of carta.querySelectorAll('[data-fc-document]')) {
            const eventos = enlace.dataset.fcDocument.split(' ').map((tipo) => eventosPorDocumento[tipo]).filter(Boolean);
            eventos.forEach((evento) => eventosDocumentos.add(evento + 'SectionView'));
            enlace.addEventListener('click', () => {
                const extra = { flacso_stage: 'document_click', flacso_doc_url: enlace.href };
                eventos.forEach((evento) => registrar(evento + 'Click', extra));
            });
        }
        observar(carta.querySelector('#fc-planificacion'), eventosDocumentos);
    }

    const carta = document.querySelector('.flacso-carta-virtual');
    if (!carta) return;
    medirCarta(carta);

    const flotante = carta.querySelector('[data-fc-floating-cta]');
    if (flotante && 'IntersectionObserver' in window) {
        const movil = window.matchMedia('(width < 992px)');
        const visibles = new Set();
        const actualizar = () => {
            flotante.hidden = !movil.matches || visibles.size > 0;
        };
        const observador = new IntersectionObserver((entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting && entry.intersectionRatio > 0) {
                    visibles.add(entry.target);
                } else {
                    visibles.delete(entry.target);
                }
            }
            actualizar();
        }, { threshold: [0, 0.01] });

        for (const enlace of carta.querySelectorAll('[data-flacso-preinscription-cta="1"]')) {
            if (!flotante.contains(enlace)) observador.observe(enlace);
        }
        movil.addEventListener('change', actualizar);
    }

    const carrusel = carta.querySelector('[data-fc-carousel]');
    if (!carrusel) return;

    const pista = carrusel.querySelector('.fc-convenios__track');
    const lista = carrusel.querySelector('.fc-convenios__list');
    const reducir = window.matchMedia('(prefers-reduced-motion: reduce)');
    const puntero = window.matchMedia('(hover: hover)');
    const copia = lista.cloneNode(true);
    copia.setAttribute('aria-hidden', 'true');

    let inicioArrastre = null;
    let anchoVuelta = 0;
    let animacion = null;
    let ultimoTiempo = null;
    let fraccion = 0;
    let enPantalla = !('IntersectionObserver' in window);
    let toqueActivo = false;
    let pausaTactil = null;

    const debeMoverse = () => anchoVuelta > 0 && enPantalla && !document.hidden
        && !toqueActivo && pausaTactil === null
        && inicioArrastre === null && !carrusel.matches(':focus-within')
        && !(puntero.matches && carrusel.matches(':hover'));

    function mover(tiempo) {
        animacion = null;
        if (!debeMoverse()) {
            ultimoTiempo = null;
            fraccion = 0;
            return;
        }

        const transcurrido = ultimoTiempo === null ? 0 : Math.min(tiempo - ultimoTiempo, 50);
        ultimoTiempo = tiempo;
        fraccion += transcurrido * 0.09;
        const avance = Math.floor(fraccion);
        if (avance > 0) {
            fraccion -= avance;
            carrusel.scrollLeft = (carrusel.scrollLeft + avance) % anchoVuelta;
        }
        animacion = window.requestAnimationFrame(mover);
    }

    function actualizarMovimiento() {
        if (debeMoverse() && animacion === null) {
            animacion = window.requestAnimationFrame(mover);
        }
    }

    function ajustarPista() {
        const desborda = lista.getBoundingClientRect().width > carrusel.clientWidth;
        if (desborda && !reducir.matches) {
            if (!copia.isConnected) pista.append(copia);
            anchoVuelta = copia.offsetLeft - lista.offsetLeft;
        } else {
            if (anchoVuelta > 0) carrusel.scrollLeft %= anchoVuelta;
            copia.remove();
            anchoVuelta = 0;
        }
        actualizarMovimiento();
    }

    carrusel.addEventListener('pointerdown', (evento) => {
        if (!evento.isPrimary || evento.button !== 0) return;
        if (evento.pointerType === 'touch') return;
        evento.preventDefault();

        inicioArrastre = { id: evento.pointerId, x: evento.clientX, scroll: carrusel.scrollLeft };
        carrusel.setPointerCapture(evento.pointerId);
        carrusel.classList.add('is-dragging');
    });

    carrusel.addEventListener('pointermove', (evento) => {
        if (inicioArrastre?.id === evento.pointerId) {
            const destino = inicioArrastre.scroll + inicioArrastre.x - evento.clientX;
            carrusel.scrollLeft = anchoVuelta > 0 ? ((destino % anchoVuelta) + anchoVuelta) % anchoVuelta : destino;
        }
    });

    function terminarArrastre(evento) {
        if (inicioArrastre?.id !== evento.pointerId) return;
        inicioArrastre = null;
        carrusel.classList.remove('is-dragging');
        actualizarMovimiento();
    }

    // En táctil, el navegador maneja el desplazamiento y su inercia.
    function esperarInercia() {
        window.clearTimeout(pausaTactil);
        pausaTactil = window.setTimeout(() => {
            pausaTactil = null;
            actualizarMovimiento();
        }, 150);
    }

    carrusel.addEventListener('touchstart', () => {
        toqueActivo = true;
    }, { passive: true });
    function terminarToque(evento) {
        toqueActivo = evento.targetTouches.length > 0;
        if (!toqueActivo) esperarInercia();
    }
    carrusel.addEventListener('touchend', terminarToque, { passive: true });
    carrusel.addEventListener('touchcancel', terminarToque, { passive: true });
    carrusel.addEventListener('scroll', () => {
        if (pausaTactil !== null) esperarInercia();
    }, { passive: true });

    carrusel.addEventListener('dragstart', (evento) => evento.preventDefault());
    window.addEventListener('pointerup', terminarArrastre);
    window.addEventListener('pointercancel', terminarArrastre);
    carrusel.addEventListener('pointerleave', actualizarMovimiento);
    carrusel.addEventListener('focusout', () => window.requestAnimationFrame(actualizarMovimiento));
    document.addEventListener('visibilitychange', actualizarMovimiento);
    reducir.addEventListener('change', ajustarPista);
    window.addEventListener('resize', ajustarPista);
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entrada]) => {
            enPantalla = entrada.isIntersecting;
            actualizarMovimiento();
        }).observe(carrusel);
    }
    ajustarPista();
})();
