const xValues = ["Ianuarie", "Februarie", "Martie", "Aprilie", "Mai" , "Iunie" ,"Iulie","August","Septembrie","Octombrie","Noiembrie","Decembrie"];
const yValues = [55, 49, 44, 24, 15, 10, 50, 78, 60, 130, 110, 100];
const barColors = [
  
  "#4ed0d6",
  "#4ed0d6",
  "#59e654",
  "#59e654",
  "#59e654",
  "#e2892f",
  "#e2892f",
  "#e2892f",
  "#59320b",
  "#59320b",
  "#59320b",
  "#4ed0d6"
];

new Chart("myChart", {
  type: "bar",
  data: {
    labels: xValues,
    datasets: [{
      backgroundColor: barColors,
      data: yValues
    }]
  },
  options: {
    legend: {display: false},
    scales: {
      yAxes: [{
        ticks: {
          beginAtZero: true
        }
      }],
    }
  }
});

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

