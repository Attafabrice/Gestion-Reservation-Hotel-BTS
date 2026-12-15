@php $modules = config('droits.modules'); @endphp

<h5 class="mt-4 mb-2">Permissions</h5>

@if($locked)
    <div class="alert alert-info">
        Le rôle <strong>admin</strong> dispose de tous les droits : ses permissions ne sont pas modifiables.
    </div>
@endif

@error('permissions.*')
    <div class="text-danger mb-2">{{ $message }}</div>
@enderror

<div class="table-responsive mb-3">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th style="width:25%">Module</th>
                <th>Droits</th>
                <th class="text-center" style="width:80px">Tout</th>
            </tr>
        </thead>
        <tbody>
            @foreach($modules as $cle => $module)
                <tr>
                    <td>{{ $module['label'] }}</td>
                    <td>
                        @foreach($module['actions'] as $action => $label)
                            @php $perm = $cle . '.' . $action; @endphp
                            <div class="form-check form-check-inline">
                                <input class="form-check-input perm-{{ $cle }}" type="checkbox"
                                       name="permissions[]" value="{{ $perm }}"
                                       id="perm-{{ $cle }}-{{ $action }}"
                                       @checked($locked || in_array($perm, $selected))
                                       @disabled($locked)>
                                <label class="form-check-label" for="perm-{{ $cle }}-{{ $action }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </td>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input" data-toggle-row="{{ $cle }}" @disabled($locked)>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    document.querySelectorAll('[data-toggle-row]').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            document.querySelectorAll('.perm-' + toggle.dataset.toggleRow).forEach(function (c) {
                c.checked = toggle.checked;
            });
        });
    });
</script>