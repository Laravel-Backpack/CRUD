// From the CRUD root with Chrome installed:
// npm install --prefix vendor/table-browser --no-save playwright-core jquery@3.7.1 datatables.net@2.1.8
// node --test tests/Browser/persistent-table.test.cjs
const { test, before, after } = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { createRequire } = require('node:module');
const { resolve } = require('node:path');
const deps = createRequire(resolve('vendor/table-browser/package.json'));
const { chromium } = deps('playwright-core');
const view = name => readFileSync(`src/resources/views/crud/components/datatable/${name}.blade.php`, 'utf8');
const logic = view('datatable_logic').split('<script>')[1].split('</script>')[0]
    .replace("@include('crud::components.datatable.persistence')", () => view('persistence'))
    .replace('@json($backpack_alerts)', '{}');
const scripts = ['jquery', 'datatables.net'].map(name => readFileSync(deps.resolve(name), 'utf8'));
const base = 'https://example.test/admin/users';
const key = 'DataTables_crudTable_/admin/users';
const urlKey = 'admin-users_list_url';
const state = changes => JSON.stringify({
    time: Date.now(), start: 0, length: 10, order: [], search: { search: 'Ada' },
    columns: [{ visible: true }, { visible: true }], ...changes,
});
let browser;
before(async () => { browser = await chromium.launch({ channel: 'chrome' }); });
after(async () => { await browser?.close(); });

async function list(t, storage, { duration = '', query = '', status = 200, strip = false, blocked = false, embedded = false, emptyPage = false, disabled = false, repeatError = false } = {}) {
    const page = await browser.newPage();
    t.after(() => page.close());
    const errors = [], requests = [], pages = [];
    page.on('pageerror', error => errors.push(error.message));
    await page.route('**/*', route => {
        const request = route.request();
        const url = new URL(request.url());
        if (request.method() === 'POST') {
            requests.push({ url, data: new URLSearchParams(request.postData()) });
            const code = repeatError || requests.length === 1 ? status : 200;
            return route.fulfill({ status: code, json: code === 200
                ? { draw: Number(requests.at(-1).data.get('draw')), recordsTotal: 1, recordsFiltered: 1, data: emptyPage && requests.length === 1 ? [] : [['Ada', 'editor']] }
                : { errors: { role: ['Invalid role'] } } });
        }
        if (!request.isNavigationRequest()) return route.abort();
        pages.push(url);
        if (pages.length > 4) return route.abort();
        if (strip && url.search) return route.fulfill({ status: 302, headers: { Location: base } });
        return route.fulfill({ contentType: 'text/html', body: `
            <nav class="navbar-filters"><li filter-name="role"></li></nav>
            <div id="datatable_info_stack_crudTable"></div>
            <table id="crudTable" class="crud-table" data-url-start="${base}" data-modifies-url="${!embedded}"
                data-persistent-table="${!disabled}" data-persistent-table-slug="admin-users"
                data-persistent-table-duration="${duration}" data-use-fixed-header="false">
                <thead><tr><th data-column-name="name">Name</th><th data-column-name="role">Role</th></tr></thead>
            </table>
            <script>window.Noty = class { show() { document.body.dataset.error = 'true'; } };
                ${pages.length === 1 ? 'Object.assign(localStorage,' + JSON.stringify(storage) + ');' : ''}
                ${blocked ? "Object.defineProperty(window, 'localStorage', { get() { throw new Error('denied'); } });" : ''}
            </script>
            ${scripts.map(code => '<script>' + code + '</script>').join('')}
            <script>${logic}</script>` });
    });
    await page.goto(base + query, { waitUntil: 'commit' });
    try {
        await page.locator('tbody td:text-is("Ada"), body[data-error]').first().waitFor({ timeout: 5000 });
    } catch (error) {
        throw new Error(JSON.stringify({ errors, pages, requests: requests.length }), { cause: error });
    }
    await page.locator('#crudTable_processing').waitFor({ state: 'hidden', timeout: 3000 });
    assert.deepEqual(errors, []);
    return { page, requests, pages };
}

test('forever restores old filters and search once and removes only known obsolete filters', async t => {
    const time = Date.now() - 86400000;
    const { requests, pages } = await list(t, {
        [urlKey]: base + '?role=editor&removed=1&custom=42', [urlKey + '_time']: time,
        [key]: state({ time, backpackFilters: ['role', 'removed'] }),
    });
    assert.equal(pages.length, 2);
    assert.equal(requests.length, 1);
    assert.equal(requests[0].url.searchParams.get('role'), 'editor');
    assert.equal(requests[0].url.searchParams.get('custom'), '42');
    assert.equal(requests[0].url.searchParams.has('removed'), false);
    assert.equal(requests[0].data.get('search[value]'), 'Ada');
});

