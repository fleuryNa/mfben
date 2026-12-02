'use strict';

for (const table of document.querySelectorAll('[data-admin-table]')) {
  if (typeof DataTable !== 'function') continue;

  const url = new URL(window.location.href);
  url.searchParams.delete('page');
  const initialSearch = url.searchParams.get('q') ?? '';
  url.searchParams.delete('q');

  const error = document.createElement('p');
  error.className = 'alert alert-danger';
  error.hidden = true;
  error.setAttribute('data-admin-table-error', '');
  error.setAttribute('role', 'alert');
  error.textContent = 'Impossible de charger la liste. Actualisez la page ou reconnectez-vous.';
  table.before(error);
  const fallback = table.closest('.card').querySelectorAll('[data-table-fallback]');

  new DataTable(table, {
    serverSide: true,
    processing: true,
    order: [],
    orderMulti: false,
    scrollX: false,
    columnDefs: [...table.querySelectorAll('th')].flatMap((header, index) => (
      header.hasAttribute('data-no-sort') ? [{ targets: index, orderable: false }] : []
    )),
    search: { search: initialSearch },
    searchDelay: 350,
    pageLength: 25,
    lengthMenu: [10, 25, 50, 100],
    language: {
      search: 'Rechercher',
      lengthMenu: 'Afficher _MENU_ lignes',
      info: '_START_ à _END_ sur _TOTAL_ résultats',
      infoEmpty: 'Aucun résultat',
      infoFiltered: '(filtrés sur _MAX_)',
      zeroRecords: 'Aucun résultat trouvé',
      emptyTable: 'Aucune donnée à afficher',
      processing: 'Chargement…',
      paginate: { first: 'Première', last: 'Dernière', next: 'Suivante', previous: 'Précédente' }
    },
    async ajax(parameters, callback) {
      try {
        const query = new URL(url);
        const params = new URLSearchParams(jQuery.param(parameters));
        for (const [key, value] of params) query.searchParams.set(key, value);
        const response = await fetch(query, { headers: { Accept: 'application/json' } });
        if (!response.ok || !response.headers.get('Content-Type')?.includes('application/json')) {
          throw new Error('Format de réponse inattendu');
        }
        const result = await response.json();
        const rows = document.createElement('tbody');
        rows.innerHTML = result.html;
        result.data = Array.from(rows.rows, row => Array.from(row.cells, cell => cell.innerHTML));
        error.hidden = true;
        for (const element of fallback) element.hidden = true;
        callback(result);
      } catch {
        error.hidden = false;
        for (const element of fallback) element.hidden = false;
        callback({ draw: parameters.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
      }
    }
  });
}

const modalElement = document.getElementById('crud-modal');
if (modalElement && typeof bootstrap !== 'undefined') {
  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
  const title = modalElement.querySelector('.modal-title');
  const body = modalElement.querySelector('.modal-body');
  let activeRequest;
  let returnFocus;
  let directReturn;

  function showForm(content, trigger) {
    const heading = content.querySelector('h1');
    title.textContent = heading?.textContent.trim() || 'Formulaire';
    heading?.remove();
    body.replaceChildren(...content.childNodes);
    modal.show(trigger);
  }

  document.addEventListener('click', async event => {
    const link = event.target.closest('a[data-crud-modal]');
    if (event.defaultPrevented || !link || event.button !== 0 ||
        event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

    event.preventDefault();
    activeRequest?.abort();
    const request = new AbortController();
    activeRequest = request;
    returnFocus = link.closest('.dropdown')?.querySelector('[data-bs-toggle="dropdown"]') ?? link;
    title.textContent = link.textContent.trim();
    body.textContent = 'Chargement…';
    modal.show(link);

    try {
      const response = await fetch(link.href, { signal: request.signal });
      if (!response.ok) throw new Error('Formulaire indisponible');
      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      const content = page.querySelector('[data-crud-content]');
      if (!content) {
        window.location.assign(response.url);
        return;
      }
      showForm(content, link);
    } catch (error) {
      if (error.name !== 'AbortError') {
        const fallback = document.createElement('a');
        fallback.href = link.href;
        fallback.textContent = 'Ouvrir le formulaire dans une nouvelle page';
        body.replaceChildren(fallback);
      }
    }
  });

  document.addEventListener('submit', event => {
    const form = event.target.closest('form[data-crud-delete]');
    if (!form) return;

    event.preventDefault();
    returnFocus = form.closest('.dropdown')?.querySelector('[data-bs-toggle="dropdown"]');
    title.textContent = 'Confirmer la suppression';
    const message = document.createElement('p');
    message.textContent = form.dataset.crudDelete;

    const confirm = document.createElement('button');
    confirm.type = 'button';
    confirm.className = 'btn btn-danger';
    confirm.textContent = 'Supprimer';
    confirm.addEventListener('click', () => HTMLFormElement.prototype.submit.call(form), { once: true });

    const cancel = document.createElement('button');
    cancel.type = 'button';
    cancel.className = 'btn btn-outline-secondary me-2';
    cancel.dataset.bsDismiss = 'modal';
    cancel.textContent = 'Annuler';
    body.replaceChildren(message, cancel, confirm);
    modal.show();
  });

  body.addEventListener('click', event => {
    if (!directReturn && event.target.closest('[data-crud-cancel]')) {
      event.preventDefault();
      modal.hide();
    }
  });

  modalElement.addEventListener('hidden.bs.modal', () => {
    activeRequest?.abort();
    if (directReturn) {
      window.location.assign(directReturn);
      return;
    }
    body.replaceChildren();
    returnFocus?.focus();
  });

  const directForm = document.querySelector('main [data-crud-content]');
  if (directForm) {
    directReturn = directForm.querySelector('[data-crud-cancel]')?.href;
    showForm(directForm);
  }
}
