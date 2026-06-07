<div>
    <h1>Креирај игроорно подрачје</h1>
    <form action="/podracja" method="POST">
        @csrf
        <label for="ime">Име: </label>
        <input type="text" id="ime" name="ime" required>
        <button type="submit">Креирај</button>
    </form>
</div>