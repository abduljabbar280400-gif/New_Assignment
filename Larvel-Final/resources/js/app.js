import './dashboard';

document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('mobile-filter-toggle');
  const sheet = document.getElementById('mobile-filter-sheet');
  const backdrop = document.getElementById('mobile-filter-backdrop');
  const closeBtn = document.getElementById('mobile-filter-close');

  console.log('Filter elements:', {toggleBtn, sheet, backdrop, closeBtn});

  const openSheet = () => {
    sheet.classList.remove('-bottom-10', 'opacity-0', 'pointer-events-none');
    sheet.classList.add('bottom-0', 'opacity-100', 'pointer-events-auto');
    backdrop.classList.remove('hidden');
  };

  const closeSheet = () => {
    sheet.classList.remove('bottom-0', 'opacity-100', 'pointer-events-auto');
    sheet.classList.add('-bottom-10', 'opacity-0', 'pointer-events-none');
    backdrop.classList.add('hidden');
  };

  if (toggleBtn) {
    toggleBtn.onclick = openSheet;
  }

  if (backdrop) {
    backdrop.onclick = closeSheet;
  }

  if (closeBtn) {
    closeBtn.onclick = (e) => {
      e.preventDefault();
      e.stopPropagation();
      console.log('Close button clicked!');
      closeSheet();
    };
  }
});
