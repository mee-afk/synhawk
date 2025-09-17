
  // document.addEventListener('DOMContentLoaded', () => {
  //   const buttons = document.querySelectorAll('.place-btn');
  //   const cards = document.querySelectorAll('.card-body');
  //   const getDirectionBtns = document.querySelectorAll('.get-direction-btn');

  //   // Handle tab switching
  //   buttons.forEach(button => {
  //     button.addEventListener('click', () => {
  //       const selectedPlace = button.dataset.place;

  //       // Update active class
  //       buttons.forEach(btn => btn.classList.remove('active'));
  //       button.classList.add('active');

  //       // Show the matching card, hide others
  //       cards.forEach(card => {
  //         if (card.classList.contains(selectedPlace)) {
  //           card.closest('.card').style.display = 'block';
  //         } else {
  //           card.closest('.card').style.display = 'none';
  //         }
  //       });
  //     });
  //   });

  //   // Automatically click the first tab on load
  //   if (buttons.length > 0) {
  //     buttons[0].click();
  //   }

  //   // Handle "Get Directions" modal trigger
  //   getDirectionBtns.forEach(btn => {
  //     btn.addEventListener('click', () => {
  //       const place = btn.getAttribute('data-place');
  //       const modal = document.getElementById(`mapModal-${place}`);
  //       if (modal) {
  //         const bootstrapModal = new bootstrap.Modal(modal);
  //         bootstrapModal.show();
  //       }
  //     });
  //   });
  // });

