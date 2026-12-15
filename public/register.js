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

function card(record) {
    const row = document.createElement('article')
    row.className = 'row'
    const summary = document.createElement('div')
    summary.append(element('strong', record.name), document.createElement('br'),
        record.email ?? record.difficulty)
    const details = element('a', 'Details')
    details.href = '/' + list + '/' + record.id
    const edit = element('a', 'Edit')
    edit.href = details.href + '/edit'
    row.append(summary, details, edit)
    return row
}

function pageLink(title, number, disabled) {
    const button = element('button', title)
    button.disabled = disabled
    button.onclick = () => loadPage(number)
    return button
}

async function loadPage(page) {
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
        results.replaceChildren(...rows.map(card))
        statusLine.textContent = rows.length ? '' : 'No matching records.'
        if (pages) {
            const current = data.current_page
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
