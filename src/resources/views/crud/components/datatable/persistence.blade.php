// Storage can be unavailable (privacy settings) or full. The table must still work.
function tableStorage(key, value, storage = 'localStorage') {
    try {
        if (value === undefined) return window[storage].getItem(key);
        if (value === null) window[storage].removeItem(key);
        else window[storage].setItem(key, value);
        return true;
    } catch {
        return null;
    }
}

function readTableObject(key) {
    const raw = tableStorage(key);
    if (raw === null) return null;
    try {
        const data = JSON.parse(raw);
        if (data && typeof data === 'object' && !Array.isArray(data)) return data;
    } catch {
        // Drop just the unreadable entry.
    }
    tableStorage(key, null);
    return null;
}

function createTablePersistence(table, config) {
    // Match DataTables' own state key, including the page path for embedded tables.
    const stateKey = `DataTables_${table.id}_${location.pathname}`;
    const legacyKey = `DataTables_${table.id}_/${config.urlStart}`;
    const urlKey = config.persistentTableSlug + '_list_url';
    const pendingKey = stateKey + '_restoring';
    const duration = config.persistentTableDuration ? config.persistentTableDuration * 60 : 0;
    const headers = Array.from(table.querySelectorAll(':scope > thead > tr > th'));
    const names = headers.map(th => th.dataset.columnName ?? null);
    const filters = Array.from(document.querySelectorAll('.navbar-filters'))
        .filter(nav => (nav.dataset.componentId || 'crudTable') === table.id)
        .flatMap(nav => Array.from(nav.querySelectorAll('li[filter-name]')))
        .flatMap(filter => [filter.getAttribute('filter-name'), filter.dataset.displayFilterAttributeName])
        .filter(Boolean);

    function expired(time) {
        return duration > 0 && (!Number.isFinite(time) || time + duration * 1000 <= Date.now());
    }

    function clearUrl() {
        tableStorage(urlKey, null);
        tableStorage(urlKey + '_time', null);
    }

    function reset() {
        if (config.modifiesUrl) clearUrl();
        tableStorage(pendingKey, null, 'sessionStorage');
        tableStorage(stateKey, null);
        if (config.modifiesUrl) {
            tableStorage(legacyKey, null);
            tableStorage(legacyKey + '_pageLength', null);
        }
    }

    function loadState() {
        const data = readTableObject(stateKey);
        if (!data) return null;

        const validSearch = search => search === undefined || typeof search?.search === 'string';
        if (!Number.isFinite(data.time) || data.time <= 0 || expired(data.time)
            || !Array.isArray(data.columns) || data.columns.length !== names.length
            || (data.backpackColumns && JSON.stringify(data.backpackColumns) !== JSON.stringify(names))
            || !data.columns.every(col => typeof col?.visible === 'boolean' && validSearch(col.search))
            || !validSearch(data.search)) {
            tableStorage(stateKey, null);
            return null;
        }

        // DataTables maps these ids during the first draw, before hiding the spinner.
        if (!Array.isArray(data.childRows) || !data.childRows.every(id => typeof id === 'string')) {
            delete data.childRows;
        }

        const menu = config.pageLengthMenu;
        const lengths = Array.isArray(menu[0]) ? menu[0] : menu;
        const defaultChanged = data.length === data.backpackDefaultLength && data.length !== config.defaultPageLength;
        if (defaultChanged || !Number.isInteger(data.length) || !lengths.some(item => Number(item?.value ?? item) === data.length)) {
            data.length = config.defaultPageLength;
            data.start = 0;
        }
        if (!Number.isSafeInteger(data.start) || data.start < 0 || data.length === -1) data.start = 0;

        // DataTables can save a single [index, direction] or an array of pairs.
        const orders = Array.isArray(data.order) ? data.order : [];
        data.order = (Number.isInteger(orders[0]) ? [orders] : orders).filter(order =>
            Array.isArray(order) && Number.isInteger(order[0]) && headers[order[0]]
            && headers[order[0]].dataset.orderable !== 'false' && ['asc', 'desc'].includes(order[1])
        ).map(([index, direction]) => [index, direction]);
        return data;
    }

    const state = config.persistentTable ? loadState() : null;

    function restoreUrl() {
        if (!config.modifiesUrl) return false;
        const current = new URL(location.href);
        const pending = tableStorage(pendingKey, undefined, 'sessionStorage');
        tableStorage(pendingKey, null, 'sessionStorage');

        // Explicit links win. Only recover a validation failure on our own first request.
        if (current.search) {
            if (pending === current.href) {
                $(table).one('xhr.dt', function (event, settings, json, xhr) {
                    if (xhr?.status !== 422 || !xhr.responseJSON?.errors) return;
                    const invalid = Object.keys(xhr.responseJSON.errors).filter(name =>
                        filters.includes(name) && current.searchParams.has(name)
                    );
                    if (!invalid.length) return;

                    // Retain unrelated query parameters. No pending marker on the retry.
                    clearUrl();
                    invalid.forEach(name => current.searchParams.delete(name));
                    current.searchParams.delete('persistent-table');
                    // If storage became read-only, the clean page must still skip restoration.
                    if (!current.search) tableStorage(pendingKey, 'retry', 'sessionStorage');
                    location.replace(current.href);
                    return true;
                });
            }
            return false;
        }

        const saved = tableStorage(urlKey);
        if (!saved) return false;
        let url;
        try {
            url = new URL(saved);
        } catch {
            clearUrl();
            return false;
        }

        // If a server redirect stripped the query, do not restore the same URL again.
        if (pending || url.origin !== current.origin || url.pathname !== current.pathname
            || url.username || url.password || expired(Number(tableStorage(urlKey + '_time')))) {
            clearUrl();
            return false;
        }

        // Only remove parameters known to have been filters, never arbitrary application keys.
        if (Array.isArray(state?.backpackFilters)) {
            for (const name of state.backpackFilters) {
                if (typeof name === 'string' && !filters.includes(name)) url.searchParams.delete(name);
            }
        }
        url.searchParams.delete('persistent-table');
        if (!url.search) return false;
        url.searchParams.set('persistent-table', 'true');
        if (!tableStorage(pendingKey, url.href, 'sessionStorage')) return false;
        location.replace(url.href);
        return true;
    }

    return {
        reset, restoreUrl, state,
        options: {
            stateSave: true,
            stateDuration: duration,
            stateLoadCallback: () => state,
            stateSaveParams(settings, data) {
                data.backpackColumns = names;
                data.backpackFilters = filters;
                data.backpackDefaultLength = config.defaultPageLength;
                if (config.modifiesUrl) tableStorage(urlKey + '_time', data.time);
            },
        },
    };
}
