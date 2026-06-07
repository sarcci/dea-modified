<div>
    <h1>Етнички предели</h1>
    <a href="{{ route('predeli.create') }}">
        <button>Креирај</button>
    </a>
    <form method="GET" action="{{ route('predeli.index') }}">
        <select name="podracje" onchange="this.form.submit()">
            <option value="">Сите</option>
            @foreach($podracja as $podracje)
                <option value="{{ $podracje->id }}" {{ $selectedPodracje == $podracje->id ? 'selected' : '' }}>
                    {{ $podracje->ime }}
                </option>
            @endforeach
        </select>
    </form>
    
@if($podracja->isEmpty())
        <p>Нема игроорни подрачја.</p>
    @else
        @if($predeli->isEmpty())
            <p>Нема етнички предели за избраното игроорно подрачје.</p>
        @else
            <ul>
                @foreach($predeli as $predel)
                    <li>
                        {{ $predel->ime }}
                        <a href="{{ route('predeli.edit', $predel) }}">
                            <button style="float:right;">Edit</button>
                        </a>
                        <form action="{{ route('predeli.destroy', $predel) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="float:right;">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</div>