<div>
    <h1>Досиеја</h1>
    <a href="{{ route('dosieja.create') }}">
        <button>Креирај</button>
    </a>
    <ul>
        @foreach($dosieja as $dosie)
            <li>
                {{ $dosie->inv_broj }}
                <a href="{{ route('dosieja.show', $dosie->id) }}">
                    <button type="button">Преглед</button>
                </a>

                <a href="{{ route('dosieja.edit', $dosie->id) }}">
                    <button type="button">Измени</button>
                </a>
                <form action="{{ route('dosieja.destroy', $dosie->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="float:right;">Избриши</button>
                </form>
            </li>
        @endforeach

        @if($dosieja->isEmpty())
            <li>Нема податоци за досиеја.</li>
        @endif
    </ul>
</div>