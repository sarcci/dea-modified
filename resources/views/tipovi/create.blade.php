<div>
    <h1>Креирај тип</h1>
    <form action="/tipovi" method="POST">
        @csrf
        <label for="ime">Име: </label>
        <input type="text" id="ime" name="ime" required>
        <button type="submit">Креирај</button>
    </form>
</div>