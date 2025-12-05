// Function to display an alert message
function displayAlert(message, type = 'info', duration = 5000) {
    let alertContainer = document.getElementById('globalAlertContainer');

    // Create the container if it doesn't exist
    if (!alertContainer) {
        alertContainer = document.createElement('div');
        alertContainer.id = 'globalAlertContainer';
        alertContainer.className = 'alert-container';
        document.body.appendChild(alertContainer);
    }

    alertContainer.innerHTML = `
        <span>${message}</span>
        <button class="alert-close-btn">&times;</button>
    `;

    // Remove previous types and add the new one
    alertContainer.classList.remove('success', 'error');
    alertContainer.classList.add(type);

    // Show the alert
    alertContainer.classList.add('show');

    // Close button functionality
    alertContainer.querySelector('.alert-close-btn').onclick = function() {
        alertContainer.classList.remove('show');
        setTimeout(() => alertContainer.remove(), 300); // Remove after transition
    };

    // Auto-hide after a duration
    if (duration > 0) {
        setTimeout(() => {
            alertContainer.classList.remove('show');
            setTimeout(() => alertContainer.remove(), 300); // Remove after transition
        }, duration);
    }
}

// Function to get URL parameters
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// Global script to check for messages on page load
document.addEventListener('DOMContentLoaded', function() {
    // For login.php redirects
    const message = getUrlParameter('message');
    const type = getUrlParameter('type');

    if (message && type) {
        displayAlert(message, type);
        // Clean up URL to remove parameters if desired
        // history.replaceState(null, '', location.pathname);
    }

    // For register.php (assuming the PHP echo is wrapped in the hidden div)
    const phpMessageDiv = document.getElementById('phpMessage');
    if (phpMessageDiv) {
        const textMessage = phpMessageDiv.innerText.trim();
        // Check if the message is substantial (not just whitespace)
        if (textMessage && textMessage.length > 5) { // A basic check to filter out empty/minor messages
            let messageType = 'error';
            if (textMessage.includes('successfully') || textMessage.includes('Registered')) {
                messageType = 'success';
            }
            displayAlert(textMessage, messageType);
            // Clear the content of the hidden div so it doesn't interfere
            phpMessageDiv.innerHTML = ''; 
        }
    }
});