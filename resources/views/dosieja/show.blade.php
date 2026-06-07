<div>
    <h2>Досие {{ $dosie->inv_broj }}</h2>

    <p><strong>Игроорно подрачје:</strong>
        {{ $dosie->predel->igroornoPodracje->ime ?? '-' }}
    </p>

    <p><strong>Етнички предел:</strong>
        {{ $dosie->predel->ime ?? '-' }}
    </p>
    
    <p><strong>Година:</strong> {{ $dosie->godina }}</p>
    <hr>

    <p><strong>Истражувачи:</strong>
        {{ $dosie->istrazuvaci->map(fn($i) => $i->ime . ' ' . $i->prezime)->join(', ') ?: '-' }}
    </p>

    <p><strong>Ментори:</strong>
        {{ $dosie->mentori->map(fn($m) => $m->ime . ' ' . $m->prezime)->join(', ') ?: '-' }}
    </p>

    <p><strong>Клучни зборови:</strong>
        {{ $dosie->zborovi->pluck('zbor')->join(', ') ?: '-' }}
    </p>

    <p><strong>Соработници:</strong>
        {{ $dosie->sorabotnici->pluck('ime')->join(', ') ?: '-' }}
    </p>

    <p><strong>Населени места:</strong>
        {{ $dosie->mesta->pluck('ime')->join(', ') ?: '-' }}
    </p>
</div>