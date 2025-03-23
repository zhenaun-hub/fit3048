let typingTimer;
const typingInterval = 500; // 0.5 second delay after typing

// ✅ Function to setup auto-submit on typing
function setupAutoSubmit(inputId, formId) {
    const searchInput = document.getElementById(inputId);

    if (searchInput) {
        // Trigger form submission after delay when user stops typing
        searchInput.addEventListener('keyup', () => {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                document.getElementById(formId).submit(); // Submit form
            }, typingInterval);
        });

        // Reset the timer if user keeps typing
        searchInput.addEventListener('keydown', () => {
            clearTimeout(typingTimer);
        });
    }
}
