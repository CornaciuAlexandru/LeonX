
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

let darkmode = localStorage.getItem('darkmode')
const themeSwitch = document.getElementById('theme-switch')


const enableDarkmode = () => {
  document.body.classList.add('darkmode')
  localStorage.setItem('darkmode', 'active')
}

const disableDarkmode = () => {
  document.body.classList.remove('darkmode')
  localStorage.setItem('darkmode', null)
}

if(darkmode === "active") enableDarkmode()

themeSwitch.addEventListener("click", () => {
  darkmode = localStorage.getItem('darkmode')
  darkmode !== "active" ? enableDarkmode() : disableDarkmode()
})

