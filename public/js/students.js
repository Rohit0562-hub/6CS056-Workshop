const studentSearchInput = document.getElementById('student-search');
const studentResults = document.getElementById('student-table-body');
const paginationContainer = document.getElementById('student-pagination');

if (studentSearchInput) {
let debounceTimer;
let controller;

async function loadStudents(page = 1) {
    if (controller) {
        controller.abort();
    }

    controller = new AbortController();

    const searchTerm = studentSearchInput.value;

    try {

        const response = await fetch(`/students/data?search=${encodeURIComponent(searchTerm)}&page=${page}`, {
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error('Something went wrong');
        }
        
        const data = await response.json();

        studentResults.innerHTML = data.html;
        renderPagination(data.pagination);
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        studentResults.innerHTML = '<tr><td colspan="6">Unable to load students. Please try again.</td></tr>';
        paginationContainer.innerHTML = '';
        console.error(error);
    }
}

function renderPagination(pagination) {
    paginationContainer.innerHTML = '';

    const previous = document.createElement('button');
    previous.className = 'btn pagination-button';
    previous.type = 'button';
    previous.textContent = 'Previous';
    previous.disabled = pagination.current_page <= 1;
    previous.addEventListener('click', () => loadStudents(pagination.current_page - 1));

    const current = document.createElement('span');
    current.className = 'pagination-current';
    current.textContent = ` Page ${pagination.current_page} of ${pagination.last_page} `;

    const next = document.createElement('button');
    next.className = 'btn pagination-button';
    next.type = 'button';
    next.textContent = 'Next';
    next.disabled = pagination.current_page >= pagination.last_page;
    next.addEventListener('click', () => loadStudents(pagination.current_page + 1));

    paginationContainer.append(previous, current, next);
}

studentSearchInput.addEventListener('input', function () {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => { loadStudents() }, 300);
});

loadStudents(1);
}
