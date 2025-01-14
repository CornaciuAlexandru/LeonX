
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

