const input = document.querySelector('#filter')
const pages = document.querySelector('#pages')
const results = document.querySelector('#results')
const statusLine = document.querySelector('#message')
const list = results.dataset.list
let pending
let timer

function element(tag, text) {
    const node = document.createElement(tag)
    node.textContent = text
    return node
}

function recordRow(record) {
    const row = document.createElement('tr')
    row.dataset.id = record.id
    const title = element('th', record.name)
    title.scope = 'row'
    const cell = document.createElement('td')
    const actions = document.createElement('div')
    actions.className = 'actions'
    const details = element('a', 'Details')
    details.href = '/' + list + '/' + record.id
    const edit = element('a', 'Edit')
    edit.href = details.href + '/edit'
    const remove = element('button', 'Delete')
    remove.className = 'danger'
    remove.dataset.delete = record.id
    actions.append(details, edit, remove)
    cell.append(actions)
    row.append(title, element('td', record.email ?? record.difficulty),
        element('td', record.phone ?? record.duration), cell)
    return row
}

function pageLink(title, number, disabled) {
    const button = element('button', title)
    button.disabled = disabled
    button.onclick = () => loadPage(number)
    return button
}

async function loadPage(page, notice = '') {
    pending?.abort()
    const request = new AbortController()
    pending = request
    const url = new URL(input.dataset.endpoint, window.location.origin)
    url.searchParams.set('search', input.value)
    url.searchParams.set('page', page)
    statusLine.textContent = 'Loading…'
    try {
        const response = await fetch(url, {
            signal: request.signal,
            headers: {Accept: 'application/json'}
        })
        if (response.status === 401) {
            window.location.assign('/login')
            return
        }
        if (!response.ok) throw new Error('Search failed')
        const data = await response.json()
        if (request.signal.aborted) return
        const rows = pages ? data.students : data
        results.replaceChildren(...rows.map(recordRow))
        statusLine.textContent = notice || (rows.length ? '' : 'No matching records.')
        if (pages) {
            const current = data.current_page
            pages.dataset.page = current
            pages.replaceChildren(
                pageLink('Previous', current - 1, current <= 1),
                element('span', 'Page ' + current + ' of ' + data.last_page),
                pageLink('Next', current + 1, current >= data.last_page)
            )
        }
    } catch (error) {
        if (!request.signal.aborted) statusLine.textContent = 'Could not refresh. Try again.'
    }
}

input.addEventListener('input', () => {
    pending?.abort()
    clearTimeout(timer)
    timer = setTimeout(() => loadPage(1), 200)
})
pages?.addEventListener('click', event => {
    if (event.target.matches('a')) {
        event.preventDefault()
        loadPage(new URL(event.target.href).searchParams.get('page'))
    }
})
input.hidden = false
document.querySelector('label[for="filter"]').hidden = false

const modal = document.querySelector('#confirmation')
const ajax = {'X-Requested-With': 'XMLHttpRequest'}
results.querySelectorAll('[data-delete]').forEach(button => button.hidden = false)

results.addEventListener('click', async event => {
    const button = event.target.closest('[data-delete]')
    if (!button || modal.open) return
    modal.textContent = 'Loading confirmation…'
    modal.showModal()
    const request = new AbortController()
    modal.addEventListener('close', () => request.abort(), {once: true})
    try {
        const response = await fetch('/' + list + '/' + button.dataset.delete + '/delete', {
            headers: ajax,
            signal: request.signal
        })
        if (response.redirected) {
            window.location.assign('/login')
            return
        }
        if (!response.ok) throw new Error('Confirmation failed')
        const html = await response.text()
        if (request.signal.aborted) return
        modal.innerHTML = html
        modal.querySelector('[data-cancel]').focus()
    } catch (error) {
        if (request.signal.aborted) return
        modal.close()
        statusLine.textContent = 'Could not load the confirmation. Refresh the list and try again.'
    }
})

modal.addEventListener('click', event => {
    if (event.target.matches('[data-cancel]')) modal.close()
})

modal.addEventListener('cancel', event => {
    if (modal.querySelector('button:disabled')) event.preventDefault()
})

modal.addEventListener('submit', async event => {
    event.preventDefault()
    const form = event.target
    const submit = form.querySelector('[type="submit"]')
    if (submit.disabled) return
    form.querySelectorAll('button').forEach(button => button.disabled = true)
    submit.textContent = 'Deleting…'
    try {
        const response = await fetch(form.action, {
            method: 'DELETE',
            headers: {...ajax, Accept: 'application/json', 'X-CSRF-TOKEN': form.elements._token.value}
        })
        if (!response.ok) throw new Error('Deletion failed')
        const data = await response.json()
        modal.close()
        clearTimeout(timer)
        await loadPage(pages?.dataset.page ?? 1, data.message)
    } catch (error) {
        form.querySelector('[role="alert"]').textContent = 'Delete failed. Refresh and try again.'
        form.querySelectorAll('button').forEach(button => button.disabled = false)
        submit.textContent = 'Confirm delete'
    }
})