test('bad page size and order are repaired without losing search', async t => {
    const { requests: [request] } = await list(t, { [key]: state({ length: 75, start: 150, order: [[9, 'asc'], null] }) });
    assert.equal(request.data.get('length'), '10');
    assert.equal(request.data.get('start'), '0');
    assert.equal(request.data.has('order[0][column]'), false);
    assert.equal(request.data.get('search[value]'), 'Ada');
});

test('expiry applies to filters and state', async t => {
    const time = Date.now() - 120000;
    const { requests: [request], pages } = await list(t, {
        [key]: state({ time }), [urlKey]: base + '?role=old', [urlKey + '_time']: time,
    }, { duration: 1 });
    assert.equal(pages.length, 1);
    assert.equal(request.data.get('search[value]'), '');
});

test('a stripped query cannot cause repeated redirects', async t => {
    const { pages } = await list(t, { [urlKey]: base + '?role=old' }, { strip: true });
    assert.equal(pages.length, 3);
});

test('rejected restored filter retries once, retaining unrelated parameters', async t => {
    const { requests } = await list(t, { [urlKey]: base + '?role=old&custom=1' }, { status: 422 });
    assert.equal(requests.length, 2);
    assert.equal(requests[1].url.search, '?custom=1');
});

test('server errors show feedback and keep saved filters', async t => {
    const { page, requests } = await list(t, { [urlKey]: base + '?role=old' }, { status: 500 });
    assert.equal(requests.length, 1);
    assert.equal(await page.evaluate(k => localStorage.getItem(k), urlKey), base + '?role=old');
});

test('reset preserves another CRUD with the same table id', async t => {
    const other = 'DataTables_crudTable_/admin/posts';
    const { page } = await list(t, { [other]: 'untouched', [key]: '{', backpack_alerts: '{' });
    await page.locator('#crudTable_reset_button').evaluate(button => {
        button.addEventListener('click', e => e.preventDefault());
        button.click();
    });
    assert.equal(await page.evaluate(k => localStorage.getItem(k), other), 'untouched');
    assert.equal(await page.evaluate(k => localStorage.getItem(k), key), null);
});

test('unavailable storage still renders a usable table', async t => {
    await list(t, {}, { blocked: true });
});

test('an empty saved page returns to page one without losing search', async t => {
    const { requests } = await list(t, { [key]: state({ start: 30 }) }, { emptyPage: true });
    assert.deepEqual(requests.map(r => r.data.get('start')), ['30', '0']);
    assert.equal(requests[1].data.get('search[value]'), 'Ada');
});

test('column changes invalidate position-based preferences', async t => {
    const { requests: [request] } = await list(t, {
        [key]: state({ backpackColumns: ['role', 'name'], order: [[0, 'desc']] }),
    });
    assert.equal(request.data.has('order[0][column]'), false);
    assert.equal(request.data.get('search[value]'), '');
});

test('an explicit link wins and a validation error on it is not retried', async t => {
    const { requests } = await list(t, { [urlKey]: base + '?role=old' }, { query: '?role=new', status: 422 });
    assert.equal(requests.length, 1);
    assert.equal(requests[0].url.search, '?role=new');
});

test('recovery cannot retry a second validation failure', async t => {
    const { requests, pages } = await list(t, { [urlKey]: base + '?role=old' }, { status: 422, repeatError: true });
    assert.equal(pages.length, 3);
    assert.equal(requests.length, 2);
});

test('embedded tables do not consume the standalone list URL', async t => {
    const saved = base + '?role=editor';
    const { page, pages } = await list(t, { [urlKey]: saved }, { embedded: true });
    assert.equal(pages.length, 1);
    assert.equal(await page.evaluate(k => localStorage.getItem(k), urlKey), saved);
});

test('persistence off ignores previously saved state', async t => {
    const { requests: [request], pages } = await list(t, {
        [urlKey]: base + '?role=editor', [key]: state({}),
    }, { disabled: true });
    assert.equal(pages.length, 1);
    assert.equal(request.data.get('search[value]'), '');
});

for (const url of ['https://other.test/admin/users?role=editor', base + '#tab?role=editor', 'not a URL']) {
    test('ignores invalid restore target ' + url, async t => {
        const { pages } = await list(t, { [urlKey]: url });
        assert.equal(pages.length, 1);
    });
}

test('real DataTables state survives a reload with search, ordering and page length', async t => {
    const { page, requests } = await list(t, {});
    await page.evaluate(() => {
        const table = window.crud.table;
        table.search('Ada').order([1, 'desc']).page.len(25);
        table.state.save();
    });
    await page.reload();
    await page.locator('tbody td:text-is("Ada")').first().waitFor({ timeout: 5000 });
    const data = requests.at(-1).data;
    assert.equal(data.get('search[value]'), 'Ada');
    assert.equal(data.get('length'), '25');
    assert.equal(data.get('order[0][column]'), '1');
    assert.equal(data.get('order[0][dir]'), 'desc');
});

test('corrupt detail row state cannot break the initial draw', async t => {
    const { requests } = await list(t, { [key]: state({ childRows: { invalid: true } }) });
    assert.equal(requests.length, 1);
});
