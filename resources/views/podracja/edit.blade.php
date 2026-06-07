<div>
    <h1>Измени игроорно подрачје</h1>
    <form action="{{ route('podracja.update', $podracje) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="ime">Име: </label>
        <input type="text" id="ime" name="ime" value="{{ $podracje->ime }}" required>
        <button type="submit" style="float:right;">Измени</button>
    </form>
</div>