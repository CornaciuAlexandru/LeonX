let darkMode = localStorage.getItem('darkMode'); // Standardize key name
const themeSwitch = document.getElementById('theme-switch');

// Enable dark mode
const enableDarkMode = () => {
  document.body.classList.add('dark-mode');
  localStorage.setItem('darkMode', 'enabled');
};

// Disable dark mode
const disableDarkMode = () => {
  document.body.classList.remove('dark-mode');
  localStorage.setItem('darkMode', 'disabled');
};

// Check and apply dark mode on page load
if (darkMode === 'enabled') {
  enableDarkMode();
}

// Toggle dark mode on button click
themeSwitch.addEventListener('click', () => {
  darkMode = localStorage.getItem('darkMode'); // Re-check current state
  if (darkMode !== 'enabled') {
    enableDarkMode();
  } else {
    disableDarkMode();
  }
});


document.addEventListener('DOMContentLoaded', function () {
    const button = document.getElementById('popupButton');
    const popup = document.getElementById('popupMenu');

    // Toggle pop-up visibility
    button.addEventListener('click', function () {
      popup.classList.toggle('hidden');
    });

    // Close pop-up if clicking outside
    document.addEventListener('click', function (event) {
      if (!popup.contains(event.target) && event.target !== button) {
        popup.classList.add('hidden');
      }
    });
  });

