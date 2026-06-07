<div>
    <h1>Игроорни подрачја</h1>
    <a href="{{ route('podracja.create') }}">
        <button>Креирај</button>
    </a>
    <ul>
        @foreach($podracja as $p)
            <li>
                {{ $p->ime }}
                <a href="{{ route('podracja.edit', $p) }}">
                    <button style="float:right;">Edit</button>
                </a>
                <form action="{{ route('podracja.destroy', $p) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="float:right;">Delete</button>
                </form>
            </li>
        @endforeach

        @if($podracja->isEmpty())
            <li>Нема податоци за игроорни подрачја.</li>
        @endif
    </ul>
</div>