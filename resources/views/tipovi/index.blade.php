<div>
    <h1>Типови на артефакти</h1>
    <a href="{{ route('tipovi.create') }}">
        <button>Креирај</button>
    </a>
    <ul>
        @foreach($tipovi as $t)
            <li>
                {{ $t->ime }}
                <a href="{{ route('tipovi.edit', $t) }}">
                    <button style="float:right;">Измени</button>
                </a>
                <form action="{{ route('tipovi.destroy', $t) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="float:right;">Избриши</button>
                </form>
            </li>
        @endforeach

        @if($tipovi->isEmpty())
            <li>Нема податоци за типови.</li>
        @endif
    </ul>
</div>