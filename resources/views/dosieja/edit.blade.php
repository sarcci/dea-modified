<h1> Изменете податоци за досие {{ $dosie->inv_broj }}</h1>

<form method="POST" action="{{ route('dosieja.update', $dosie->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label>Игроорно подрачје</label>

        <select disabled>
            <option>{{ $dosie->predel->igroornoPodracje->ime ?? '' }}</option>
        </select>

        <input type="hidden" name="igroorno_podracje_id" value="{{ $dosie->igroorno_podracje_id }}">
    </div>

    @error('igroorno_podracje_id')
        <div style="color:red;">Полето е задолжително.</div>
    @enderror


    <div>
        <label>Етнички предел</label>

        <select disabled>
            <option>{{ $dosie->predel->ime ?? '' }}</option>
        </select>

        <input type="hidden" name="etnicki_predel_id" value="{{ $dosie->etnicki_predel_id }}">
    </div>

    @error('etnicki_predel_id')
        <div style="color:red;">Полето е задолжително.</div>
    @enderror


    <div>
        <label>Година</label>
        <input type="year" name="godina"
               value=" {{ $dosie->godina }}"
               disabled>
    </div>
    <hr>

    <div>
        <label>Истражувачи</label>

        <div id="istrazuvaci-list">

            @forelse($dosie->istrazuvaci as $i)
                <div class="entry-row">
                    <input type="text"
                        name="istrazuvaci[]"
                        value="{{ $i->ime }} {{ $i->prezime }}"
                        list="istrazuvaci-options"
                        placeholder="Име презиме"
                        pattern="^\S+\s+\S+.*">

                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @empty
                <div class="entry-row">
                    <input type="text"
                        name="istrazuvaci[]"
                        list="istrazuvaci-options"
                        placeholder="Име презиме"
                        pattern="^\S+\s+\S+.*">

                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforelse

        </div>

        <button type="button"
                onclick="addRow('istrazuvaci-list', 'istrazuvaci[]', 'istrazuvaci-options', '^\\S+\\s+\\S+.*')">+
        </button>

        <datalist id="istrazuvaci-options">
            @foreach($istrazuvaci as $i)
                <option value="{{ $i->ime }} {{ $i->prezime }}">
            @endforeach
        </datalist>
    </div>

    <div>
        <label>Ментори</label>

        <div id="mentori-list">

            @forelse($dosie->mentori as $m)
                <div class="entry-row">
                    <input type="text"
                        name="mentori[]"
                        value="{{ $m->ime }} {{ $m->prezime }}"
                        list="mentori-options"
                        placeholder="Име презиме"
                        pattern="^\S+\s+\S+.*"
                        >

                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @empty
                <div class="entry-row">
                    <input type="text"
                        name="mentori[]"
                        list="mentori-options"
                        placeholder="Име презиме"
                        pattern="^\S+\s+\S+.*">

                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforelse

        </div>

        <button type="button"
                onclick="addRow('mentori-list', 'mentori[]', 'mentori-options','^\\S+\\s+\\S+.*')">+
        </button>

        <datalist id="mentori-options">
            @foreach($mentori as $m)
                <option value="{{ $m->ime }} {{ $m->prezime }}">
            @endforeach
        </datalist>
    </div>

    <div>
        <label>Клучни зборови</label>

        <div id="zborovi-list">

            @forelse($dosie->zborovi as $z)
                <div class="entry-row">
                    <input type="text"
                        name="klucni_zborovi[]"
                        value="{{ $z->zbor }}"
                        list="zborovi-options"
                        placeholder="Збор">

                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @empty
                <div class="entry-row">
                    <input type="text"
                        name="klucni_zborovi[]"
                        list="zborovi-options"
                        placeholder="Збор">

                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforelse

        </div>

        <button type="button"
                onclick="addRow('zborovi-list', 'klucni_zborovi[]', 'zborovi-options')">
            +
        </button>

        <datalist id="zborovi-options">
            @foreach($klucni_zborovi as $z)
                <option value="{{ $z->zbor }}">
            @endforeach
        </datalist>
    </div>

    <div>
        <label>Соработници</label>
        <div id="sorabotnici-list">
            @forelse($dosie->sorabotnici as $s)
                <div class="entry-row">
                    <input type="text"
                           name="sorabotnici[]"
                           value="{{ $s->ime }}"
                           placeholder="Име презиме"
                           pattern="^\S+\s+\S+.*">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @empty
                <div class="entry-row">
                    <input type="text" name="sorabotnici[]" placeholder="Име презиме" pattern="^\S+\s+\S+.*">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforelse

        </div>
        <button type="button" onclick="addRow('sorabotnici-list','sorabotnici[]',null,'^\\S+\\s+\\S+.*')">+</button>
    </div>


    <div>
        <label>Населени места</label>
        <div id="mesta-list">

            @forelse($dosie->mesta as $n)
                <div class="entry-row">
                    <input type="text"
                           name="naseleni_mesta[]"
                           value="{{ $n->ime }}"
                           placeholder="Место">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @empty
                <div class="entry-row">
                    <input type="text" name="naseleni_mesta[]" placeholder="Место">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforelse

        </div>
        <button type="button" onclick="addRow('mesta-list','naseleni_mesta[]',null)">+</button>
    </div>

    <hr>

    <button type="submit">Измени</button>
</form>

<script>
    function addRow(listId, inputName, datalistId, pattern = null) {
        const list = document.getElementById(listId);
        const inputs = list.querySelectorAll('input');
        const last = inputs[inputs.length - 1];

        if (last && last.value.trim() === '') {
            last.focus();
            return;
        }
        const div = document.createElement('div');
        div.className = 'entry-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = inputName;
        if (pattern) input.pattern = pattern;

        if (datalistId) {
            input.setAttribute('list', datalistId);
        }

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = '-';
        btn.onclick = function () {
            removeRow(this);
        };

        div.appendChild(input);
        div.appendChild(btn);
        list.appendChild(div);
    }

    function removeRow(btn) {
        const row = btn.parentElement;
        const list = row.parentElement;

        if (list.querySelectorAll('.entry-row').length > 1) {
            row.remove();
        }
    }
</script>