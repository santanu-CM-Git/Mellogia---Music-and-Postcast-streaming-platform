window.addEventListener('DOMContentLoaded', event => {
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
      sidebarToggle.addEventListener('click', event => {
        event.preventDefault();
        document.body.classList.toggle('sb-sidenav-toggled');
        localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
      });
    }
  });
/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
//
// Scripts
//

// (function ($) {
//   $(document).ready(function () {


// $(document).ready(function () {
//   $('#demo').daterangepicker({
//     "showISOWeekNumbers": true,
//     "timePicker": true,
//     "autoUpdateInput": true,
//     "locale": {
//       "cancelLabel": 'Clear',
//       "format": "MM/D/YYYY",
//       "separator": " - ",
//       "applyLabel": "Apply",
//       "cancelLabel": "Cancel",
//       "fromLabel": "From",
//       "toLabel": "To",
//       "customRangeLabel": "Custom",
//       "weekLabel": "W",
//       "daysOfWeek": [
//         "Su",
//         "Mo",
//         "Tu",
//         "We",
//         "Th",
//         "Fr",
//         "Sa"],
//       "monthNames": [
//         "January",
//         "February",
//         "March",
//         "April",
//         "May",
//         "June",
//         "July",
//         "August",
//         "September",
//         "October",
//         "November",
//         "December"],
//       "firstDay": 1
//     },
//     "linkedCalendars": true,
//     "showCustomRangeLabel": false,
//     "startDate": "01-01-2023",
//     "endDate": "03-14-2023",
//     "opens": "center"
//   });
// })

var swiper = new Swiper(".slide__content", {
  slidesPerView: 3,
  spaceBetween: 25,
  loop: false,
  centerSlide: 'true',
  fade: 'true',
  grabCursor: 'true',
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    dynamicBullets: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    480: {
      slidesPerView: 2,
    },
    640: {
      slidesPerView: 2,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
    1280: {
      slidesPerView: 4,
    },
    1600: {
      slidesPerView: 5,
    },
  },
});

var swiper = new Swiper(".slick__swiper", {
  slidesPerView: 8,
  spaceBetween: 30,
  loop: true,
  centeredSlides: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
      spaceBetween: 20,
    },
    480: {
      slidesPerView: 2,
    },
    768: {
      slidesPerView:3,
    },
    1024: {
      slidesPerView: 4,
    },
    1366: {
      slidesPerView:5,
      spaceBetween: 25,
    },
    1525: {
      slidesPerView:8,
      spaceBetween: 30,
    },
  },
});

var swiper = new Swiper(".slide__content__two", {
  slidesPerView: 3,
  spaceBetween: 25,
  loop: false,
  centerSlide: 'true',
  fade: 'true',
  grabCursor: 'true',
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    dynamicBullets: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
    1280: {
      slidesPerView: 5,
    },
  },
});

var swiper = new Swiper(".slide__content__three", {
  slidesPerView: 3,
  spaceBetween: 25,
  loop: false,
  centerSlide: 'true',
  fade: 'true',
  grabCursor: 'true',
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 2,
    },
    1024: {
      slidesPerView: 3,
    },
    1280: {
      slidesPerView: 5,
    },
  },
});

$(document).on("click", "#cust_btn", function () {
    $("#myModal").modal("toggle");
  })






// const DOMstrings = {
//   stepsBtnClass: 'multisteps-form__progress-btn',
//   stepsBtns: document.querySelectorAll(`.multisteps-form__progress-btn`),
//   stepsBar: document.querySelector('.multisteps-form__progress'),
//   stepsForm: document.querySelector('.multisteps-form__form'),
//   stepsFormTextareas: document.querySelectorAll('.multisteps-form__textarea'),
//   stepFormPanelClass: 'multisteps-form__panel',
//   stepFormPanels: document.querySelectorAll('.multisteps-form__panel'),
//   stepPrevBtnClass: 'js-btn-prev',
//   stepNextBtnClass: 'js-btn-next'
// };


// const removeClasses = (elemSet, className) => {

//   elemSet.forEach(elem => {

//     elem.classList.remove(className);

//   });

// };

// const findParent = (elem, parentClass) => {

//   let currentNode = elem;

//   while (!currentNode.classList.contains(parentClass)) {
//     currentNode = currentNode.parentNode;
//   }

//   return currentNode;

// };

// const getActiveStep = elem => {
//   return Array.from(DOMstrings.stepsBtns).indexOf(elem);
// };

// const setActiveStep = activeStepNum => {

//   removeClasses(DOMstrings.stepsBtns, 'js-active');

//   DOMstrings.stepsBtns.forEach((elem, index) => {

//     if (index <= activeStepNum) {
//       elem.classList.add('js-active');
//     }

//   });
// };

// const getActivePanel = () => {

//   let activePanel;

//   DOMstrings.stepFormPanels.forEach(elem => {

//     if (elem.classList.contains('js-active')) {

//       activePanel = elem;

//     }

//   });

//   return activePanel;

// };

// const setActivePanel = activePanelNum => {

//   removeClasses(DOMstrings.stepFormPanels, 'js-active');

//   DOMstrings.stepFormPanels.forEach((elem, index) => {
//     if (index === activePanelNum) {

//       elem.classList.add('js-active');

//       setFormHeight(elem);

//     }
//   });

// };

// const formHeight = activePanel => {

//   const activePanelHeight = activePanel.offsetHeight;

//   DOMstrings.stepsForm.style.height = `${activePanelHeight}px`;

// };

// const setFormHeight = () => {
//   const activePanel = getActivePanel();

//   formHeight(activePanel);
// };

// DOMstrings.stepsBar.addEventListener('click', e => {

//   const eventTarget = e.target;

//   if (!eventTarget.classList.contains(`${DOMstrings.stepsBtnClass}`)) {
//     return;
//   }

//   const activeStep = getActiveStep(eventTarget);

//   setActiveStep(activeStep);

//   setActivePanel(activeStep);
// });

// DOMstrings.stepsForm.addEventListener('click', e => {

//   const eventTarget = e.target;

//   if (!(eventTarget.classList.contains(`${DOMstrings.stepPrevBtnClass}`) || eventTarget.classList.contains(`${DOMstrings.stepNextBtnClass}`))) {
//     return;
//   }

//   const activePanel = findParent(eventTarget, `${DOMstrings.stepFormPanelClass}`);

//   let activePanelNum = Array.from(DOMstrings.stepFormPanels).indexOf(activePanel);

//   if (eventTarget.classList.contains(`${DOMstrings.stepPrevBtnClass}`)) {
//     activePanelNum--;

//   } else {

//     activePanelNum++;

//   }

//   setActiveStep(activePanelNum);
//   setActivePanel(activePanelNum);

// });

// window.addEventListener('load', setFormHeight, false);

// window.addEventListener('resize', setFormHeight, false);


// const setAnimationType = newType => {
//   DOMstrings.stepFormPanels.forEach(elem => {
//     elem.dataset.animation = newType;
//   });

// };





$(".clear_btn").click(function () {

  $('#demo').daterangepicker({ "startDate": "01-01-2023", "endDate": "03-14-2023" });
  console.log("Clear Data Range Picker Text Box");
});


//  })
// })(jQuery)
