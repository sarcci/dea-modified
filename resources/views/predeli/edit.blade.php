<div>
    <h1>Измени етнички предел</h1>

    @if($podracja->isEmpty())
        <p>Нема игроорни подрачја, прво внeсете игроорно подрачје.</p>

    @else
        <form action="{{ route('predeli.update', $predel) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="ime">Име: </label>
            <input type="text" id="ime" name="ime" value="{{ old('ime') }}" required>

            @error('ime')
                <div class="alert alert-danger" style="color: red;">
                    Внесете уникатно име на предел.
                </div>
            @enderror

            <label for="broj">Број: </label>
            <input type="number" id="broj" name="broj" value="{{ old('broj') }}" required min="1" max="50">

            @error('broj')
                <div class="alert alert-danger" style="color: red;">
                    Внесете уникатен број на предел.
                </div>
            @enderror

            <label for="igroorno_podracje_id">Игроорно подрачје: </label>
            <select name="podracje" id="igroorno_podracje_id" required>
                @foreach($podracja as $podracje)
                    <option value="{{ $podracje->id }}" {{ $predel->igroorno_podracje_id == $podracje->id ? 'selected' : '' }}>
                        {{ $podracje->ime }}
                    </option>
                @endforeach
            </select>

            <button type="submit" style="float:right;">Измени</button>
        </form>
    @endif
</div>