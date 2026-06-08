<form method="POST" action="{{ route('dosieja.store') }}" enctype="multipart/form-data">
    @csrf
    <div>
        <label for="igroorno_podracje_id">Игроорно подрачје</label>
        <select name="igroorno_podracje_id" id="igroorno_podracje_id">
            <option value="" disabled selected>Изберете</option>
            @foreach($podracja as $po)
                <option value="{{ $po->id }}" {{ old('igroorno_podracje_id') == $po->id ? 'selected' : '' }}>
                    {{ $po->ime }}
                </option>
            @endforeach
        </select>
    </div>

    @error('igroorno_podracje_id')
        <div style="color: red;">
            Полето игроорно подрачје е задолжително.
        </div>
    @enderror

    <div>
        <label for="etnicki_predel_id">Етнички предел</label>
        <select name="etnicki_predel_id" id="etnicki_predel_id">
            <option value="" disabled selected>Изберете</option>
        </select>
    </div>

    @error('etnicki_predel_id')
        <div style="color: red;">
            Полето етнички предел е задолжително.
        </div>
    @enderror
    
    <div>
        <label for="reden_broj">Реден број</label>
        <input type="number" name="reden_broj" id="reden_broj" value="{{ old('reden_broj') }}">
    </div>

    @error('reden_broj')
        <div style="color: red;">
            Внесениот реден број е невалиден.
        </div>
    @enderror

    <div>
        <label for="godina">Година</label>
        <input type="number" name="godina" id="godina" value="{{ old('godina', date('Y')) }}">
    </div>

    @error('godina')
        <div style="color: red;">
            Внесете валидна година.
        </div>
    @enderror
    <hr>

    <div>
        <label>Истражувачи</label>
        <div id="istrazuvaci-list">
            @foreach(old('istrazuvaci', ['']) as $val)
                <div class="entry-row">
                    <input type="text" name="istrazuvaci[]" list="istrazuvaci-options" placeholder="Име презиме" value="{{ $val }}" pattern="^\S+\s+\S+.*">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforeach
        </div>
        <button type="button" onclick="addRow('istrazuvaci-list', 'istrazuvaci[]', 'istrazuvaci-options', '^\\S+\\s+\\S+.*')">+</button>
        <datalist id="istrazuvaci-options">
            @foreach($istrazuvaci as $i)
                <option value="{{ $i->ime }} {{ $i->prezime }}">
            @endforeach
        </datalist>
    </div>

    @if($errors->has('istrazuvaci.*'))
        <div style="color: red;">
            Внесете име и презима на барем еден истражувач.
        </div>
    @endif

    <div>
        <label>Ментор(и)</label>
        <div id="mentori-list">
            @foreach(old('mentori', ['']) as $val)
                <div class="entry-row">
                    <input type="text" name="mentori[]" list="mentori-options" placeholder="Име презиме" value="{{ $val }}" pattern="^\S+\s+\S+.*">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforeach
        </div>
        <button type="button" onclick="addRow('mentori-list', 'mentori[]', 'mentori-options', '^\\S+\\s+\\S+.*')">+</button>
        <datalist id="mentori-options">
            @foreach($mentori as $m)
                <option value="{{ $m->ime }} {{ $m->prezime }}">
            @endforeach
        </datalist>
    </div>

    @if($errors->has('mentori.*'))
        <div style="color: red;">
            Внесете име и презиме на барем еден ментор.
        </div>
    @endif

    <div>
        <label>Клучни зборови</label>
        <div id="klucni-list">
            @foreach(old('klucni_zborovi', ['']) as $val)
                <div class="entry-row">
                    <input type="text" name="klucni_zborovi[]" list="klucni-options" placeholder="Збор" value="{{ $val }}">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforeach
        </div>
        <button type="button" onclick="addRow('klucni-list', 'klucni_zborovi[]', 'klucni-options')">+</button>
        <datalist id="klucni-options">
            @foreach($klucni_zborovi as $k)
                <option value="{{ $k->zbor }}">
            @endforeach
        </datalist>
    </div>

    @if($errors->has('klucni_zborovi.*'))
        <div style="color: red;">
            Внесете барем еден клучен збор.
        </div>
    @endif

    <div>
        <label>Соработници</label>
        <div id="sorabotnici-list">
            @foreach(old('sorabotnici', ['']) as $val)
                <div class="entry-row">
                    <input type="text" name="sorabotnici[]" placeholder="Име презиме" value="{{ $val }}" pattern="^\S+\s+\S+.*">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforeach
        </div>
        <button type="button" onclick="addRow('sorabotnici-list', 'sorabotnici[]', null, '^\\S+\\s+\\S+.*')">+</button>
    </div>

    @if($errors->has('sorabotnici.*'))
        <div style="color: red;">
            Внесете име и презиме на барем еден соработник.
        </div>
    @endif

    <div>
        <label>Населени места</label>
        <div id="mesta-list">
            @foreach(old('naseleni_mesta', ['']) as $val)
                <div class="entry-row">
                    <input type="text" name="naseleni_mesta[]" list="mesta-options" placeholder="Место" value="{{ $val }}">
                    <button type="button" onclick="removeRow(this)">-</button>
                </div>
            @endforeach
        </div>
        <button type="button" onclick="addRow('mesta-list', 'naseleni_mesta[]', 'mesta-options')">+</button>
        <datalist id="mesta-options">
            @foreach($naseleni_mesta as $nm)
                <option value="{{ $nm->ime }}">
            @endforeach
        </datalist>
    </div>

    @if($errors->has('naseleni_mesta.*'))
        <div style="color: red;">
            Внесете барем едно населено место.
        </div>
    @endif

    <hr>

    <div>
        <label>Прилози</label>

        <div id="prilog-list"></div>

        <button type="button" onclick="addLinkRow()">+ Додај линк</button>
        <button type="button" onclick="addFileRow()">+ Додај датотека</button>
    </div>

    @if($errors->has('prilozi.*'))
        <div style="color: red;">
            Дозволени фајлови за прикачување: jpeg, jpg, png, pdf.
            Вашиот линк мора да започнува со https://...
        </div>
    @endif

    <hr>

    <button type="submit">Креирај</button>
