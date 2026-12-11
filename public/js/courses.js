const searchInput = document.getElementById('course-search');
const courseResults = document.getElementById('course-results');
const searchButton = document.getElementById('search-button');

if (searchInput) {
let debounceTimer;
let controller;
async function searchCourses() {

    if (controller) {
        controller.abort(); 
    }

    controller = new AbortController();

    const searchTerm = searchInput.value;
     try {
        const response = await fetch(`/courses/search?search=${encodeURIComponent(searchTerm)}`, {
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error('Something went wrong');
        }

        const data = await response.json();

        courseResults.innerHTML = data.html;

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }
            console.error(error);
        }
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => {searchCourses()}, 300);

    });

    if (searchButton) {
        searchButton.addEventListener('click', searchCourses);
    }

} 

