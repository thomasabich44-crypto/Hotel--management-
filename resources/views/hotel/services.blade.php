@extends('layouts.hotel')

@section('title', 'Services')

@section('content')
    @php
        $serviceCount = $services->count();
        $servicesInUse = $services->filter(fn ($service) => $service->reservations_count > 0)->count();
        $serviceBookings = $services->sum('reservations_count');
        $averagePrice = $services->avg('price') ?? 0;
    @endphp
    <style>
        .services-page{--service-navy:#142D4E;--service-gold:#D6AE62;--service-teal:#0D9488}
        .services-page .panel{overflow:visible}
        .services-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:23px}
        .services-heading-copy{display:flex;align-items:center;gap:13px}
        .services-heading-mark{width:42px;height:42px;display:grid;place-items:center;flex:none;border-radius:12px;background:#f6f1e7;color:#a57d36}
        .services-heading-mark svg{width:21px;height:21px}
        .services-heading .subtitle{margin-bottom:0}
        .services-page .create-service-button{background:linear-gradient(135deg,#D6AE62,#c79a43);color:#142D4E;padding:11px 16px;box-shadow:0 4px 12px rgba(175,133,54,.18)}
        .services-page .create-service-button:hover{background:linear-gradient(135deg,#e1bc77,#c79a43);transform:translateY(-1px)}
        .services-page .create-service-button svg{width:16px;height:16px}
        .services-page .panel-kicker{display:block;color:#a57d36;font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:5px}
        .services-page .panel-head{align-items:flex-start}
        .services-page .service-stats{margin-top:0}
        .services-page .service-stats .card:nth-child(2):before{background:#0D9488}
        .services-page .service-stats .card:nth-child(3):before{background:#91a7c0}
        .services-page .service-stats .card:nth-child(4):before{background:#D6AE62}
        .services-page .service-stats .card:nth-child(2) .card-icon{background:#e8f5f2;color:#0D8177}
        .services-page .service-stats .card:nth-child(3) .card-icon{background:#edf2f7;color:#58718d}
        .services-page .service-stats .card:nth-child(4) .card-icon{background:#f6f1e7;color:#a57d36}
        .services-page .service-create-panel{border-top:3px solid #D6AE62}
        .services-page .field input:focus,.services-page .field textarea:focus{outline:2px solid rgba(13,148,136,.24);border-color:#0D9488}
        .services-page .add-service-submit{justify-self:start;min-width:155px;background:linear-gradient(135deg,#D6AE62,#c79a43);color:#142D4E;box-shadow:0 4px 12px rgba(175,133,54,.18)}
        .services-page .add-service-submit:hover{background:linear-gradient(135deg,#e1bc77,#c79a43)}
        .services-tools{display:flex;align-items:center;gap:10px;margin-bottom:15px}
        .services-search{position:relative;flex:1;min-width:180px}
        .services-search svg{position:absolute;top:50%;left:12px;width:17px;height:17px;transform:translateY(-50%);color:#8a98a8;pointer-events:none}
        .services-search input{padding-left:38px}
        .services-filter{width:auto;min-width:175px}
        .services-table-wrap{overflow-x:auto;border:1px solid #edf0f4;border-radius:9px}
        .services-table{min-width:820px}
        .services-table th{white-space:nowrap;background:#fbfcfd}
        .services-table td{padding-top:14px;padding-bottom:14px}
        .services-table tbody tr.service-main-row{transition:background .16s ease}
        .services-table tbody tr.service-main-row:hover{background:#fafbfd}
        .service-identity{display:flex;align-items:center;gap:11px;min-width:180px}
        .service-icon{width:38px;height:38px;display:grid;place-items:center;flex:none;border-radius:11px;background:#f6f1e7;color:#a57d36}
        .service-icon svg{width:19px;height:19px}
        .service-name{display:block;color:#20344a;font-size:12px;font-weight:700}
        .service-meta{display:block;margin-top:3px;color:#8a96a4;font-size:10px}
        .service-description{max-width:330px;color:#718194;line-height:1.55}
        .service-price{color:#142D4E;font-weight:750;white-space:nowrap}
        .service-use-badge{display:inline-flex;align-items:center;gap:6px;border-radius:99px;padding:5px 9px;font-size:10px;font-weight:700;white-space:nowrap}
        .service-use-badge:before{content:"";width:5px;height:5px;border-radius:50%;background:currentColor}
        .service-use-badge.in-use{background:#eaf5f2;color:#13816f}
        .service-use-badge.unused{background:#edf2f7;color:#66788c}
        .service-actions{display:flex;align-items:center;gap:6px;min-width:135px}
        .service-actions form{margin:0}
        .service-actions .button{white-space:nowrap}
        .service-edit-row[hidden],.services-filter-empty[hidden]{display:none}
        .service-edit-row td{padding:0 12px 14px;border-bottom:1px solid #edf0f4;background:#fafbfd}
        .service-edit-card{padding:17px;border:1px solid #e8edf2;border-radius:10px;background:#fff;box-shadow:0 3px 12px rgba(20,45,78,.04)}
        .service-edit-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}
        .service-edit-heading strong{color:#20344a;font-size:12px}
        .service-edit-form{grid-template-columns:repeat(2,minmax(0,1fr));align-items:end}
        .service-edit-form .field label{font-size:11px}
        .service-edit-form .field.full{grid-column:1/-1}
        .service-edit-actions{grid-column:1/-1;display:flex;align-items:center;gap:8px;margin-top:2px}
        .service-edit-cancel{border:0;background:transparent;color:#687b8f;font-size:11px;font-weight:650;padding:8px 10px;cursor:pointer}
        .service-edit-cancel:hover{color:#142D4E}
        .services-page .services-filter-empty td{text-align:center;padding:30px;color:#788780}
        .service-delete-dialog{width:min(440px,calc(100% - 32px));max-width:440px;padding:0;border:1px solid #e6eaf0;border-radius:15px;background:#fff;color:#20344a;box-shadow:0 24px 70px rgba(20,45,78,.25)}
        .service-delete-dialog::backdrop{background:rgba(16,31,49,.48);backdrop-filter:blur(2px)}
        .service-delete-content{padding:25px}
        .service-delete-icon{width:42px;height:42px;display:grid;place-items:center;margin-bottom:15px;border-radius:12px;background:#fff0ed;color:#b45e4e}
        .service-delete-icon svg{width:20px;height:20px}
        .service-delete-dialog h2{margin-bottom:8px}
        .service-delete-dialog p{margin:0;color:#718194;font-size:13px;line-height:1.65}
        .service-delete-name{color:#142D4E;font-weight:700}
        .service-delete-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:22px}
        .service-delete-confirm{background:#b45e4e}
        .service-delete-confirm:hover{background:#984b3e}
        @media(max-width:700px){
            .services-heading{align-items:flex-start;flex-direction:column}
            .services-heading .create-service-button{width:100%}
            .services-tools{align-items:stretch;flex-direction:column}
            .services-search{flex:auto}
            .services-filter{width:100%}
        }
        @media(max-width:540px){
            .services-heading-copy{align-items:flex-start}
            .services-heading-mark{width:36px;height:36px}
            .services-heading-copy h1{font-size:26px}
            .services-page .service-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
            .services-page .service-stats .card{padding:14px 13px}
            .services-page .service-stats .card-value{font-size:26px}
            .service-edit-heading{align-items:flex-start}
            .service-delete-content{padding:20px}
            .service-delete-actions{flex-direction:column-reverse}
            .service-delete-actions .button{width:100%}
        }
    </style>
    <div class="services-page">
        <div class="services-heading">
            <div class="services-heading-copy">
                <span class="services-heading-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 20h16M6 20V9l6-5 6 5v11M9 12h.01M15 12h.01M9 16h.01M15 16h.01M10 20v-3h4v3"/></svg>
                </span>
                <div>
                    <h1>Hotel services</h1>
                    <p class="subtitle">Thoughtful extras that make every stay more memorable.</p>
                </div>
            </div>
            <a class="button create-service-button" href="#add-service">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Add service
            </a>
        </div>

        <section class="cards service-stats" aria-label="Service catalogue statistics">
            <div class="card">
                <div class="card-top"><div class="card-label">Service options</div><span class="card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 20h16M6 20V9l6-5 6 5v11M9 12h.01M15 12h.01M9 16h.01M15 16h.01M10 20v-3h4v3"/></svg></span></div>
                <div class="card-value">{{ $serviceCount }}</div><div class="card-detail">Available in the hotel catalogue</div>
            </div>
            <div class="card">
                <div class="card-top"><div class="card-label">In guest reservations</div><span class="card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h3M8 16h6"/></svg></span></div>
                <div class="card-value">{{ $servicesInUse }}</div><div class="card-detail">Options with reservation history</div>
            </div>
            <div class="card">
                <div class="card-top"><div class="card-label">Service bookings</div><span class="card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 20V8l7-4 7 4v12M8 11h8M8 14h8M8 17h5"/></svg></span></div>
                <div class="card-value">{{ $serviceBookings }}</div><div class="card-detail">Service-to-reservation links</div>
            </div>
            <div class="card">
                <div class="card-top"><div class="card-label">Average listed price</div><span class="card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3v18M17 7.5c0-1.4-1.8-2.5-4-2.5s-4 1.1-4 2.5 1.8 2.5 4 2.5 4 1.1 4 2.5-1.8 2.5-4 2.5-4-1.1-4-2.5"/></svg></span></div>
                <div class="card-value" style="font-size:22px">ETB {{ number_format((float) $averagePrice, 2) }}</div><div class="card-detail">Current catalogue pricing</div>
            </div>
        </section>

        <section class="panel service-create-panel" id="add-service">
            <div class="panel-head">
                <div><span class="panel-kicker">Enhance a stay</span><h2>Add a service</h2></div>
                <span class="muted small">Introduce an optional guest experience</span>
            </div>
            <form method="POST" action="{{ route('services.store') }}" class="form-grid">
                @csrf
                <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" maxlength="100" required></div>
                <div class="field"><label for="price">Price (ETB)</label><input id="price" type="number" name="price" value="{{ old('price') }}" min="0" max="99999999.99" step="0.01" required></div>
                <div class="field full"><label for="description">Description</label><textarea id="description" name="description" maxlength="2000">{{ old('description') }}</textarea></div>
                <div class="field full"><button class="button add-service-submit" type="submit">Add service to catalogue</button></div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div><span class="panel-kicker">A considered collection</span><h2>Service directory</h2></div>
                <span class="muted small"><span id="service-result-count" aria-live="polite">{{ $serviceCount }}</span> services</span>
            </div>
            @if ($services->isEmpty())
                <div class="empty">No services have been added. Create a service to begin building your guest experience.</div>
            @else
                <div class="services-tools" role="search" aria-label="Search and filter services">
                    <label class="services-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                        <input id="service-search" type="search" placeholder="Search service name, description or price…" aria-label="Search services">
                    </label>
                    <select id="service-usage-filter" class="services-filter" aria-label="Filter by reservation usage">
                        <option value="">All services</option>
                        <option value="in-use">Used in reservations</option>
                        <option value="unused">Not yet reserved</option>
                    </select>
                </div>
                <div class="services-table-wrap">
                    <table class="services-table">
                        <thead><tr><th>Service</th><th>Description</th><th>Price</th><th>Reservations</th><th>Actions</th></tr></thead>
                        <tbody>
                        @foreach ($services as $service)
                            @php($usageStatus = $service->reservations_count > 0 ? 'in-use' : 'unused')
                            <tr class="service-main-row" data-service-row data-usage="{{ $usageStatus }}" data-edit-row="service-edit-{{ $service->id }}" data-search="{{ strtolower($service->name . ' ' . ($service->description ?? '') . ' ' . number_format((float) $service->price, 2, '.', '') . ' ' . $service->reservations_count) }}">
                                <td>
                                    <div class="service-identity">
                                        <span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 20h16M6 20V9l6-5 6 5v11M9 12h.01M15 12h.01M9 16h.01M15 16h.01M10 20v-3h4v3"/></svg></span>
                                        <span><strong class="service-name">{{ $service->name }}</strong><span class="service-meta">Hotel service</span></span>
                                    </div>
                                </td>
                                <td><span class="service-description">{{ $service->description ?: 'No description provided.' }}</span></td>
                                <td><span class="service-price">ETB {{ number_format((float) $service->price, 2) }}</span></td>
                                <td><span class="service-use-badge {{ $usageStatus }}">{{ $usageStatus === 'in-use' ? $service->reservations_count . ' reservations' : 'Not reserved' }}</span></td>
                                <td>
                                    <div class="service-actions">
                                        <button class="button secondary small-button" type="button" data-toggle-service-edit="service-edit-{{ $service->id }}" aria-controls="service-edit-{{ $service->id }}" aria-expanded="false">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true" style="width:13px;height:13px"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>
                                            Edit
                                        </button>
                                        @if ($service->reservations_count === 0)
                                            <form method="POST" action="{{ route('services.destroy', $service) }}" data-service-delete-form data-service-name="{{ $service->name }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button secondary small-button" type="submit">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            <tr class="service-edit-row" id="service-edit-{{ $service->id }}" data-service-edit-row hidden>
                                <td colspan="5">
                                    <div class="service-edit-card">
                                        <div class="service-edit-heading">
                                            <strong>Edit {{ $service->name }}</strong>
                                            <span class="muted small">Catalog changes do not alter prices already recorded on reservations.</span>
                                        </div>
                                        <form method="POST" action="{{ route('services.update', $service) }}" class="form-grid service-edit-form">
                                            @csrf
                                            @method('PUT')
                                            <div class="field"><label for="name_{{ $service->id }}">Name</label><input id="name_{{ $service->id }}" name="name" value="{{ $service->name }}" maxlength="100" required></div>
                                            <div class="field"><label for="price_{{ $service->id }}">Price (ETB)</label><input id="price_{{ $service->id }}" type="number" name="price" value="{{ number_format((float) $service->price, 2, '.', '') }}" min="0" max="99999999.99" step="0.01" required></div>
                                            <div class="field full"><label for="description_{{ $service->id }}">Description</label><textarea id="description_{{ $service->id }}" name="description" maxlength="2000">{{ $service->description }}</textarea></div>
                                            <div class="service-edit-actions">
                                                <button class="button small-button" type="submit">Save changes</button>
                                                <button class="service-edit-cancel" type="button" data-close-service-edit="service-edit-{{ $service->id }}">Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="services-filter-empty" hidden><td colspan="5">No services match your search or filter. Try different criteria.</td></tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <dialog class="service-delete-dialog" id="service-delete-dialog" aria-labelledby="service-delete-title" aria-describedby="service-delete-description">
        <div class="service-delete-content">
            <span class="service-delete-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M10 11v6M14 11v6M5.5 7l1 13h11l1-13M9 7V4h6v3"/></svg></span>
            <h2 id="service-delete-title">Delete this service?</h2>
            <p id="service-delete-description">You’re about to remove <span class="service-delete-name" id="service-delete-name"></span> from the catalogue. This action cannot be undone.</p>
            <div class="service-delete-actions">
                <button class="button secondary small-button" type="button" data-cancel-service-delete>Keep service</button>
                <button class="button small-button service-delete-confirm" type="button" data-confirm-service-delete>Delete service</button>
            </div>
        </div>
    </dialog>

    <script>
        (() => {
            const search = document.getElementById('service-search');
            const usageFilter = document.getElementById('service-usage-filter');
            const resultCount = document.getElementById('service-result-count');
            const serviceRows = Array.from(document.querySelectorAll('[data-service-row]'));
            const emptyRow = document.querySelector('.services-filter-empty');

            if (search && usageFilter && resultCount) {
                const filterServices = () => {
                    const query = search.value.trim().toLocaleLowerCase();
                    const usage = usageFilter.value;
                    let visibleCount = 0;

                    serviceRows.forEach((row) => {
                        const matchesSearch = row.dataset.search.includes(query);
                        const matchesUsage = !usage || row.dataset.usage === usage;
                        const isVisible = matchesSearch && matchesUsage;
                        row.hidden = !isVisible;
                        if (!isVisible) {
                            const editRow = document.getElementById(row.dataset.editRow);
                            if (editRow) editRow.hidden = true;
                            const editButton = document.querySelector(`[data-toggle-service-edit="${row.dataset.editRow}"]`);
                            if (editButton) editButton.setAttribute('aria-expanded', 'false');
                        }
                        if (isVisible) visibleCount += 1;
                    });

                    resultCount.textContent = visibleCount;
                    if (emptyRow) emptyRow.hidden = visibleCount !== 0;
                };

                search.addEventListener('input', filterServices);
                usageFilter.addEventListener('change', filterServices);
            }

            document.querySelectorAll('[data-toggle-service-edit]').forEach((button) => {
                button.addEventListener('click', () => {
                    const editRow = document.getElementById(button.dataset.toggleServiceEdit);
                    if (!editRow) return;
                    editRow.hidden = !editRow.hidden;
                    button.setAttribute('aria-expanded', String(!editRow.hidden));
                });
            });

            document.querySelectorAll('[data-close-service-edit]').forEach((button) => {
                button.addEventListener('click', () => {
                    const editRow = document.getElementById(button.dataset.closeServiceEdit);
                    if (!editRow) return;
                    editRow.hidden = true;
                    const toggle = document.querySelector(`[data-toggle-service-edit="${button.dataset.closeServiceEdit}"]`);
                    if (toggle) toggle.setAttribute('aria-expanded', 'false');
                });
            });

            const deleteDialog = document.getElementById('service-delete-dialog');
            const deleteName = document.getElementById('service-delete-name');
            const confirmDelete = document.querySelector('[data-confirm-service-delete]');
            let pendingDeleteForm = null;

            document.querySelectorAll('[data-service-delete-form]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form.dataset.confirmed === 'true') {
                        delete form.dataset.confirmed;
                        return;
                    }

                    event.preventDefault();
                    pendingDeleteForm = form;
                    if (deleteName) deleteName.textContent = form.dataset.serviceName;
                    if (deleteDialog && typeof deleteDialog.showModal === 'function') deleteDialog.showModal();
                    else if (window.confirm(`Delete ${form.dataset.serviceName}?`)) {
                        form.dataset.confirmed = 'true';
                        form.requestSubmit();
                    }
                });
            });

            if (deleteDialog && confirmDelete) {
                confirmDelete.addEventListener('click', () => {
                    if (!pendingDeleteForm) return;
                    const form = pendingDeleteForm;
                    pendingDeleteForm = null;
                    deleteDialog.close();
                    form.dataset.confirmed = 'true';
                    form.requestSubmit();
                });

                deleteDialog.querySelector('[data-cancel-service-delete]').addEventListener('click', () => deleteDialog.close());
                deleteDialog.addEventListener('close', () => {
                    pendingDeleteForm = null;
                });
            }
        })();
    </script>
@endsection