</form>

<script>
    const predeli = @json($predeli);
    const oldPredel = "{{ old('etnicki_predel_id') }}";

    const podracjeSelect = document.getElementById('igroorno_podracje_id');
    const predelSelect  = document.getElementById('etnicki_predel_id');

    function populatePredeli(podracjeId, selectedId = null) {
        predelSelect.innerHTML = '<option value="" disabled selected>Изберете</option>';

        (predeli[podracjeId] ?? []).forEach(({ id, ime }) => {
            const opt = new Option(ime, id, false, String(id) === selectedId);
            predelSelect.appendChild(opt);
        });
    }

    podracjeSelect.addEventListener('change', function () {
        populatePredeli(this.value);
    });

    if (podracjeSelect.value) {
        populatePredeli(podracjeSelect.value, oldPredel);
    }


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
        if (datalistId) input.setAttribute('list', datalistId);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = '-';
        btn.onclick = function () { removeRow(this); };

        div.appendChild(input);
        div.appendChild(btn);
        list.appendChild(div);
    }

    function removeRow(btn) {
        const row = btn.closest('.entry-row');
        const list = row.parentElement;
        if (list.querySelectorAll('.entry-row').length > 1) {
            row.remove();
        }
    }

    function buildTipOptions() {
        const tips = @json($tips);
        let opts = '<option value="" disabled selected>Тип</option>';
        tips.forEach(t => {
            opts += `<option value="${t.id}">${t.ime}</option>`;
        });
        return opts;
    }

    function addLinkRow() {
        const list = document.getElementById('prilog-list');
        const idx  = list.querySelectorAll('.entry-row').length;
        const div  = document.createElement('div');
        div.className = 'entry-row';
        div.innerHTML = `
            <input type="url" name="prilozi_linkovi[${idx}][url]" placeholder="https://…">
            <select name="prilozi_linkovi[${idx}][tip_id]">${buildTipOptions()}</select>
            <label><input type="checkbox" name="prilozi_linkovi[${idx}][vidliv]" value="1"> Видливо</label>
            <button type="button" onclick="this.closest('.entry-row').remove()">-</button>
        `;
        list.appendChild(div);
    }

    function addFileRow() {
        const list = document.getElementById('prilog-list');
        const idx  = list.querySelectorAll('.entry-row').length;
        const div  = document.createElement('div');
        div.className = 'entry-row';
        div.innerHTML = `
            <input type="file" name="prilozi_datoteki[${idx}][datoteka]" accept=".jpg,.jpeg,.png,.pdf">
            <select name="prilozi_datoteki[${idx}][tip_id]">${buildTipOptions()}</select>
            <label><input type="checkbox" name="prilozi_datoteki[${idx}][vidliv]" value="1"> Видливо</label>
            <button type="button" onclick="this.closest('.entry-row').remove()">-</button>
        `;
        list.appendChild(div);
    }
</script>